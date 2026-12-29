<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @param  array<string, string>  $changes
     * @return array<string, string>
     */
    private function validUser(array $changes = []): array
    {
        return [
            'name' => 'Awa Koné',
            'email' => 'awa@example.com',
            'password' => 'un-long-secret',
            'password_confirmation' => 'un-long-secret',
            ...$changes,
        ];
    }

    public function test_a_new_administrator_can_sign_in(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('admin.users.store'), $this->validUser(['email' => ' Awa@Example.com ']))
            ->assertRedirect(route('admin.users.index'));
        auth()->logout();

        $this->post(route('login.store'), ['email' => 'awa@example.com', 'password' => 'un-long-secret'])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs(User::query()->firstWhere('email', 'awa@example.com'));
    }

    /**
     * @return array<string, array{array<string, string>, string, string}>
     */
    public static function invalidUsers(): array
    {
        return [
            'no name' => [['name' => ''], 'name', 'Indiquez le nom de la personne.'],
            'invalid email' => [['email' => 'awa'], 'email', 'Cette adresse e-mail n’est pas valide.'],
            'known email' => [['email' => 'deja@example.com'], 'email', 'Un compte utilise déjà cette adresse e-mail.'],
            'short password' => [['password' => 'court', 'password_confirmation' => 'court'], 'password', 'Le mot de passe doit compter au moins 12 caractères.'],
            'different passwords' => [['password_confirmation' => 'autre-chose'], 'password', 'Les deux mots de passe sont différents.'],
        ];
    }

    /**
     * @param  array<string, string>  $changes
     */
    #[DataProvider('invalidUsers')]
    public function test_an_invalid_account_is_refused(array $changes, string $field, string $message): void
    {
        $this->actingAs(User::factory()->create(['email' => 'deja@example.com']))
            ->post(route('admin.users.store'), $this->validUser($changes))
            ->assertSessionHasErrors([$field => $message]);

        $this->assertDatabaseCount('users', 1);
    }

    public function test_an_administrator_can_delete_another_account(): void
    {
        $other = User::factory()->create();

        $this->actingAs(User::factory()->create())
            ->delete(route('admin.users.destroy', $other))
            ->assertRedirect(route('admin.users.index'));

        $this->assertModelMissing($other);
    }

    public function test_returns_403_when_deleting_their_own_account(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->delete(route('admin.users.destroy', $user))->assertForbidden();

        $this->assertModelExists($user);
    }

    public function test_the_list_never_offers_to_delete_their_own_account(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $this->actingAs($user)->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee(route('admin.users.destroy', $other))
            ->assertDontSee(route('admin.users.destroy', $user).'"', false);
    }
}
