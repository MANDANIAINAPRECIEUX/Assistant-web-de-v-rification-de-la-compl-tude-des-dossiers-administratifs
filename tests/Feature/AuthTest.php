<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Bon retour parmi nous');
        $response->assertSee('Se connecter avec Google');
    }

    public function test_register_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');
        $response->assertStatus(200);
        $response->assertSee('Créez votre compte');
        $response->assertSee("S'inscrire avec Google", false);
    }

    public function test_forgot_password_screen_can_be_rendered(): void
    {
        $response = $this->get('/forgot-password');
        $response->assertStatus(200);
        $response->assertSee('Mot de passe oublié');
        $response->assertSee('Envoyer le lien de réinitialisation');
    }

    public function test_reset_password_screen_can_be_rendered(): void
    {
        $response = $this->get('/reset-password/sample-token?email=usager@dossierclair.mg');
        $response->assertStatus(200);
        $response->assertSee('Nouveau mot de passe');
        $response->assertSee('Réinitialiser mon mot de passe');
    }

    public function test_users_can_authenticate_and_redirect_based_on_role(): void
    {
        // Usager login
        $response = $this->post('/login', [
            'email'    => 'usager@dossierclair.mg',
            'password' => 'password123',
        ]);
        $this->assertAuthenticated();
        $response->assertRedirect('/');

        // Logout
        $this->post('/logout');
        $this->assertGuest();

        // Admin login
        $response = $this->post('/login', [
            'email'    => 'admin@dossierclair.mg',
            'password' => 'admin123',
        ]);
        $this->assertAuthenticated();
        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_users_can_register_with_default_usager_role(): void
    {
        $testEmail = 'jean.baptiste.' . uniqid() . '@exemple.mg';

        $response = $this->post('/register', [
            'name'                  => 'Jean Baptiste',
            'email'                 => $testEmail,
            'password'              => 'password123',
            'password_confirmation' => 'password123',
            'terms'                 => 'on',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect('/');

        $user = User::where('email', $testEmail)->first();
        $this->assertNotNull($user);
        $this->assertEquals('usager', $user->role);
        $this->assertEquals('Jean Baptiste', $user->name);

        $user->delete();
    }

    public function test_admin_route_is_protected(): void
    {
        // Guest is rejected (either redirected to login or 403)
        $this->post('/logout');
        $response = $this->get('/admin/dashboard');
        // guest middleware or auth middleware
        $this->assertTrue(in_array($response->getStatusCode(), [302, 403]));

        // Usager is rejected with 403
        $usager = User::where('email', 'usager@dossierclair.mg')->first();
        $response = $this->actingAs($usager)->get('/admin/dashboard');
        $response->assertStatus(403);

        // Admin is allowed
        $admin = User::where('email', 'admin@dossierclair.mg')->first();
        $response = $this->actingAs($admin)->get('/admin/dashboard');
        $response->assertStatus(200);
    }

    public function test_forgot_password_returns_neutral_status(): void
    {
        $response = $this->post('/forgot-password', [
            'email' => 'quelconque@exemple.mg',
        ]);

        $response->assertSessionHas('status', 'Si un compte est associé à cette adresse e-mail, un lien de réinitialisation vous a été envoyé.');
    }
}
