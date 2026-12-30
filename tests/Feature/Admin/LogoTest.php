<?php

namespace Tests\Feature\Admin;

use App\Enums\LogoPlacement;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class LogoTest extends TestCase
{
    use RefreshDatabase;

    private function signIn(): static
    {
        return $this->actingAs(User::factory()->create());
    }

    public function test_every_logo_has_its_usual_size_until_one_is_saved(): void
    {
        $this->get(route('home'))->assertOk()->assertSee('<html lang="fr" style="--logo-size: 56px;', false);
        $this->get(route('login'))->assertOk()->assertSee('--logo-size: 180px', false);

        $this->signIn()->get(route('admin.logo.edit'))
            ->assertOk()
            ->assertViewHas('sizes', ['site' => 56, 'menu' => 72, 'connexion' => 180]);
    }

    public function test_the_saved_sizes_apply_to_the_site_and_the_administration(): void
    {
        $this->signIn()->put(route('admin.logo.update'), ['site' => '90', 'menu' => '110', 'connexion' => '240'])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.logo.edit'));

        $this->get(route('admin.dashboard'))->assertOk()->assertSee('--logo-size: 110px', false);
        $this->get(route('home'))->assertOk()->assertSee('<html lang="fr" style="--logo-size: 90px;', false);

        auth()->logout();
        $this->get(route('login'))->assertOk()->assertSee('--logo-size: 240px', false);
    }

    public function test_a_size_can_be_changed_again(): void
    {
        Setting::saveSizes(LogoPlacement::class, ['site' => 90, 'menu' => 110, 'connexion' => 240]);

        $this->signIn()->put(route('admin.logo.update'), ['site' => '60', 'menu' => '110', 'connexion' => '240'])
            ->assertSessionHasNoErrors();

        $this->assertSame(60, Setting::size(LogoPlacement::Site));
        $this->assertDatabaseCount('settings', 3);
    }

    /**
     * @return array<string, array{array<string, mixed>, string, string}>
     */
    public static function invalidSizes(): array
    {
        return [
            'missing' => [['site' => ''], 'site', 'Indiquez une taille.'],
            'not a number' => [['menu' => '80px'], 'menu', 'Indiquez un nombre entier de pixels.'],
            'too small' => [['connexion' => '79'], 'connexion', 'Choisissez une taille entre 80 et 280 pixels.'],
            'too large' => [['site' => '121'], 'site', 'Choisissez une taille entre 40 et 120 pixels.'],
        ];
    }

    /**
     * @param  array<string, mixed>  $changes
     */
    #[DataProvider('invalidSizes')]
    public function test_an_invalid_size_is_refused(array $changes, string $field, string $message): void
    {
        $this->signIn()->put(route('admin.logo.update'), ['site' => '56', 'menu' => '72', 'connexion' => '180', ...$changes])
            ->assertSessionHasErrors([$field => $message]);

        $this->assertDatabaseCount('settings', 0);
    }

    public function test_a_guest_cannot_change_the_logo(): void
    {
        $this->put(route('admin.logo.update'), ['site' => '90', 'menu' => '110', 'connexion' => '240'])
            ->assertRedirect(route('login'));

        $this->assertDatabaseCount('settings', 0);
    }
}
