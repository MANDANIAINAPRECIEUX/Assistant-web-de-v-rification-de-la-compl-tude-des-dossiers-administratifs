<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Demarche;
use App\Models\Piece;
use App\Models\Question;
use App\Models\User;
use App\Models\Verification;
use App\Models\VerificationReponse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_admin_dashboard_renders_real_database_counts(): void
    {
        $admin = User::where('email', 'admin@dossierclair.mg')->firstOrFail();

        $response = $this->actingAs($admin)->get('/admin/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Tableau de bord');
        $response->assertSee((string) Verification::count());
    }

    public function test_admin_demarches_crud_and_delete_protection(): void
    {
        $admin = User::where('email', 'admin@dossierclair.mg')->firstOrFail();

        // Create
        $this->actingAs($admin)->post('/admin/demarches', [
            'titre' => 'Acte de mariage',
            'description_courte' => 'Préparer son dossier de mariage civil.',
            'bureau' => 'Commune urbaine',
            'icone' => 'file-text',
            'source_label' => 'État civil',
            'actif' => '1',
        ])->assertRedirect(route('admin.demarches'));

        $demarche = Demarche::where('titre', 'Acte de mariage')->first();
        $this->assertNotNull($demarche);
        $this->assertFalse($demarche->questions()->exists());

        // Update & Toggle
        $this->actingAs($admin)->put('/admin/demarches/' . $demarche->id, [
            'titre' => 'Acte de mariage civil',
            'description_courte' => 'Dossier complet pour la mairie.',
            'bureau' => 'Mairie',
            'icone' => 'file-text',
            'source_label' => 'État civil',
            'actif' => '1',
        ])->assertRedirect(route('admin.demarches'));

        $this->assertDatabaseHas('demarches', ['id' => $demarche->id, 'titre' => 'Acte de mariage civil']);

        $this->actingAs($admin)->patch('/admin/demarches/' . $demarche->id . '/toggle')
            ->assertRedirect(route('admin.demarches'));
        $this->assertFalse((bool) $demarche->fresh()->actif);

        // Delete allowed when no verifications exist
        $this->actingAs($admin)->delete('/admin/demarches/' . $demarche->id)
            ->assertRedirect(route('admin.demarches'));
        $this->assertDatabaseMissing('demarches', ['id' => $demarche->id]);

        // Delete blocked when verifications exist (e.g. Passeport)
        $passeport = Demarche::where('slug', 'passeport')->firstOrFail();
        $this->actingAs($admin)->delete('/admin/demarches/' . $passeport->id)
            ->assertRedirect(route('admin.demarches'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('demarches', ['id' => $passeport->id]);
    }

    public function test_admin_pieces_and_questions_crud(): void
    {
        $admin = User::where('email', 'admin@dossierclair.mg')->firstOrFail();
        $demarche = Demarche::where('slug', 'location')->firstOrFail();
        $cat = Category::firstOrFail();

        // Create Question
        $this->actingAs($admin)->post('/admin/questions', [
            'demarche_id' => $demarche->id,
            'libelle' => 'Avez-vous un animal de compagnie ?',
            'aide' => 'Certains bailleurs le demandent.',
            'options_text' => "Oui\nNon",
        ])->assertRedirect(route('admin.questions', ['demarche_id' => $demarche->id]));

        $question = Question::where('libelle', 'Avez-vous un animal de compagnie ?')->first();
        $this->assertNotNull($question);
        $this->assertCount(2, $question->options);

        // Create Piece with Controle
        $this->actingAs($admin)->post('/admin/pieces', [
            'demarche_id' => $demarche->id,
            'categorie_nom' => $cat->nom,
            'titre' => 'Attestation de domicile test',
            'description' => 'Document récent.',
            'controles_text' => "Moins de 3 mois\nSignée",
            'facultative' => '0',
        ])->assertRedirect(route('admin.pieces', ['demarche_id' => $demarche->id]));

        $piece = Piece::where('titre', 'Attestation de domicile test')->first();
        $this->assertNotNull($piece);
        $this->assertCount(2, $piece->controles);

        // Delete Piece & Question
        $this->actingAs($admin)->delete('/admin/pieces/' . $piece->id)
            ->assertRedirect(route('admin.pieces', ['demarche_id' => $demarche->id]));
        $this->assertDatabaseMissing('pieces', ['id' => $piece->id]);

        $this->actingAs($admin)->delete('/admin/questions/' . $question->id)
            ->assertRedirect(route('admin.questions', ['demarche_id' => $demarche->id]));
        $this->assertDatabaseMissing('questions', ['id' => $question->id]);
    }

    public function test_admin_sandbox_tester_never_writes_to_database(): void
    {
        $admin = User::where('email', 'admin@dossierclair.mg')->firstOrFail();
        $passeport = Demarche::where('slug', 'passeport')->with('questions')->firstOrFail();

        $beforeVerifCount = Verification::count();
        $beforeReponseCount = VerificationReponse::count();

        $this->actingAs($admin)->get('/admin/tester')->assertStatus(200);

        $qAge = $passeport->questions->firstWhere('code', 'age');
        $res = $this->actingAs($admin)->postJson('/admin/tester/evaluer', [
            'demarche_id' => $passeport->id,
            'reponses' => [$qAge->id => '18-20'],
            'checked_piece_ids' => [],
            'checked_controle_ids' => [],
        ]);

        $res->assertStatus(200)
            ->assertJsonStructure(['visible_questions', 'required_pieces', 'completeness']);

        // Aucune écriture en base
        $this->assertEquals($beforeVerifCount, Verification::count());
        $this->assertEquals($beforeReponseCount, VerificationReponse::count());
    }

    public function test_admin_update_preserves_historique_and_validates_rules(): void
    {
        $admin = User::where('email', 'admin@dossierclair.mg')->firstOrFail();
        $passeport = Demarche::where('slug', 'passeport')->with(['pieces.controles', 'questions.options'])->firstOrFail();
        $cin = Demarche::where('slug', 'cin')->with('questions.options')->firstOrFail();

        // 1. Validation stricte : refuser une règle dont la question appartient à une autre démarche
        $qCin = $cin->questions->firstOrFail();
        $optCin = $qCin->options->firstOrFail();
        $this->actingAs($admin)->post('/admin/pieces', [
            'demarche_id' => $passeport->id,
            'categorie_nom' => 'Identité',
            'titre' => 'Pièce règle invalide',
            'controles_text' => 'Contrôle 1',
            'condition_question_id' => (string) $qCin->id,
            'condition_operateur' => 'egal',
            'condition_valeur' => $optCin->valeur,
        ])->assertSessionHas('error');
        $this->assertDatabaseMissing('pieces', ['titre' => 'Pièce règle invalide']);

        // 2. Mise à jour non destructive d'une pièce : les IDs des contrôles conservés ne changent pas
        $piece = $passeport->pieces->first(fn ($p) => $p->controles->isNotEmpty());
        $firstCtrl = $piece->controles->first();
        $lines = $piece->controles->pluck('libelle')->push('Nouveau contrôle ajouté')->implode("\n");

        $this->actingAs($admin)->put('/admin/pieces/' . $piece->id, [
            'titre' => $piece->titre,
            'categorie_nom' => $piece->categorie->nom,
            'controles_text' => $lines,
            'condition_question_id' => 'always',
        ])->assertRedirect(route('admin.pieces', ['demarche_id' => $passeport->id]));

        $this->assertDatabaseHas('controles', [
            'id' => $firstCtrl->id,
            'piece_id' => $piece->id,
            'libelle' => $firstCtrl->libelle,
        ]);

        // 3. Mise à jour non destructive d'une question : les IDs des options conservées ne changent pas
        $question = $passeport->questions->firstOrFail();
        $firstOpt = $question->options->firstOrFail();
        $optLines = $question->options->pluck('libelle')->push('Autre choix test')->implode("\n");

        $this->actingAs($admin)->put('/admin/questions/' . $question->id, [
            'libelle' => $question->libelle,
            'options_text' => $optLines,
        ])->assertRedirect(route('admin.questions', ['demarche_id' => $passeport->id]));

        $this->assertDatabaseHas('question_options', [
            'id' => $firstOpt->id,
            'question_id' => $question->id,
            'libelle' => $firstOpt->libelle,
        ]);

        // 4. Suppression bloquée si pièce ou question utilisée dans des vérifications
        if (\Illuminate\Support\Facades\DB::table('verification_pieces')->where('piece_id', $piece->id)->exists()) {
            $this->actingAs($admin)->delete('/admin/pieces/' . $piece->id)
                ->assertSessionHas('error');
            $this->assertDatabaseHas('pieces', ['id' => $piece->id]);
        }

        if (\Illuminate\Support\Facades\DB::table('verification_reponses')->where('question_id', $question->id)->exists()) {
            $this->actingAs($admin)->delete('/admin/questions/' . $question->id)
                ->assertSessionHas('error');
            $this->assertDatabaseHas('questions', ['id' => $question->id]);
        }
    }

    public function test_admin_can_manage_conditional_questions(): void
    {
        $admin = User::where('email', 'admin@dossierclair.mg')->firstOrFail();
        $passeport = Demarche::where('slug', 'passeport')->with('questions.options')->firstOrFail();
        $qSource = $passeport->questions->firstOrFail();
        $optSource = $qSource->options->firstOrFail();

        // 1. Créer une question conditionnelle
        $this->actingAs($admin)->post('/admin/questions', [
            'demarche_id'           => $passeport->id,
            'libelle'               => 'Question conditionnelle test ?',
            'options_text'          => "Oui\nNon",
            'condition_question_id' => (string) $qSource->id,
            'condition_valeur'      => $optSource->valeur,
        ])->assertRedirect(route('admin.questions', ['demarche_id' => $passeport->id]));

        $created = \App\Models\Question::where('demarche_id', $passeport->id)
            ->where('libelle', 'Question conditionnelle test ?')
            ->firstOrFail();

        $this->assertDatabaseHas('regles', [
            'question_id'        => $created->id,
            'question_source_id' => $qSource->id,
            'operateur'          => 'egal',
            'valeur'             => $optSource->valeur,
        ]);

        // 2. Refuser qu'une question dépende d'elle-même
        $this->actingAs($admin)->put('/admin/questions/' . $created->id, [
            'libelle'               => $created->libelle,
            'options_text'          => "Oui\nNon",
            'condition_question_id' => (string) $created->id,
            'condition_valeur'      => 'oui',
        ])->assertSessionHas('error');

        // 3. Passer la condition à 'always' supprime la règle
        $this->actingAs($admin)->put('/admin/questions/' . $created->id, [
            'libelle'               => $created->libelle,
            'options_text'          => "Oui\nNon",
            'condition_question_id' => 'always',
        ])->assertRedirect(route('admin.questions', ['demarche_id' => $passeport->id]));

        $this->assertDatabaseMissing('regles', ['question_id' => $created->id]);

        // 4. Créer une pièce avec une nouvelle catégorie (sans colonne slug)
        $this->actingAs($admin)->post('/admin/pieces', [
            'demarche_id'    => $passeport->id,
            'categorie_nom'  => 'Catégorie Inédite Test',
            'titre'          => 'Pièce Nouvelle Catégorie',
            'controles_text' => 'Contrôle unique',
        ])->assertRedirect(route('admin.pieces', ['demarche_id' => $passeport->id]));

        $this->assertDatabaseHas('categories', ['nom' => 'Catégorie Inédite Test']);
        $this->assertDatabaseHas('pieces', ['titre' => 'Pièce Nouvelle Catégorie']);

        // 5. Renommer un choix de réponse utilisé dans une vérification ne supprime pas la réponse (nullOnDelete)
        $rep = \App\Models\VerificationReponse::whereNotNull('option_id')->first();
        if ($rep) {
            $qUsed = \App\Models\Question::with('options')->findOrFail($rep->question_id);
            $newOptions = $qUsed->options->map(function ($o) use ($rep) {
                return $o->id === $rep->option_id ? $o->libelle . ' (corrigé)' : $o->libelle;
            })->implode("\n");

            $this->actingAs($admin)->put('/admin/questions/' . $qUsed->id, [
                'libelle'      => $qUsed->libelle,
                'options_text' => $newOptions,
            ])->assertRedirect(route('admin.questions', ['demarche_id' => $qUsed->demarche_id]));

            $this->assertDatabaseHas('verification_reponses', [
                'id'     => $rep->id,
                'valeur' => $rep->valeur,
            ]);
        }
    }
}
