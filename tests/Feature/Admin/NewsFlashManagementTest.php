<?php

namespace Tests\Feature\Admin;

use App\Models\NewsFlash;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class NewsFlashManagementTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @param  array<string, mixed>  $changes
     * @return array<string, mixed>
     */
    private function validFlash(array $changes = []): array
    {
        return [
            'text' => 'Assemblée générale le 15 janvier',
            'url' => 'https://fipme.ci/assemblee',
            'starts_on' => today()->format('Y-m-d'),
            'ends_on' => today()->addMonth()->format('Y-m-d'),
            ...$changes,
        ];
    }

    private function signIn(): static
    {
        return $this->actingAs(User::factory()->create());
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function statuses(): array
    {
        return [
            'online' => ['en-ligne', 'Message en ligne'],
            'scheduled' => ['programme', 'Message à venir'],
            'ended' => ['termine', 'Message passé'],
        ];
    }

    #[DataProvider('statuses')]
    public function test_the_list_can_be_filtered_by_status(string $status, string $expectedText): void
    {
        NewsFlash::factory()->create(['text' => 'Message en ligne']);
        NewsFlash::factory()->scheduled()->create(['text' => 'Message à venir']);
        NewsFlash::factory()->ended()->create(['text' => 'Message passé']);

        $this->signIn()->get(route('admin.news-flashes.index', ['statut' => $status]))
            ->assertOk()
            ->assertViewHas('flashes', fn ($flashes): bool => $flashes->pluck('text')->all() === [$expectedText]
                && $flashes->sole()->status()->value === $status);
    }

    public function test_a_new_flash_appears_at_the_top_of_the_site(): void
    {
        $this->signIn()->post(route('admin.news-flashes.store'), $this->validFlash())
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.news-flashes.index'));

        $this->get(route('home'))->assertSeeInOrder(['Infos flash', 'href="https://fipme.ci/assemblee"', 'Assemblée générale le 15 janvier'], false);
    }

    public function test_the_link_and_the_last_day_are_optional(): void
    {
        $this->signIn()->post(route('admin.news-flashes.store'), $this->validFlash(['url' => '', 'ends_on' => '']))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('news_flashes', ['text' => 'Assemblée générale le 15 janvier', 'url' => null, 'ends_on' => null]);
    }

    /**
     * @return array<string, array{array<string, mixed>, string, string}>
     */
    public static function invalidFlashes(): array
    {
        return [
            'no text' => [['text' => ''], 'text', 'Écrivez le message à afficher.'],
            'text too long' => [['text' => str_repeat('a', 161)], 'text', 'Ce champ ne peut pas dépasser 160 caractères.'],
            'incomplete address' => [['url' => 'fipme.ci'], 'url', 'Cette adresse n’est pas valide. Elle commence par https://'],
            'script as an address' => [['url' => 'javascript:alert(1)'], 'url', 'Cette adresse n’est pas valide. Elle commence par https://'],
            'no first day' => [['starts_on' => ''], 'starts_on', 'Indiquez le premier jour d’affichage.'],
            'last day before the first' => [['ends_on' => '2020-01-01'], 'ends_on', 'Le dernier jour doit suivre le premier.'],
        ];
    }

    /**
     * @param  array<string, mixed>  $changes
     */
    #[DataProvider('invalidFlashes')]
    public function test_an_invalid_flash_is_refused(array $changes, string $field, string $message): void
    {
        $this->signIn()->post(route('admin.news-flashes.store'), $this->validFlash($changes))
            ->assertSessionHasErrors([$field => $message]);

        $this->assertDatabaseCount('news_flashes', 0);
    }

    public function test_a_flash_can_be_corrected(): void
    {
        $flash = NewsFlash::factory()->create(['text' => 'Assemblé générale']);

        $this->signIn()->get(route('admin.news-flashes.edit', $flash))->assertOk()->assertSee('value="Assemblé générale"', false);
        $this->put(route('admin.news-flashes.update', $flash), $this->validFlash())
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.news-flashes.index'));

        $this->assertSame('Assemblée générale le 15 janvier', $flash->refresh()->text);
    }

    public function test_a_flash_can_be_deleted(): void
    {
        $flash = NewsFlash::factory()->create();

        $this->signIn()->delete(route('admin.news-flashes.destroy', $flash))
            ->assertRedirect(route('admin.news-flashes.index'));

        $this->assertModelMissing($flash);
    }

    public function test_a_guest_cannot_publish_a_flash(): void
    {
        $this->post(route('admin.news-flashes.store'), $this->validFlash())->assertRedirect(route('login'));

        $this->assertDatabaseCount('news_flashes', 0);
    }
}
