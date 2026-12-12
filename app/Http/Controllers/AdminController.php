<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Controle;
use App\Models\Demarche;
use App\Models\Piece;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Regle;
use App\Models\Verification;
use App\Services\MoteurReglesService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function __construct(private MoteurReglesService $moteur)
    {
    }

    private function sidebarCounts(): array
    {
        return Cache::remember('admin_sidebar_counts', 60, function () {
            return [
                'demarches'     => Demarche::count(),
                'pieces'        => Piece::count(),
                'checks'        => Controle::count(),
                'questions'     => Question::count(),
                'verifications' => Verification::count(),
            ];
        });
    }

    // ──────────────────────────────────────────
    // 1. Tableau de bord
    // ──────────────────────────────────────────

    public function dashboard(Request $request)
    {
        $demarches = Demarche::withCount(['pieces', 'questions', 'verifications'])
            ->orderBy('id')
            ->get();

        $activeDemarchesCount = $demarches->where('actif', true)->count();
        $totalPieces          = Piece::count();
        $totalChecks          = Controle::count();
        $totalQuestions       = Question::count();
        $totalVerifications   = Verification::count();
        $demarchesWithVerif   = $demarches->where('verifications_count', '>', 0)->count();

        // Builds a daily series for $days days
        $buildSeries = function (int $days) {
            $start   = now()->subDays($days - 1)->startOfDay();
            $rawDaily = Verification::select(
                DB::raw('DATE(created_at) as day'),
                DB::raw('COUNT(*) as total')
            )
                ->where('created_at', '>=', $start)
                ->groupBy('day')
                ->pluck('total', 'day');

            $series = [];
            for ($offset = $days - 1; $offset >= 0; $offset--) {
                $date    = now()->subDays($offset);
                $dateKey = $date->toDateString();
                $count   = (int) ($rawDaily[$dateKey] ?? 0);
                $label   = $days === 7
                    ? rtrim($date->locale('fr')->isoFormat('ddd D'), '.')
                    : $date->locale('fr')->isoFormat('D MMM');
                $series[] = ['dateKey' => $dateKey, 'label' => $label, 'fullDate' => ucfirst($date->locale('fr')->isoFormat('dddd D MMMM')), 'count' => $count];
            }
            return $series;
        };

        $dailySeries  = $buildSeries(7);
        $dailySeries30 = $buildSeries(30);

        $breakdownData = $demarches->map(fn($d) => [
            'name'          => $d->titre,
            'verifications' => (int) $d->verifications_count,
            'pieces'        => (int) $d->pieces_count,
            'questions'     => (int) $d->questions_count,
        ]);

        return view('admin.dashboard', [
            'sidebarCounts'       => $this->sidebarCounts(),
            'activeDemarchesCount' => $activeDemarchesCount,
            'totalPieces'         => $totalPieces,
            'totalChecks'         => $totalChecks,
            'totalQuestions'      => $totalQuestions,
            'totalVerifications'  => $totalVerifications,
            'demarchesWithVerif'  => $demarchesWithVerif,
            'dailySeries'         => $dailySeries,
            'dailySeries30'       => $dailySeries30,
            'breakdownData'       => $breakdownData,
        ]);
    }

    // ──────────────────────────────────────────
    // 2. Démarches — CRUD
    // ──────────────────────────────────────────

    public function demarches(Request $request)
    {
        $query = trim((string) $request->query('q', ''));

        $demarches = Demarche::withCount(['questions', 'pieces', 'verifications'])
            ->when($query !== '', function ($q) use ($query) {
                $q->where(function ($sub) use ($query) {
                    $sub->where('titre', 'ilike', "%{$query}%")
                        ->orWhere('description_courte', 'ilike', "%{$query}%")
                        ->orWhere('bureau', 'ilike', "%{$query}%");
                });
            })
            ->orderBy('id')
            ->get();

        return view('admin.demarches', [
            'sidebarCounts' => $this->sidebarCounts(),
            'demarches'     => $demarches,
            'query'         => $query,
        ]);
    }

    public function demarchesStore(Request $request)
    {
        $validated = $request->validate([
            'titre'              => 'required|string|max:160',
            'description_courte' => 'required|string|max:500',
            'bureau'             => 'required|string|max:200',
            'icone'              => 'required|string|in:passport,id-card,home,file-text,briefcase,graduation-cap',
            'source_label'       => 'nullable|string|max:255',
            'source_url'         => 'nullable|url|max:500',
            'actif'              => 'nullable|boolean',
        ], [
            'titre.required'              => 'Le titre de la démarche est obligatoire.',
            'description_courte.required' => 'La description courte est obligatoire.',
            'bureau.required'             => "L'organisme ou guichet est obligatoire.",
            'source_url.url'              => "L'URL de la source officielle n'est pas valide.",
        ]);

        $slug = Str::slug($validated['titre']);
        if ($slug === '' || Demarche::where('slug', $slug)->exists()) {
            $slug = ($slug ?: 'demarche') . '-' . Str::lower(Str::random(4));
        }

        DB::transaction(function () use ($validated, $slug, $request) {
            $demarche = Demarche::create([
                'slug'               => $slug,
                'titre'              => trim($validated['titre']),
                'description_courte' => trim($validated['description_courte']),
                'bureau'             => trim($validated['bureau']),
                'icone'              => $validated['icone'],
                'source_label'       => trim($validated['source_label'] ?? '') ?: "Liste des pièces communiquée par l'organisme",
                'source_url'         => trim($validated['source_url'] ?? '') ?: null,
                'actif'              => $request->boolean('actif', true),
            ]);
        });

        Cache::forget('admin_sidebar_counts');

        return redirect()->route('admin.demarches')
            ->with('success', 'Nouvelle démarche ajoutée.');
    }

    public function demarchesUpdate(Request $request, Demarche $demarche)
    {
        $validated = $request->validate([
            'titre'              => 'required|string|max:160',
            'description_courte' => 'required|string|max:500',
            'bureau'             => 'required|string|max:200',
            'icone'              => 'required|string|in:passport,id-card,home,file-text,briefcase,graduation-cap',
            'source_label'       => 'nullable|string|max:255',
            'source_url'         => 'nullable|url|max:500',
            'actif'              => 'nullable|boolean',
        ]);

        $demarche->update([
            'titre'              => trim($validated['titre']),
            'description_courte' => trim($validated['description_courte']),
            'bureau'             => trim($validated['bureau']),
            'icone'              => $validated['icone'],
            'source_label'       => trim($validated['source_label'] ?? '') ?: "Liste des pièces communiquée par l'organisme",
            'source_url'         => trim($validated['source_url'] ?? '') ?: null,
            'actif'              => $request->boolean('actif'),
        ]);

        return redirect()->route('admin.demarches')
            ->with('success', 'Démarche mise à jour.');
    }

    public function demarchesToggle(Demarche $demarche)
    {
        $demarche->update(['actif' => !$demarche->actif]);

        return redirect()->route('admin.demarches')
            ->with('success', $demarche->actif ? 'Démarche activée.' : 'Démarche désactivée.');
    }

    public function demarchesDestroy(Demarche $demarche)
    {
        if ($demarche->verifications()->exists()) {
            return redirect()->route('admin.demarches')
                ->with('error', 'Suppression impossible : des vérifications existent pour cette démarche. Désactivez-la à la place.');
        }

        $titre = $demarche->titre;
        $demarche->delete();
        Cache::forget('admin_sidebar_counts');

        return redirect()->route('admin.demarches')
            ->with('success', "Démarche « {$titre} » supprimée.");
    }

    // ──────────────────────────────────────────
    // 3. Pièces & contrôles — CRUD par démarche
    // ──────────────────────────────────────────

    public function pieces(Request $request)
    {
        $demarches = Demarche::with([
            'questions.options',
            'pieces.categorie',
            'pieces.controles',
            'pieces.regles.questionSource',
        ])->orderBy('id')->get();

        $selectedId = (int) $request->query('demarche_id', $demarches->first()?->id ?? 0);
        $demarche = $demarches->firstWhere('id', $selectedId) ?? $demarches->first();
        $categories = Category::orderBy('nom')->get();

        $allPieces = $demarches->flatMap(fn ($d) => $d->pieces);

        return view('admin.pieces', [
            'sidebarCounts' => $this->sidebarCounts(),
            'demarches'     => $demarches,
            'demarche'      => $demarche,
            'allPieces'     => $allPieces,
            'pieces'        => $demarche ? $demarche->pieces : collect(),
            'questions'     => $demarche ? $demarche->questions : collect(),
            'categories'    => $categories,
            'selectedId'    => $demarche?->id ?? 0,
        ]);
    }

    public function piecesStore(Request $request)
    {
        $validated = $request->validate([
            'demarche_id'          => 'required|exists:demarches,id',
            'titre'                => 'required|string|max:200',
            'categorie_nom'        => 'required|string|max:100',
            'description'          => 'nullable|string|max:500',
            'controles_text'       => 'required|string',
            'facultative'          => 'nullable|boolean',
            'condition_question_id'=> 'nullable|string',
            'condition_operateur'  => 'nullable|in:egal,different',
            'condition_valeur'     => 'nullable|string|max:100',
        ]);

        $controles = collect(preg_split('/\r\n|\r|\n/', $validated['controles_text']))
            ->map(fn ($l) => trim($l))
            ->filter()
            ->values();

        if ($controles->isEmpty()) {
            return back()->withInput()->with('error', 'Indiquez au moins un point de contrôle.');
        }

        $ruleData = $this->validateConditionRule((int) $validated['demarche_id'], $validated);
        if (is_string($ruleData)) {
            return back()->withInput()->with('error', $ruleData);
        }

        DB::transaction(function () use ($validated, $controles, $request, $ruleData) {
            $categorie = $this->findOrCreateCategory($validated['categorie_nom']);

            $baseCode = Str::camel(Str::slug($validated['titre'], ' ')) ?: 'piece';
            $code = $baseCode;
            $i = 1;
            while (Piece::where('demarche_id', $validated['demarche_id'])->where('code', $code)->exists()) {
                $code = $baseCode . (++$i);
            }

            $piece = Piece::create([
                'demarche_id'  => $validated['demarche_id'],
                'categorie_id' => $categorie->id,
                'code'         => $code,
                'titre'        => trim($validated['titre']),
                'description'  => trim($validated['description'] ?? '') ?: null,
                'facultative'  => $request->boolean('facultative'),
                'ordre'        => (int) Piece::where('demarche_id', $validated['demarche_id'])->max('ordre') + 1,
            ]);

            foreach ($controles as $idx => $libelle) {
                Controle::create([
                    'piece_id' => $piece->id,
                    'libelle'  => $libelle,
                    'ordre'    => $idx + 1,
                ]);
            }

            if (is_array($ruleData)) {
                Regle::create([
                    'piece_id'           => $piece->id,
                    'question_source_id' => $ruleData['question_source_id'],
                    'operateur'          => $ruleData['operateur'],
                    'valeur'             => $ruleData['valeur'],
                    'groupe'             => 1,
                ]);
            }
        });

        Cache::forget('admin_sidebar_counts');

        return redirect()->route('admin.pieces', ['demarche_id' => $validated['demarche_id']])
            ->with('success', 'Pièce ajoutée.');
    }

    public function piecesUpdate(Request $request, Piece $piece)
    {
        $validated = $request->validate([
            'titre'                => 'required|string|max:200',
            'categorie_nom'        => 'required|string|max:100',
            'description'          => 'nullable|string|max:500',
            'controles_text'       => 'required|string',
            'facultative'          => 'nullable|boolean',
            'condition_question_id'=> 'nullable|string',
            'condition_operateur'  => 'nullable|in:egal,different',
            'condition_valeur'     => 'nullable|string|max:100',
        ]);

        $controles = collect(preg_split('/\r\n|\r|\n/', $validated['controles_text']))
            ->map(fn ($l) => trim($l))
            ->filter()
            ->values();

        if ($controles->isEmpty()) {
            return back()->withInput()->with('error', 'Indiquez au moins un point de contrôle.');
        }

        $ruleData = $this->validateConditionRule((int) $piece->demarche_id, $validated);
        if (is_string($ruleData)) {
            return back()->withInput()->with('error', $ruleData);
        }

        DB::transaction(function () use ($piece, $validated, $controles, $request, $ruleData) {
            $categorie = $this->findOrCreateCategory($validated['categorie_nom']);

            $piece->update([
                'categorie_id' => $categorie->id,
                'titre'        => trim($validated['titre']),
                'description'  => trim($validated['description'] ?? '') ?: null,
                'facultative'  => $request->boolean('facultative'),
            ]);

            $this->syncControles($piece, $controles);

            if ($ruleData === null) {
                $piece->regles()->delete();
            } else {
                $piece->regles()->delete();
                Regle::create([
                    'piece_id'           => $piece->id,
                    'question_source_id' => $ruleData['question_source_id'],
                    'operateur'          => $ruleData['operateur'],
                    'valeur'             => $ruleData['valeur'],
                    'groupe'             => 1,
                ]);
            }
        });

        return redirect()->route('admin.pieces', ['demarche_id' => $piece->demarche_id])
            ->with('success', 'Pièce mise à jour.');
    }

    public function piecesDestroy(Piece $piece)
    {
        $demarcheId = $piece->demarche_id;
        $titre = $piece->titre;

        if (DB::table('verification_pieces')->where('piece_id', $piece->id)->exists()) {
            return redirect()->route('admin.pieces', ['demarche_id' => $demarcheId])
                ->with('error', "Impossible de supprimer « {$titre} » car elle est utilisée dans des vérifications existantes.");
        }

        $piece->delete();
        Cache::forget('admin_sidebar_counts');

        return redirect()->route('admin.pieces', ['demarche_id' => $demarcheId])
            ->with('success', "Pièce « {$titre} » supprimée.");
    }

    // ──────────────────────────────────────────
    // 4. Questions de situation — CRUD par démarche
    // ──────────────────────────────────────────

    public function questions(Request $request)
    {
        $demarches = Demarche::with([
            'questions.options',
            'questions.regles.questionSource.options',
        ])->orderBy('id')->get();

        $selectedId = (int) $request->query('demarche_id', $demarches->first()?->id ?? 0);
        $demarche = $demarches->firstWhere('id', $selectedId) ?? $demarches->first();

        $allQuestions = $demarches->flatMap(fn ($d) => $d->questions);

        return view('admin.questions', [
            'sidebarCounts' => $this->sidebarCounts(),
            'demarches'     => $demarches,
            'demarche'      => $demarche,
            'allQuestions'  => $allQuestions,
            'questions'     => $demarche ? $demarche->questions : collect(),
            'selectedId'    => $demarche?->id ?? 0,
        ]);
    }

    public function questionsStore(Request $request)
    {
        $validated = $request->validate([
            'demarche_id'           => 'required|exists:demarches,id',
            'libelle'               => 'required|string|max:255',
            'aide'                  => 'nullable|string|max:500',
            'options_text'          => 'required|string',
            'condition_question_id' => 'nullable|string',
            'condition_operateur'   => 'nullable|in:egal,different',
            'condition_valeur'      => 'nullable|string|max:100',
        ]);

        $lines = collect(preg_split('/\r\n|\r|\n/', $validated['options_text']))
            ->map(fn ($l) => trim($l))
            ->filter()
            ->values();

        if ($lines->count() < 2) {
            return back()->withInput()->with('error', 'Indiquez un intitulé et au moins 2 choix de réponse.');
        }

        $ruleData = $this->validateConditionRule((int) $validated['demarche_id'], $validated);
        if (is_string($ruleData)) {
            return back()->withInput()->with('error', $ruleData);
        }

        DB::transaction(function () use ($validated, $lines, $ruleData) {
            $baseCode = Str::camel(Str::slug($validated['libelle'], ' ')) ?: 'question';
            $code = Str::limit($baseCode, 40, '');
            $i = 1;
            while (Question::where('demarche_id', $validated['demarche_id'])->where('code', $code)->exists()) {
                $code = Str::limit($baseCode, 36, '') . (++$i);
            }

            $question = Question::create([
                'demarche_id' => $validated['demarche_id'],
                'code'        => $code,
                'libelle'     => trim($validated['libelle']),
                'aide'        => trim($validated['aide'] ?? '') ?: null,
                'ordre'       => (int) Question::where('demarche_id', $validated['demarche_id'])->max('ordre') + 1,
            ]);

            foreach ($lines as $idx => $label) {
                $valeur = Str::slug($label) ?: 'opt-' . ($idx + 1);
                QuestionOption::create([
                    'question_id' => $question->id,
                    'valeur'      => $valeur,
                    'libelle'     => $label,
                    'ordre'       => $idx + 1,
                ]);
            }

            if (is_array($ruleData)) {
                Regle::create([
                    'question_id'        => $question->id,
                    'question_source_id' => $ruleData['question_source_id'],
                    'operateur'          => $ruleData['operateur'],
                    'valeur'             => $ruleData['valeur'],
                    'groupe'             => 1,
                ]);
            }
        });

        Cache::forget('admin_sidebar_counts');

        return redirect()->route('admin.questions', ['demarche_id' => $validated['demarche_id']])
            ->with('success', 'Question ajoutée.');
    }

    public function questionsUpdate(Request $request, Question $question)
    {
        $validated = $request->validate([
            'libelle'               => 'required|string|max:255',
            'aide'                  => 'nullable|string|max:500',
            'options_text'          => 'required|string',
            'condition_question_id' => 'nullable|string',
            'condition_operateur'   => 'nullable|in:egal,different',
            'condition_valeur'      => 'nullable|string|max:100',
        ]);

        $lines = collect(preg_split('/\r\n|\r|\n/', $validated['options_text']))
            ->map(fn ($l) => trim($l))
            ->filter()
            ->values();

        if ($lines->count() < 2) {
            return back()->withInput()->with('error', 'Indiquez un intitulé et au moins 2 choix de réponse.');
        }

        $hasConditionField = $request->has('condition_question_id');
        $ruleData = null;
        if ($hasConditionField) {
            $ruleData = $this->validateConditionRule((int) $question->demarche_id, $validated, (int) $question->id);
            if (is_string($ruleData)) {
                return back()->withInput()->with('error', $ruleData);
            }
        }

        DB::transaction(function () use ($question, $validated, $lines, $hasConditionField, $ruleData) {
            $question->update([
                'libelle' => trim($validated['libelle']),
                'aide'    => trim($validated['aide'] ?? '') ?: null,
            ]);

            $this->syncQuestionOptions($question, $lines);

            if ($hasConditionField) {
                $question->regles()->delete();
                if (is_array($ruleData)) {
                    Regle::create([
                        'question_id'        => $question->id,
                        'question_source_id' => $ruleData['question_source_id'],
                        'operateur'          => $ruleData['operateur'],
                        'valeur'             => $ruleData['valeur'],
                        'groupe'             => 1,
                    ]);
                }
            }
        });

        return redirect()->route('admin.questions', ['demarche_id' => $question->demarche_id])
            ->with('success', 'Question mise à jour.');
    }

    public function questionsDestroy(Question $question)
    {
        $demarcheId = $question->demarche_id;

        if (
            DB::table('verification_reponses')->where('question_id', $question->id)->exists()
            || Regle::where('question_source_id', $question->id)->exists()
        ) {
            return redirect()->route('admin.questions', ['demarche_id' => $demarcheId])
                ->with('error', 'Impossible de supprimer cette question car elle est utilisée dans des vérifications ou des règles conditionnelles.');
        }

        $question->delete();
        Cache::forget('admin_sidebar_counts');

        return redirect()->route('admin.questions', ['demarche_id' => $demarcheId])
            ->with('success', 'Question supprimée.');
    }

    // ──────────────────────────────────────────
    // 5. Tester l'assistant (Bac à sable, 0 écriture BDD)
    // ──────────────────────────────────────────

    public function tester(Request $request)
    {
        $demarches = Demarche::where('actif', true)
            ->with([
                'questions.options',
                'questions.regles',
                'pieces.categorie',
                'pieces.controles',
                'pieces.regles',
            ])->orderBy('id')->get();

        $selectedId = (int) $request->query('demarche_id', $demarches->first()?->id ?? 0);
        $demarche = $demarches->firstWhere('id', $selectedId) ?? $demarches->first();

        $demarchesFullData = $demarches->map(function ($d) {
            return [
                'id'              => (string) $d->id,
                'title'           => $d->titre,
                'total_questions' => $d->questions->count(),
                'total_pieces'    => $d->pieces->count(),
                'questions'       => $d->questions->map(fn (Question $q) => [
                    'id'             => (string) $q->id,
                    'libelle'        => $q->libelle,
                    'aide'           => $q->aide,
                    'conditionnelle' => $q->regles->isNotEmpty(),
                    'rules'          => $q->regles->map(fn ($r) => [
                        'questionId' => (string) $r->question_source_id,
                        'operator'   => $r->operateur,
                        'value'      => (string) $r->valeur,
                        'group'      => (int) ($r->groupe ?? 1),
                    ])->values(),
                    'options'        => $q->options->map(fn ($o) => [
                        'valeur'  => (string) $o->valeur,
                        'libelle' => $o->libelle,
                    ])->values(),
                ])->values(),
                'pieces'          => $d->pieces->map(fn (Piece $p) => [
                    'id'            => (string) $p->id,
                    'titre'         => $p->titre,
                    'description'   => $p->description,
                    'categorie'     => $p->categorie?->nom ?? 'Autre',
                    'facultative'   => (bool) $p->facultative,
                    'has_condition' => $p->regles->isNotEmpty(),
                    'controles'     => $p->controles->map(fn ($c) => [
                        'id'      => (int) $c->id,
                        'libelle' => $c->libelle,
                    ])->values(),
                    'rules'         => $p->regles->map(fn ($r) => [
                        'questionId' => (string) $r->question_source_id,
                        'operator'   => $r->operateur,
                        'value'      => (string) $r->valeur,
                        'group'      => (int) ($r->groupe ?? 1),
                    ])->values(),
                ])->values(),
            ];
        })->values();

        return view('admin.tester', [
            'sidebarCounts'     => $this->sidebarCounts(),
            'demarches'         => $demarches,
            'demarche'          => $demarche,
            'demarchesFullData' => $demarchesFullData,
        ]);
    }

    public function testerEvaluer(Request $request)
    {
        $data = $request->validate([
            'demarche_id'          => 'required|exists:demarches,id',
            'reponses'             => 'nullable|array',
            'checked_piece_ids'    => 'nullable|array',
            'checked_controle_ids' => 'nullable|array',
        ]);

        $demarche = Demarche::with([
            'questions.options',
            'questions.regles.questionSource',
            'pieces.categorie',
            'pieces.controles',
            'pieces.regles.questionSource',
        ])->findOrFail($data['demarche_id']);

        $rawAnswers = $data['reponses'] ?? [];
        $cleanedAnswers = $this->moteur->cleanAnswers($demarche, $rawAnswers);
        $visibleQuestions = $this->moteur->visibleQuestions($demarche, $cleanedAnswers);
        $requiredPieces = $this->moteur->getRequiredPieces($demarche, $cleanedAnswers);
        $requiredIds = $requiredPieces->pluck('id')->all();
        $hiddenPieces = $demarche->pieces->filter(fn (Piece $p) => !in_array($p->id, $requiredIds, true))->values();

        $checkedPieceIds = array_map('intval', $data['checked_piece_ids'] ?? []);
        $checkedControleIds = array_map('intval', $data['checked_controle_ids'] ?? []);

        $completeness = $this->moteur->computeCompleteness($requiredPieces, $checkedPieceIds, $checkedControleIds);
        $situationComplete = $this->moteur->isSituationComplete($demarche, $cleanedAnswers);

        return response()->json([
            'cleaned_answers'    => $cleanedAnswers,
            'situation_complete' => $situationComplete,
            'visible_questions'  => $visibleQuestions->map(fn (Question $q) => [
                'id'             => $q->id,
                'libelle'        => $q->libelle,
                'aide'           => $q->aide,
                'conditionnelle' => $q->regles->isNotEmpty(),
                'options'        => $q->options->map(fn ($o) => [
                    'valeur'  => $o->valeur,
                    'libelle' => $o->libelle,
                ])->values(),
            ])->values(),
            'required_pieces' => $requiredPieces->map(fn (Piece $p) => [
                'id'          => $p->id,
                'titre'       => $p->titre,
                'description' => $p->description,
                'categorie'     => $p->categorie?->nom ?? 'Autre',
                'facultative'   => $p->facultative,
                'has_condition' => $p->regles->isNotEmpty(),
                'status'        => $this->moteur->pieceStatus($p, $checkedPieceIds, $checkedControleIds),
                'controles'   => $p->controles->map(fn ($c) => [
                    'id'      => $c->id,
                    'libelle' => $c->libelle,
                ])->values(),
            ])->values(),
            'hidden_pieces' => $hiddenPieces->map(fn (Piece $p) => [
                'id'    => $p->id,
                'titre' => $p->titre,
            ])->values(),
            'completeness' => [
                'total'      => $completeness['total'],
                'conformes'  => $completeness['conformes'],
                'a_verifier' => $completeness['a_verifier']->count(),
                'manquantes' => $completeness['manquantes']->count(),
                'percent'    => $completeness['percent'],
                'complete'   => $completeness['complete'],
            ],
        ]);
    }

    private function findOrCreateCategory(string $rawName): Category
    {
        return Category::firstOrCreate(['nom' => trim($rawName)]);
    }

    /**
     * Valide la règle conditionnelle d'une pièce ou d'une question côté serveur.
     * Retourne null si aucune règle ('always'), un tableau de données valides, ou un message d'erreur string.
     */
    private function validateConditionRule(int $demarcheId, array $validated, ?int $excludeQuestionId = null): array|string|null
    {
        $qSourceId = $validated['condition_question_id'] ?? 'always';
        if ($qSourceId === 'always' || $qSourceId === '' || $qSourceId === null) {
            return null;
        }

        if (!is_numeric($qSourceId)) {
            return 'La question conditionnelle sélectionnée est invalide.';
        }

        if ($excludeQuestionId !== null && (int) $qSourceId === $excludeQuestionId) {
            return 'Une question ne peut pas dépendre d\'elle-même.';
        }

        $question = Question::where('id', (int) $qSourceId)
            ->where('demarche_id', $demarcheId)
            ->with('options')
            ->first();

        if (!$question) {
            return 'La question conditionnelle doit appartenir à la même démarche.';
        }

        $valeur = trim((string) ($validated['condition_valeur'] ?? ''));
        if ($valeur === '' || !$question->options->contains('valeur', $valeur)) {
            return 'La valeur de condition sélectionnée ne correspond à aucune option de cette question.';
        }

        return [
            'question_source_id' => $question->id,
            'operateur'          => $validated['condition_operateur'] ?? 'egal',
            'valeur'             => $valeur,
        ];
    }

    /**
     * Met à jour les points de contrôle sans supprimer/recréer les contrôles conservés
     * afin de préserver les enregistrements `verification_controles` historiques.
     */
    private function syncControles(Piece $piece, \Illuminate\Support\Collection $controles): void
    {
        $existing = $piece->controles()->orderBy('ordre')->get()->values();
        $usedIds = [];
        $unmatched = [];

        foreach ($controles as $idx => $libelle) {
            $match = $existing->first(fn (Controle $c) => !in_array($c->id, $usedIds, true) && $c->libelle === $libelle);
            if ($match) {
                $match->update(['ordre' => $idx + 1]);
                $usedIds[] = $match->id;
            } else {
                $unmatched[] = ['ordre' => $idx + 1, 'libelle' => $libelle];
            }
        }

        $remaining = $existing->filter(fn (Controle $c) => !in_array($c->id, $usedIds, true))->values();

        foreach ($unmatched as $i => $item) {
            if (isset($remaining[$i])) {
                $remaining[$i]->update([
                    'libelle' => $item['libelle'],
                    'ordre'   => $item['ordre'],
                ]);
                $usedIds[] = $remaining[$i]->id;
            } else {
                Controle::create([
                    'piece_id' => $piece->id,
                    'libelle'  => $item['libelle'],
                    'ordre'    => $item['ordre'],
                ]);
            }
        }

        $toDeleteIds = $existing->pluck('id')->diff($usedIds)->all();
        if (!empty($toDeleteIds)) {
            Controle::whereIn('id', $toDeleteIds)->delete();
        }
    }

    /**
     * Met à jour les choix d'une question sans supprimer/recréer ceux qui existent
     * afin de préserver les `verification_reponses` historiques.
     */
    private function syncQuestionOptions(Question $question, \Illuminate\Support\Collection $lines): void
    {
        $existing = $question->options()->orderBy('ordre')->get()->values();
        $usedIds = [];
        $unmatched = [];

        foreach ($lines as $idx => $label) {
            $match = $existing->first(fn (QuestionOption $o) => !in_array($o->id, $usedIds, true) && $o->libelle === $label);
            if ($match) {
                $match->update(['ordre' => $idx + 1]);
                $usedIds[] = $match->id;
            } else {
                $unmatched[] = ['ordre' => $idx + 1, 'libelle' => $label];
            }
        }

        $remaining = $existing->filter(fn (QuestionOption $o) => !in_array($o->id, $usedIds, true))->values();

        foreach ($unmatched as $i => $item) {
            $valeur = Str::slug($item['libelle']) ?: 'opt-' . $item['ordre'];
            if (isset($remaining[$i])) {
                $remaining[$i]->update([
                    'libelle' => $item['libelle'],
                    'valeur'  => $valeur,
                    'ordre'   => $item['ordre'],
                ]);
                $usedIds[] = $remaining[$i]->id;
            } else {
                QuestionOption::create([
                    'question_id' => $question->id,
                    'valeur'      => $valeur,
                    'libelle'     => $item['libelle'],
                    'ordre'       => $item['ordre'],
                ]);
            }
        }

        $toDeleteIds = $existing->pluck('id')->diff($usedIds)->all();
        if (!empty($toDeleteIds)) {
            QuestionOption::whereIn('id', $toDeleteIds)->delete();
        }
    }
}
