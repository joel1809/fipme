<?php

namespace Tests\Feature\Admin;

use App\Enums\ActivityIcon;
use App\Models\Activity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ActivityManagementTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @param  array<string, mixed>  $changes
     * @return array<string, mixed>
     */
    private function validActivity(array $changes = []): array
    {
        return [
            'title' => 'Mentorat',
            'text' => 'Des dirigeants expérimentés conseillent les jeunes entrepreneurs.',
            'icon' => 'fa-handshake',
            'is_visible' => '1',
            ...$changes,
        ];
    }

    private function signIn(): static
    {
        return $this->actingAs(User::factory()->create());
    }

    public function test_the_list_shows_every_activity_in_its_order(): void
    {
        Activity::factory()->create(['title' => 'Deuxième', 'position' => 2]);
        Activity::factory()->hidden()->create(['title' => 'Première', 'position' => 1]);

        $this->signIn()->get(route('admin.activities.index'))
            ->assertOk()
            ->assertSeeInOrder(['Première', 'Masquée', 'Deuxième', 'Affichée']);
    }

    public function test_the_list_works_without_any_activity(): void
    {
        $this->signIn()->get(route('admin.activities.index'))->assertOk()->assertSee('Aucune activité');
    }

    public function test_a_new_activity_appears_last_on_the_home_page(): void
    {
        Activity::factory()->create(['title' => 'Activité déjà présente', 'position' => 4]);

        $this->signIn()->get(route('admin.activities.create'))->assertOk()->assertSee('Partenariat');
        $this->post(route('admin.activities.store'), $this->validActivity())
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.activities.index'));

        $this->get(route('home'))->assertSeeInOrder([
            'Activité déjà présente',
            'fa-handshake',
            'Mentorat',
            'Des dirigeants expérimentés conseillent les jeunes entrepreneurs.',
        ]);
    }

    /**
     * @return array<string, array{array<string, mixed>, string, string}>
     */
    public static function invalidActivities(): array
    {
        return [
            'no name' => [['title' => ''], 'title', 'Donnez un nom à l’activité.'],
            'name too long' => [['title' => str_repeat('a', 41)], 'title', 'Ce champ ne peut pas dépasser 40 caractères.'],
            'no text' => [['text' => ''], 'text', 'Présentez l’activité en une phrase.'],
            'text too long' => [['text' => str_repeat('a', 161)], 'text', 'Ce champ ne peut pas dépasser 160 caractères.'],
            'no icon' => [['icon' => null], 'icon', 'Choisissez une icône de la liste.'],
            'unknown icon' => [['icon' => 'fa-dragon'], 'icon', 'Choisissez une icône de la liste.'],
            'unknown state' => [['is_visible' => 'peut-être'], 'is_visible', 'Choisissez l’état de l’activité.'],
        ];
    }

    /**
     * @param  array<string, mixed>  $changes
     */
    #[DataProvider('invalidActivities')]
    public function test_an_invalid_activity_is_refused(array $changes, string $field, string $message): void
    {
        $this->signIn()->post(route('admin.activities.store'), $this->validActivity($changes))
            ->assertSessionHasErrors([$field => $message]);

        $this->assertDatabaseCount('activities', 0);
    }

    public function test_the_icon_chosen_before_an_error_stays_selected(): void
    {
        $this->signIn()->from(route('admin.activities.create'))
            ->followingRedirects()
            ->post(route('admin.activities.store'), $this->validActivity(['title' => '']))
            ->assertSee('Donnez un nom à l’activité.')
            ->assertSeeHtml('value="fa-handshake" required checked>');
    }

    public function test_an_activity_keeps_its_place_when_it_is_corrected(): void
    {
        $activity = Activity::factory()->create(['title' => 'Mentora', 'icon' => ActivityIcon::Trade, 'position' => 3]);

        $this->signIn()->get(route('admin.activities.edit', $activity))
            ->assertOk()
            ->assertSeeHtml(['value="Mentora"', 'value="fa-store" required checked>']);
        $this->put(route('admin.activities.update', $activity), $this->validActivity())
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.activities.index'));

        $this->assertDatabaseHas('activities', ['id' => $activity->id, 'title' => 'Mentorat', 'icon' => 'fa-handshake', 'position' => 3]);
    }

    public function test_an_activity_can_be_hidden_without_being_deleted(): void
    {
        $activity = Activity::factory()->create();

        $this->signIn()->put(route('admin.activities.update', $activity), $this->validActivity(['is_visible' => '0']))
            ->assertSessionHasNoErrors();

        $this->assertModelExists($activity);
        $this->get(route('home'))->assertDontSee('Mentorat');
        $this->get(route('admin.activities.edit', $activity))->assertSeeHtml('<option value="0" selected>');
    }

    public function test_an_activity_can_change_places(): void
    {
        Activity::factory()->count(3)->sequence(
            ['title' => 'A', 'position' => 1],
            ['title' => 'B', 'position' => 2],
            ['title' => 'C', 'position' => 3],
        )->create();

        $this->signIn()->put(route('admin.activities.move', Activity::query()->firstWhere('title', 'C')), ['position' => 2])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.activities.index'));

        $this->assertSame([1 => 'A', 2 => 'C', 3 => 'B'], Activity::query()->ordered()->pluck('title', 'position')->all());
    }

    public function test_an_activity_can_be_deleted(): void
    {
        $activity = Activity::factory()->create();

        $this->signIn()->delete(route('admin.activities.destroy', $activity))->assertRedirect(route('admin.activities.index'));

        $this->assertModelMissing($activity);
    }

    public function test_a_guest_cannot_change_the_activities(): void
    {
        $activity = Activity::factory()->create(['title' => 'Intacte', 'position' => 1]);

        $this->post(route('admin.activities.store'), $this->validActivity())->assertRedirect(route('login'));
        $this->put(route('admin.activities.update', $activity), $this->validActivity())->assertRedirect(route('login'));
        $this->put(route('admin.activities.move', $activity), ['position' => 2])->assertRedirect(route('login'));
        $this->delete(route('admin.activities.destroy', $activity))->assertRedirect(route('login'));

        $this->assertSame([1 => 'Intacte'], Activity::query()->pluck('title', 'position')->all());
    }
}
