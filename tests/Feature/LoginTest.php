<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_renders(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk();
        $response->assertSee('Iniciar sesión');
    }

    public function test_guest_is_redirected_to_login_from_productos(): void
    {
        $response = $this->get(route('productos.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_is_redirected_from_login_to_productos(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('login'));

        $response->assertRedirect(route('productos.index'));
    }

    public function test_empty_login_rejects_required_fields(): void
    {
        $response = $this->from(route('login'))->post(route('login'), []);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors([
            'email' => 'El correo es obligatorio.',
            'password' => 'La contraseña es obligatoria.',
        ]);
        $this->assertGuest();
    }

    public function test_invalid_email_is_rejected(): void
    {
        $response = $this->from(route('login'))->post(route('login'), [
            'email' => 'no-es-correo',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors([
            'email' => 'El correo no es válido.',
        ]);
        $this->assertGuest();
    }

    public function test_wrong_password_is_rejected(): void
    {
        $user = User::factory()->create();

        $response = $this->from(route('login'))->post(route('login'), [
            'email' => $user->email,
            'password' => 'incorrecta',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors([
            'email' => 'El correo o la contraseña no son correctos.',
        ]);
        $this->assertGuest();
    }

    public function test_valid_credentials_authenticate_and_redirect_to_intended_url(): void
    {
        $user = User::factory()->create();

        $this->get(route('productos.create'));

        $response = $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password',
            'remember' => '1',
        ]);

        $response->assertRedirect(route('productos.create'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_logout_ends_the_session(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('logout'));

        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_login_is_rate_limited_after_five_attempts(): void
    {
        $user = User::factory()->create();

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->from(route('login'))->post(route('login'), [
                'email' => $user->email,
                'password' => 'incorrecta',
            ])->assertRedirect(route('login'));
        }

        $response = $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'incorrecta',
        ]);

        $response->assertTooManyRequests();
        $this->assertGuest();
    }
}
