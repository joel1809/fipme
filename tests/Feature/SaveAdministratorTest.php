<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SaveAdministratorTest extends TestCase
{
    use RefreshDatabase;

    private const string PASSWORD_QUESTION = 'Mot de passe (12 caractères au moins)';

    private const string CONFIRMATION_QUESTION = 'Le même mot de passe, pour vérifier';

    public function test_it_creates_the_first_administrator(): void
    {
        $this->artisan('fipme:admin')
            ->expectsQuestion('Adresse e-mail', 'Awa@Example.com')
            ->expectsQuestion('Nom complet', 'Awa Koné')
            ->expectsQuestion(self::PASSWORD_QUESTION, 'un-long-secret')
            ->expectsQuestion(self::CONFIRMATION_QUESTION, 'un-long-secret')
            ->assertSuccessful();

        $user = User::query()->sole();
        $this->assertSame(['Awa Koné', 'awa@example.com'], [$user->name, $user->email]);
        $this->assertTrue(Hash::check('un-long-secret', $user->password));
    }

    public function test_it_changes_the_password_of_a_known_account(): void
    {
        $user = User::factory()->create(['name' => 'Awa Koné', 'email' => 'awa@example.com']);

        $this->artisan('fipme:admin', ['email' => 'awa@example.com'])
            ->expectsConfirmation('Le compte de Awa Koné existe déjà. Changer son mot de passe ?', 'yes')
            ->expectsQuestion(self::PASSWORD_QUESTION, 'un-nouveau-secret')
            ->expectsQuestion(self::CONFIRMATION_QUESTION, 'un-nouveau-secret')
            ->assertSuccessful();

        $this->assertDatabaseCount('users', 1);
        $this->assertTrue(Hash::check('un-nouveau-secret', $user->fresh()->password));
    }

    public function test_it_refuses_a_short_password(): void
    {
        $this->artisan('fipme:admin', ['email' => 'awa@example.com'])
            ->expectsQuestion('Nom complet', 'Awa Koné')
            ->expectsQuestion(self::PASSWORD_QUESTION, 'court')
            ->expectsQuestion(self::CONFIRMATION_QUESTION, 'court')
            ->expectsOutputToContain('Le mot de passe doit compter au moins 12 caractères.')
            ->assertFailed();

        $this->assertDatabaseCount('users', 0);
    }
}
