<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_profile_can_be_changed(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put(route('admin.account.update'), ['name' => 'Awa Koné', 'email' => 'Awa@Example.com'])
            ->assertRedirect(route('admin.account.edit'));

        $this->assertSame(['Awa Koné', 'awa@example.com'], [$user->fresh()->name, $user->fresh()->email]);
    }

    public function test_the_email_of_another_account_is_refused(): void
    {
        User::factory()->create(['email' => 'pris@example.com']);

        $this->actingAs(User::factory()->create())
            ->put(route('admin.account.update'), ['name' => 'Awa', 'email' => 'pris@example.com'])
            ->assertSessionHasErrors(['email' => 'Un autre compte utilise déjà cette adresse e-mail.']);
    }

    public function test_the_password_can_be_changed(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put(route('admin.password.update'), [
                'current_password' => 'password',
                'password' => 'un-nouveau-secret',
                'password_confirmation' => 'un-nouveau-secret',
            ])
            ->assertRedirect(route('admin.account.edit'));

        $this->assertTrue(Hash::check('un-nouveau-secret', $user->fresh()->password));
        $this->get(route('admin.dashboard'))->assertOk();
    }

    public function test_the_password_is_kept_when_the_current_one_is_wrong(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put(route('admin.password.update'), [
                'current_password' => 'mauvais',
                'password' => 'un-nouveau-secret',
                'password_confirmation' => 'un-nouveau-secret',
            ])
            ->assertSessionHasErrors(['current_password' => 'Ce n’est pas votre mot de passe actuel.']);

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_a_session_opened_before_a_password_change_is_closed(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get(route('admin.dashboard'))->assertOk();

        User::query()->find($user->id)->update(['password' => 'change-depuis-un-autre-poste']);
        auth()->forgetGuards();

        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }
}
