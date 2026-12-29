<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\Event;
use Database\Seeders\DocumentSeeder;
use Database\Seeders\EventSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class EventTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_next_event_is_highlighted_before_the_others(): void
    {
        $this->travelTo('2027-03-10');
        Event::factory()->between('2026-12-10')->create(['title' => 'Événement passé']);
        Event::factory()->between('2027-11-05')->create(['title' => 'Événement lointain']);
        Event::factory()->withoutExactDays(2027)->create(['title' => 'Événement sans jour']);
        Event::factory()->between('2027-03-09', '2027-03-10')->create(['title' => 'Événement en cours']);

        $this->get(route('events'))
            ->assertOk()
            ->assertSeeInOrder(['Événement en cours', 'Nos autres rendez-vous', 'Événement lointain', 'Événement sans jour', 'Événement passé']);
    }

    public function test_the_most_recent_event_is_highlighted_when_none_is_announced(): void
    {
        $this->travelTo('2027-03-10');
        Event::factory()->between('2024-11-07')->create(['title' => 'Édition ancienne']);
        Event::factory()->withoutExactDays(2026)->create(['title' => 'Édition récente']);

        $this->get(route('events'))->assertOk()->assertSeeInOrder(['Édition récente', 'Nos autres rendez-vous', 'Édition ancienne']);
    }

    /**
     * @return array<string, array{string|null, string|null, string}>
     */
    public static function periods(): array
    {
        return [
            'one day' => ['2026-07-01', null, '1er juillet 2026'],
            'same month' => ['2026-07-28', '2026-07-29', '28 – 29 juillet 2026'],
            'two months' => ['2026-06-30', '2026-07-02', '30 juin – 2 juillet 2026'],
            'two years' => ['2026-12-30', '2027-01-02', '30 décembre 2026 – 2 janvier 2027'],
            'year only' => [null, null, '2026'],
        ];
    }

    #[DataProvider('periods')]
    public function test_the_dates_are_written_in_french(?string $startsOn, ?string $endsOn, string $expected): void
    {
        $event = Event::factory()->make(['year' => 2026, 'starts_on' => $startsOn, 'ends_on' => $endsOn]);

        $this->assertSame($expected, $event->period);
    }

    public function test_the_linked_document_can_be_downloaded(): void
    {
        $document = Document::factory()->create(['title' => 'Programme officiel', 'path' => '2026/12/programme.pdf']);
        Event::factory()->for($document)->create();

        $this->get(route('events'))
            ->assertOk()
            ->assertSee('Programme officiel')
            ->assertSee('https://fipme.ci/wp-content/uploads/2026/12/programme.pdf');
    }

    public function test_the_page_works_without_any_event(): void
    {
        $this->get(route('events'))
            ->assertOk()
            ->assertSee('Aucun événement n’est annoncé pour le moment.')
            ->assertDontSee('Nos autres rendez-vous');
    }

    public function test_seeding_again_does_not_bring_back_a_deleted_event(): void
    {
        $this->seed([DocumentSeeder::class, EventSeeder::class]);
        $this->assertSame('Magazine JNPPME 2026 – 12e édition', Event::query()->newest()->first()->document->title);
        Event::query()->firstWhere('year', 2023)->delete();

        $this->seed(EventSeeder::class);

        $this->assertSame([2026, 2025, 2024], Event::query()->newest()->pluck('year')->all());
    }
}
