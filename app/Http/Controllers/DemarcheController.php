<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Demarche;
use App\Models\Verification;
use App\Models\VerificationReponse;
use App\Services\MoteurReglesService;

class DemarcheController extends Controller
{
    /**
     * Page d'accueil publique (Landing Page).
     */
    public function landing()
    {
        if (auth()->check() && auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $demarches = Demarche::where('actif', true)
            ->orderBy('id')
            ->get();

        return view('welcome', compact('demarches'));
    }

    /**
     * Assistant de vérification de dossier (Étapes : 1. Démarche, 2. Situation, 3. Pièces, 4. Récapitulatif).
     */
    public function verificationStart(Request $request)
    {
        if (auth()->check() && auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $demarches = Demarche::where('actif', true)
            ->with(['pieces.categorie', 'pieces.controles', 'pieces.regles', 'questions.options', 'questions.regles'])
            ->orderBy('id')
            ->get();

        $demarchesFullData = $demarches->map(function ($d) {
            return [
                'id'        => (string) $d->id,
                'slug'      => $d->slug,
                'title'     => $d->titre,
                'short'     => $d->description_courte,
                'office'      => $d->bureau,
                'icon'        => $d->icone,
                'sourceLabel' => $d->source_label,
                'sourceUrl'   => $d->source_url,
                'questions' => $d->questions->map(function ($q) {
                    return [
                        'id'             => (string) $q->id,
                        'code'           => $q->code,
                        'label'          => $q->libelle,
                        'help'           => $q->aide,
                        'conditionnelle' => $q->regles->isNotEmpty(),
                        'rules'          => $q->regles->map(fn ($r) => [
                            'questionId' => (string) $r->question_source_id,
                            'operator'   => $r->operateur,
                            'value'      => (string) $r->valeur,
                            'group'      => (int) ($r->groupe ?? 1),
                        ])->values(),
                        'options'        => $q->options->map(fn ($o) => [
                            'value' => (string) $o->valeur,
                            'label' => $o->libelle,
                        ])->values(),
                    ];
                })->values(),
                'pieces' => $d->pieces->map(function ($p) {
                    return [
                        'id'          => (string) $p->id,
                        'code'        => $p->code,
                        'title'       => $p->titre,
                        'description' => $p->description,
                        'category'    => $p->categorie?->nom ?? 'Autre',
                        'optional'    => (bool) $p->facultative,
                        'checks'      => $p->controles->pluck('libelle')->values(),
                        'controleIds' => $p->controles->pluck('id')->values(),
                        'rules'       => $p->regles->map(fn ($r) => [
                            'questionId' => (string) $r->question_source_id,
                            'operator'   => $r->operateur,
                            'value'      => (string) $r->valeur,
                            'group'      => (int) ($r->groupe ?? 1),
                        ])->values(),
                    ];
                })->values(),
            ];
        })->values();

        $initialVerification = null;
        if ($request->filled('token') && auth()->check()) {
            $v = Verification::where('token', $request->query('token'))
                ->where('user_id', auth()->id())
                ->with(['reponses', 'pieces', 'controles'])
                ->first();
            if ($v) {
                $initialVerification = [
                    'token'              => $v->token,
                    'demarcheId'         => (string) $v->demarche_id,
                    'answers'            => $v->reponses->mapWithKeys(fn ($r) => [(string) $r->question_id => (string) $r->valeur])->all(),
                    'checkedPieceIds'    => $v->pieces->pluck('id')->map(fn ($id) => (string) $id)->values()->all(),
                    'checkedControleIds' => $v->controles->pluck('id')->map(fn ($id) => (int) $id)->values()->all(),
                ];
            }
        }

        return view('user.verifier', compact('demarches', 'demarchesFullData', 'initialVerification'));
    }

    /**
     * Enregistre automatiquement une vérification (sans doublon) et retourne l'URL du récapitulatif public.
     */
    public function saveVerification(Request $request, MoteurReglesService $moteur)
    {
        $data = $request->validate([
            'demarche_id'          => 'required|integer|exists:demarches,id',
            'answers'              => 'nullable|array',
            'checked_piece_ids'    => 'nullable|array',
            'checked_controle_ids' => 'nullable|array',
            'editing_token'        => 'nullable|string',
        ]);

        $demarche = Demarche::with([
            'questions.options',
            'questions.regles.questionSource',
            'pieces.categorie',
            'pieces.controles',
            'pieces.regles.questionSource',
        ])->findOrFail($data['demarche_id']);

        $cleanAnswers = $moteur->cleanAnswers($demarche, $data['answers'] ?? []);
        if (!$moteur->isSituationComplete($demarche, $cleanAnswers)) {
            return response()->json(['message' => 'Situation incomplète.'], 422);
        }

        $requiredPieces = $moteur->getRequiredPieces($demarche, $cleanAnswers);
        $allowedPieceIds = $requiredPieces->pluck('id')->map(fn ($id) => (int) $id)->all();
        $checkedPieceIds = collect($data['checked_piece_ids'] ?? [])
            ->map(fn ($id) => (int) $id)
            ->filter(fn ($id) => in_array($id, $allowedPieceIds, true))
            ->unique()
            ->sort()
            ->values()
            ->all();

        $allowedControleIds = $requiredPieces
            ->filter(fn ($p) => in_array((int) $p->id, $checkedPieceIds, true))
            ->flatMap(fn ($p) => $p->controles->pluck('id'))
            ->map(fn ($id) => (int) $id)
            ->all();

        $checkedControleIds = collect($data['checked_controle_ids'] ?? [])
            ->map(fn ($id) => (int) $id)
            ->filter(fn ($id) => in_array($id, $allowedControleIds, true))
            ->unique()
            ->sort()
            ->values()
            ->all();

        // Signatures canoniques pour éviter les doublons
        $answersSorted = collect($cleanAnswers)->sortKeys()->mapWithKeys(fn ($v, $k) => [(string) $k => (string) $v])->all();
        $answersSig   = json_encode($answersSorted);
        $piecesSig    = json_encode($checkedPieceIds);
        $controlesSig = json_encode($checkedControleIds);

        $existingList = Verification::where('user_id', auth()->id())
            ->where('demarche_id', $demarche->id)
            ->where('hidden_by_user', false)
            ->with(['reponses', 'pieces', 'controles'])
            ->get();

        foreach ($existingList as $existing) {
            $exAns = $existing->reponses
                ->sortBy('question_id')
                ->mapWithKeys(fn ($r) => [(string) $r->question_id => (string) $r->valeur])
                ->all();
            $exPieces    = $existing->pieces->pluck('id')->map(fn ($id) => (int) $id)->sort()->values()->all();
            $exControles = $existing->controles->pluck('id')->map(fn ($id) => (int) $id)->sort()->values()->all();

            if (json_encode($exAns) === $answersSig && json_encode($exPieces) === $piecesSig && json_encode($exControles) === $controlesSig) {
                return response()->json([
                    'status'       => 'duplicate',
                    'token'        => $existing->token,
                    'redirect_url' => route('recapitulatif.public', ['token' => $existing->token, 'etat' => 'duplicate']),
                ]);
            }
        }

        $completeness = $moteur->computeCompleteness($requiredPieces, $checkedPieceIds, $checkedControleIds);

        // Si on modifie une vérification existante (depuis "Modifier mes pièces"), on la met à jour
        if (!empty($data['editing_token'])) {
            $editing = Verification::where('token', $data['editing_token'])
                ->where('user_id', auth()->id())
                ->where('demarche_id', $demarche->id)
                ->first();

            if ($editing) {
                DB::transaction(function () use ($editing, $demarche, $cleanAnswers, $checkedPieceIds, $checkedControleIds, $completeness) {
                    $editing->update([
                        'pieces_total'     => $completeness['total'],
                        'pieces_conformes' => $completeness['conformes'],
                        'complet'          => $completeness['complete'],
                    ]);
                    $editing->reponses()->delete();
                    foreach ($cleanAnswers as $qId => $val) {
                        $question = $demarche->questions->firstWhere('id', (int) $qId);
                        $option = $question?->options->firstWhere('valeur', (string) $val);
                        VerificationReponse::create([
                            'verification_id' => $editing->id,
                            'question_id'     => (int) $qId,
                            'option_id'       => $option?->id,
                            'valeur'          => (string) $val,
                        ]);
                    }
                    $editing->pieces()->sync($checkedPieceIds);
                    $editing->controles()->sync($checkedControleIds);
                });

                return response()->json([
                    'status'       => 'saved',
                    'token'        => $editing->token,
                    'redirect_url' => route('recapitulatif.public', ['token' => $editing->token, 'etat' => 'saved']),
                ]);
            }
        }

        $verification = DB::transaction(function () use ($demarche, $cleanAnswers, $checkedPieceIds, $checkedControleIds, $completeness) {
            $v = Verification::create([
                'user_id'          => auth()->id(),
                'demarche_id'      => $demarche->id,
                'token'            => (string) Str::uuid(),
                'pieces_total'     => $completeness['total'],
                'pieces_conformes' => $completeness['conformes'],
                'complet'          => $completeness['complete'],
                'created_at'       => now(),
            ]);

            foreach ($cleanAnswers as $qId => $val) {
                $question = $demarche->questions->firstWhere('id', (int) $qId);
                $option = $question?->options->firstWhere('valeur', (string) $val);
                VerificationReponse::create([
                    'verification_id' => $v->id,
                    'question_id'     => (int) $qId,
                    'option_id'       => $option?->id,
                    'valeur'          => (string) $val,
                ]);
            }

            if (!empty($checkedPieceIds)) {
                $v->pieces()->attach($checkedPieceIds);
            }
            if (!empty($checkedControleIds)) {
                $v->controles()->attach($checkedControleIds);
            }

            return $v;
        });

        Cache::forget('admin_sidebar_counts');

        return response()->json([
            'status'       => 'saved',
            'token'        => $verification->token,
            'redirect_url' => route('recapitulatif.public', ['token' => $verification->token, 'etat' => 'saved']),
        ]);
    }

    /**
     * Page "Mes vérifications" : liste des vérifications de l'utilisateur connecté.
     */
    public function historique(Request $request)
    {
        if (auth()->check() && auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $verifications = Verification::where('user_id', auth()->id())
            ->where('hidden_by_user', false)
            ->with(['demarche'])
            ->orderByDesc('created_at')
            ->get();

        $total      = $verifications->count();
        $complets   = $verifications->where('complet', true)->count();
        $incomplets = $total - $complets;

        return view('user.historique', compact('verifications', 'total', 'complets', 'incomplets'));
    }

    /**
     * Supprimer une vérification de la vue utilisateur (conserve le compteur admin).
     */
    public function historiqueDelete(Verification $verification, Request $request)
    {
        // S'assurer que la vérification appartient à l'utilisateur connecté
        abort_if($verification->user_id !== auth()->id(), 403);

        // On masque la vérification côté utilisateur sans la supprimer de la base
        // afin de préserver les statistiques et le compteur global dans l'admin.
        $verification->update(['hidden_by_user' => true]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['status' => 'deleted']);
        }

        return redirect()->route('historique')->with('toast', 'Vérification supprimée.');
    }

    /**
     * Page publique du récapitulatif accessible par jeton (sans connexion requise).
     */
    public function recapitulatifPublic(string $token, Request $request, MoteurReglesService $moteur)
    {
        $verification = Verification::where('token', $token)
            ->with([
                'demarche.questions.options',
                'demarche.questions.regles.questionSource',
                'demarche.pieces.categorie',
                'demarche.pieces.controles',
                'demarche.pieces.regles.questionSource',
                'reponses',
                'pieces',
                'controles',
            ])
            ->firstOrFail();

        abort_if($verification->hidden_by_user, 404);

        $demarche = $verification->demarche;
        $answers = $verification->reponses->mapWithKeys(fn ($r) => [$r->question_id => $r->valeur])->all();
        $checkedPieceIds = $verification->pieces->pluck('id')->map(fn ($id) => (int) $id)->all();
        $checkedControleIds = $verification->controles->pluck('id')->map(fn ($id) => (int) $id)->all();

        $questions = $moteur->visibleQuestions($demarche, $answers);
        $pieces = $moteur->getRequiredPieces($demarche, $answers);
        $completeness = $moteur->computeCompleteness($pieces, $checkedPieceIds, $checkedControleIds);

        $piecesDetails = $pieces->map(function ($p) use ($moteur, $checkedPieceIds, $checkedControleIds) {
            $status = $moteur->pieceStatus($p, $checkedPieceIds, $checkedControleIds);
            $missingChecks = [];
            if ($status === 'a-verifier') {
                $missingChecks = $p->controles
                    ->filter(fn ($c) => !in_array((int) $c->id, $checkedControleIds, true))
                    ->pluck('libelle')
                    ->values()
                    ->all();
            }
            return [
                'piece'         => $p,
                'status'        => $status,
                'missingChecks' => $missingChecks,
            ];
        });

        $todo = collect()
            ->concat($completeness['manquantes']->map(fn ($p) => ['piece' => $p, 'status' => 'manquante']))
            ->concat($completeness['a_verifier']->map(fn ($p) => ['piece' => $p, 'status' => 'a-verifier']));

        $etat = $request->query('etat');

        return view('user.recapitulatif', compact(
            'verification',
            'demarche',
            'answers',
            'questions',
            'piecesDetails',
            'completeness',
            'todo',
            'etat'
        ));
    }
}
