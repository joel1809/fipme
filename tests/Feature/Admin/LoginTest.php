<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{string, string}>
     */
    public static function protectedPages(): array
    {
        return [
            'dashboard' => ['get', '/admin'],
            'articles' => ['get', '/admin/articles'],
            'new article' => ['get', '/admin/articles/nouveau'],
            'article creation' => ['post', '/admin/articles'],
            'events' => ['get', '/admin/evenements'],
            'documents' => ['get', '/admin/documents'],
            'job offers' => ['get', '/admin/offres-demploi'],
            'messages' => ['get', '/admin/messages'],
            'administrators' => ['get', '/admin/administrateurs'],
            'administrator creation' => ['post', '/admin/administrateurs'],
            'logo' => ['get', '/admin/logo'],
            'account' => ['get', '/admin/mon-compte'],
            'password change' => ['put', '/admin/mon-compte/mot-de-passe'],
        ];
    }

    #[DataProvider('protectedPages')]
    public function test_a_guest_is_sent_to_the_login_page(string $method, string $address): void
    {
        $this->{$method}($address)->assertRedirect(route('login'));
    }

    public function test_the_login_page_is_hidden_from_search_engines(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('content="noindex, nofollow"', false);
    }

    public function test_an_administrator_signs_in_and_reaches_the_requested_page(): void
    {
        $user = User::factory()->create(['email' => 'awa@example.com']);
        $this->get(route('admin.messages.index'));

        $this->post(route('login.store'), ['email' => 'Awa@Example.com', 'password' => 'password'])
            ->assertRedirect(route('admin.messages.index'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_a_wrong_password_is_refused(): void
    {
        $user = User::factory()->create();

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'mauvais'])
            ->assertSessionHasErrors(['email' => 'Adresse e-mail ou mot de passe incorrect.']);

        $this->assertGuest();
    }

    public function test_a_sixth_attempt_is_blocked_even_with_the_right_password(): void
    {
        $this->freezeTime();
        $user = User::factory()->create();

        foreach (range(1, 5) as $attempt) {
            $this->post(route('login.store'), ['email' => $user->email, 'password' => 'mauvais']);
        }

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors(['email' => 'Trop de tentatives. Réessayez dans 60 secondes.']);

        $this->assertGuest();
    }

    public function test_a_signed_in_administrator_skips_the_login_page(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('login'))
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_signing_out_ends_the_session(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('admin.logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
