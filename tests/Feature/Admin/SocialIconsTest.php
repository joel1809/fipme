<?php

namespace Tests\Feature\Admin;

use App\Enums\LogoPlacement;
use App\Enums\SocialIconPlacement;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SocialIconsTest extends TestCase
{
    use RefreshDatabase;

    private function signIn(): static
    {
        return $this->actingAs(User::factory()->create());
    }

    /**
     * @param  array<string, string>  $links
     */
    private function saveLinks(array $links): TestResponse
    {
        return $this->signIn()->put(route('admin.social-icons.update'), ['barre' => '24', 'boutons' => '44', ...$links]);
    }

    public function test_the_icons_have_their_usual_size_until_one_is_saved(): void
    {
        $this->get(route('home'))->assertOk()->assertSee('--social-icon-size: 24px; --social-button-size: 44px"', false);

        $this->signIn()->get(route('admin.social-icons.edit'))
            ->assertOk()
            ->assertViewHas('sizes', ['barre' => 24, 'boutons' => 44]);
    }

    public function test_the_saved_sizes_apply_to_the_site(): void
    {
        $this->signIn()->put(route('admin.social-icons.update'), ['barre' => '18', 'boutons' => '60'])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.social-icons.edit'));

        $this->get(route('home'))->assertOk()->assertSee('--social-icon-size: 18px; --social-button-size: 60px"', false);
        $this->get(route('admin.social-icons.edit'))->assertOk()->assertViewHas('sizes', ['barre' => 18, 'boutons' => 60]);
    }

    public function test_saving_the_icons_leaves_the_logo_unchanged(): void
    {
        Setting::saveSizes(LogoPlacement::class, ['site' => 90, 'menu' => 110, 'connexion' => 240]);

        $this->signIn()->put(route('admin.social-icons.update'), ['barre' => '18', 'boutons' => '60'])
            ->assertSessionHasNoErrors();

        $this->assertSame(['site' => 90, 'menu' => 110, 'connexion' => 240], Setting::sizes(LogoPlacement::class));
        $this->assertSame(['barre' => 18, 'boutons' => 60], Setting::sizes(SocialIconPlacement::class));
    }

    public function test_the_error_page_keeps_the_usual_sizes_when_the_settings_cannot_be_read(): void
    {
        Schema::drop('settings');

        $this->get('/page/introuvable')
            ->assertNotFound()
            ->assertSee('--logo-size: 56px; --social-icon-size: 24px; --social-button-size: 44px"', false);
    }

    /**
     * @return array<string, array{array<string, mixed>, string, string}>
     */
    public static function invalidSizes(): array
    {
        return [
            'missing' => [['barre' => ''], 'barre', 'Indiquez une taille.'],
            'not a number' => [['boutons' => '44px'], 'boutons', 'Indiquez un nombre entier de pixels.'],
            'too small' => [['boutons' => '31'], 'boutons', 'Choisissez une taille entre 32 et 72 pixels.'],
            'too large' => [['barre' => '41'], 'barre', 'Choisissez une taille entre 14 et 40 pixels.'],
        ];
    }

    /**
     * @param  array<string, mixed>  $changes
     */
    #[DataProvider('invalidSizes')]
    public function test_an_invalid_size_is_refused(array $changes, string $field, string $message): void
    {
        $this->signIn()->put(route('admin.social-icons.update'), ['barre' => '24', 'boutons' => '44', ...$changes])
            ->assertSessionHasErrors([$field => $message]);

        $this->assertDatabaseCount('settings', 0);
    }

    public function test_the_usual_links_are_shown_until_others_are_saved(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('href="https://www.facebook.com/FipmeDigital"', false)
            ->assertDontSee('aria-label="TikTok"', false);

        $this->signIn()->get(route('admin.social-icons.edit'))
            ->assertOk()
            ->assertSee('value="https://www.facebook.com/FipmeDigital"', false);
    }

    public function test_the_saved_links_replace_the_usual_ones_on_the_site(): void
    {
        $this->saveLinks(['facebook' => 'https://www.facebook.com/nouvelle-page', 'tiktok' => 'https://www.tiktok.com/@fipme'])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.social-icons.edit'));

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('href="https://www.facebook.com/nouvelle-page"', false)
            ->assertSee('href="https://www.tiktok.com/@fipme"', false)
            ->assertDontSee('https://www.facebook.com/FipmeDigital');
    }

    public function test_an_emptied_link_disappears_from_the_site(): void
    {
        $this->saveLinks(['facebook' => ''])->assertSessionHasNoErrors();

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('aria-label="Facebook"', false)
            ->assertSee('aria-label="LinkedIn"', false);
        $this->get(route('admin.social-icons.edit'))
            ->assertOk()
            ->assertDontSee('https://www.facebook.com/FipmeDigital');
    }

    public function test_the_site_does_not_invite_to_follow_when_every_link_is_empty(): void
    {
        $this->get(route('home'))->assertOk()->assertSee('Nous suivre');

        $this->saveLinks(array_fill_keys(['facebook', 'x', 'linkedin', 'youtube', 'instagram', 'tiktok', 'whatsapp'], ''))
            ->assertSessionHasNoErrors();

        $this->get(route('home'))->assertOk()->assertDontSee('Nous suivre');
    }

    public function test_the_form_can_be_saved_as_it_is_displayed(): void
    {
        $links = $this->signIn()->get(route('admin.social-icons.edit'))->assertOk()->viewData('links');

        $this->saveLinks($links)->assertSessionHasNoErrors();

        $this->assertSame($links, Setting::socialLinks());
    }

    public function test_the_error_page_keeps_the_usual_links_when_the_settings_cannot_be_read(): void
    {
        Schema::drop('settings');

        $this->get('/page/introuvable')
            ->assertNotFound()
            ->assertSee('href="https://www.facebook.com/FipmeDigital"', false);
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function invalidLinks(): array
    {
        return [
            'no protocol' => ['www.facebook.com/fipme', 'Cette adresse n’est pas valide. Elle commence par https://'],
            'script' => ['javascript:alert(1)', 'Cette adresse n’est pas valide. Elle commence par https://'],
            'too long' => ['https://www.facebook.com/'.str_repeat('a', 231), 'Ce champ ne peut pas dépasser 255 caractères.'],
        ];
    }

    #[DataProvider('invalidLinks')]
    public function test_an_invalid_link_is_refused(string $url, string $message): void
    {
        $this->saveLinks(['facebook' => $url])->assertSessionHasErrors(['facebook' => $message]);

        $this->assertDatabaseCount('settings', 0);
    }

    public function test_a_guest_cannot_change_the_icons(): void
    {
        $this->put(route('admin.social-icons.update'), ['barre' => '18', 'boutons' => '60', 'facebook' => 'https://www.facebook.com/nouvelle-page'])
            ->assertRedirect(route('login'));

        $this->assertDatabaseCount('settings', 0);
    }
}
