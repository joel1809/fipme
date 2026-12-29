<?php

namespace Tests\Feature\Admin;

use App\Models\Document;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class EventManagementTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @param  array<string, mixed>  $changes
     * @return array<string, mixed>
     */
    private function validEvent(array $changes = []): array
    {
        return [
            'title' => 'JERPME de Bouaké',
            'starts_on' => '2027-04-14',
            'ends_on' => '2027-04-15',
            'year' => '',
            'place' => 'Bouaké',
            'text' => 'Au plus près des entreprises de la région.',
            'url' => 'https://jnppme.ci/',
            'document_id' => '',
            ...$changes,
        ];
    }

    private function signIn(): static
    {
        return $this->actingAs(User::factory()->create());
    }

    public function test_the_list_can_be_searched(): void
    {
        Event::factory()->create(['title' => 'JERPME', 'place' => 'Korhogo', 'text' => null]);
        Event::factory()->create(['title' => 'JNPPME', 'place' => 'Abidjan', 'text' => null]);

        $this->signIn()->get(route('admin.events.index', ['q' => 'korhogo']))
            ->assertOk()
            ->assertViewHas('events', fn ($events): bool => $events->pluck('title')->all() === ['JERPME']);
    }

    public function test_a_new_event_appears_on_the_site(): void
    {
        $this->signIn()->post(route('admin.events.store'), $this->validEvent())
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.events.index'));

        $this->assertSame(2027, Event::query()->sole()->year);
        $this->get(route('events'))->assertSee('JERPME de Bouaké')->assertSee('14 – 15 avril 2027');
    }

    public function test_an_event_can_be_announced_with_its_year_only(): void
    {
        $this->signIn()->post(route('admin.events.store'), $this->validEvent(['starts_on' => '', 'ends_on' => '', 'year' => '2027']))
            ->assertSessionHasNoErrors();

        $this->assertSame('2027', Event::query()->sole()->period);
    }

    public function test_exact_days_win_over_the_typed_year(): void
    {
        $event = Event::factory()->withoutExactDays(2026)->create();

        $this->signIn()->put(route('admin.events.update', $event), $this->validEvent(['year' => '2026']))->assertSessionHasNoErrors();

        $this->assertSame(2027, $event->fresh()->year);
    }

    /**
     * @return array<string, array{array<string, mixed>, string, string}>
     */
    public static function invalidEvents(): array
    {
        return [
            'no name' => [['title' => ''], 'title', 'Donnez un nom à l’événement.'],
            'no date at all' => [['starts_on' => '', 'ends_on' => ''], 'year', 'Sans jour précis, indiquez au moins l’année.'],
            'last day alone' => [['starts_on' => ''], 'starts_on', 'Indiquez aussi le premier jour.'],
            'days in the wrong order' => [['ends_on' => '2027-04-13'], 'ends_on', 'Le dernier jour doit suivre le premier.'],
            'dangerous address' => [['url' => 'javascript:alert(1)'], 'url', 'Cette adresse n’est pas valide. Elle commence par https://'],
            'unknown document' => [['document_id' => '99'], 'document_id', 'Choisissez un document de la liste.'],
        ];
    }

    /**
     * @param  array<string, mixed>  $changes
     */
    #[DataProvider('invalidEvents')]
    public function test_an_invalid_event_is_refused(array $changes, string $field, string $message): void
    {
        $this->signIn()->post(route('admin.events.store'), $this->validEvent($changes))
            ->assertSessionHasErrors([$field => $message]);

        $this->assertDatabaseCount('events', 0);
    }

    public function test_the_form_offers_only_documents_with_a_file(): void
    {
        $magazine = Document::factory()->create(['title' => 'Magazine officiel']);
        Document::factory()->onRequest()->create(['title' => 'Document sur demande']);
        $event = Event::factory()->for($magazine)->create();

        $this->signIn()->get(route('admin.events.edit', $event))
            ->assertOk()
            ->assertSee('<option value="'.$magazine->id.'" selected>Magazine officiel</option>', false)
            ->assertDontSee('Document sur demande');
    }

    public function test_an_event_can_be_deleted(): void
    {
        $event = Event::factory()->create();

        $this->signIn()->delete(route('admin.events.destroy', $event))->assertRedirect(route('admin.events.index'));

        $this->assertModelMissing($event);
    }

    public function test_a_guest_cannot_change_or_delete_an_event(): void
    {
        $event = Event::factory()->create(['title' => 'Intact']);

        $this->put(route('admin.events.update', $event), $this->validEvent())->assertRedirect(route('login'));
        $this->delete(route('admin.events.destroy', $event))->assertRedirect(route('login'));

        $this->assertSame('Intact', $event->fresh()->title);
    }
}
