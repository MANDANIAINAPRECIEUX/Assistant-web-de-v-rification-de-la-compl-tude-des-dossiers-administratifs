<?php

namespace Tests\Feature;

use App\Models\Demarche;
use App\Models\User;
use App\Models\Verification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AssistantVerificationTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_guest_is_redirected_to_login_from_assistant_and_historique(): void
    {
        $this->get('/verification')->assertRedirect(route('login'));
        $this->get('/historique')->assertRedirect(route('login'));
    }

    public function test_admin_is_redirected_to_admin_dashboard_from_user_pages(): void
    {
        $admin = User::where('email', 'admin@dossierclair.mg')->firstOrFail();

        $this->actingAs($admin)->get('/')->assertRedirect(route('admin.dashboard'));
        $this->actingAs($admin)->get('/verification')->assertRedirect(route('admin.dashboard'));
        $this->actingAs($admin)->get('/historique')->assertRedirect(route('admin.dashboard'));
    }

    public function test_usager_can_open_assistant_and_save_verification_without_duplicates(): void
    {
        $usager = User::where('email', 'usager@dossierclair.mg')->firstOrFail();
        $passeport = Demarche::where('slug', 'passeport')->with(['questions', 'pieces.controles'])->firstOrFail();

        $this->actingAs($usager)->get('/verification')
            ->assertStatus(200)
            ->assertSee('Passeport');

        $qMotif = $passeport->questions->firstWhere('code', 'motif');
        $qAge = $passeport->questions->firstWhere('code', 'age');
        $qNom = $passeport->questions->firstWhere('code', 'nomEtranger');
        $piece = $passeport->pieces->first();
        $controle = $piece->controles->first();

        $payload = [
            'demarche_id' => $passeport->id,
            'answers' => [
                $qMotif->id => 'nouvelle',
                $qAge->id => '18-20',
                $qNom->id => 'non',
            ],
            'checked_piece_ids' => [$piece->id],
            'checked_controle_ids' => $controle ? [$controle->id] : [],
        ];

        $initialCount = Verification::count();

        // 1er enregistrement -> saved
        $res1 = $this->actingAs($usager)->postJson('/verification/save', $payload);
        $res1->assertStatus(200)->assertJsonPath('status', 'saved');
        $token = $res1->json('token');
        $this->assertNotEmpty($token);
        $this->assertEquals($initialCount + 1, Verification::count());

        // 2e enregistrement identique -> duplicate, même token, pas de nouvelle ligne
        $res2 = $this->actingAs($usager)->postJson('/verification/save', $payload);
        $res2->assertStatus(200)
            ->assertJsonPath('status', 'duplicate')
            ->assertJsonPath('token', $token);
        $this->assertEquals($initialCount + 1, Verification::count());
    }

    public function test_shared_recap_link_is_public_readonly_and_does_not_write_to_db(): void
    {
        $verif = Verification::firstOrFail();
        $initialCount = Verification::count();

        // Accessible sans authentification
        $response = $this->get('/recapitulatif/' . $verif->token);
        $response->assertStatus(200);
        $response->assertSee($verif->demarche->titre);

        // Aucune écriture en base
        $this->assertEquals($initialCount, Verification::count());

        // Jeton inconnu -> 404
        $this->get('/recapitulatif/00000000-0000-0000-0000-000000000000')->assertStatus(404);
    }

    public function test_historique_is_scoped_to_user_and_delete_preserves_admin_count(): void
    {
        $usager = User::where('email', 'usager@dossierclair.mg')->firstOrFail();
        $autre = User::create([
            'name' => 'Autre Usager',
            'email' => 'autre@dossierclair.mg',
            'password' => Hash::make('password123'),
            'role' => 'usager',
        ]);

        $passeport = Demarche::where('slug', 'passeport')->firstOrFail();
        $verifUsager = Verification::create([
            'user_id' => $usager->id,
            'demarche_id' => $passeport->id,
            'token' => (string) \Illuminate\Support\Str::uuid(),
            'pieces_total' => 5,
            'pieces_conformes' => 5,
            'complet' => true,
            'created_at' => now(),
        ]);

        // L'autre usager ne voit pas la vérification de $usager et ne peut pas la supprimer
        $this->actingAs($autre)->get('/historique')
            ->assertStatus(200)
            ->assertDontSee($verifUsager->token);

        $this->actingAs($autre)->deleteJson('/historique/' . $verifUsager->id)
            ->assertStatus(403);

        // $usager voit sa vérification
        $this->actingAs($usager)->get('/historique')
            ->assertStatus(200)
            ->assertSee($verifUsager->token);

        $totalBeforeDelete = Verification::count();

        // Suppression par $usager -> masquée dans son historique, mais compteur admin intact
        $this->actingAs($usager)->deleteJson('/historique/' . $verifUsager->id)
            ->assertStatus(200)
            ->assertJsonPath('status', 'deleted');

        $this->actingAs($usager)->get('/historique')
            ->assertStatus(200)
            ->assertDontSee($verifUsager->token);

        $this->assertEquals($totalBeforeDelete, Verification::count());

        // Le lien public d'une vérification masquée renvoie 404
        $this->get('/recapitulatif/' . $verifUsager->token)->assertStatus(404);
    }
}
