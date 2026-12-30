<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_shows_the_latest_published_articles_first(): void
    {
        Article::factory()->create(['title' => 'Article ancien', 'published_at' => now()->subMonth()]);
        Article::factory()->create(['title' => 'Article récent', 'published_at' => now()->subDay()]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSeeInOrder(['Dernières nouvelles', 'Article récent', 'Article ancien']);
    }

    public function test_it_hides_scheduled_articles(): void
    {
        Article::factory()->scheduled()->create(['title' => 'Annonce à venir']);

        $this->get(route('home'))->assertOk()->assertDontSee('Annonce à venir');
    }

    public function test_it_counts_down_to_the_next_event_before_the_missions(): void
    {
        $this->travelTo('2027-03-10 21:58:57');
        Event::factory()->between('2026-12-10')->create(['title' => 'Événement passé']);
        Event::factory()->between('2027-03-23', '2027-03-24')->create(['title' => 'Événement à venir']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSeeInOrder(['Notre prochain rendez-vous', 'Événement à venir', 'Nos missions'])
            ->assertSee('data-countdown="2027-03-23T00:00:00+00:00"', false)
            ->assertSeeTextInOrder(['L’événement commence dans', '12', 'Jours', '02', 'Heures', '01', 'Minutes', '03', 'Secondes']);
    }

    public function test_it_shows_only_one_event(): void
    {
        $this->travelTo('2027-03-10');
        Event::factory()->between('2026-12-10')->create(['title' => 'Événement passé']);
        Event::factory()->between('2027-03-23')->create(['title' => 'Prochain événement']);
        Event::factory()->between('2027-11-05')->create(['title' => 'Événement lointain']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Prochain événement')
            ->assertDontSee('Événement passé')
            ->assertDontSee('Événement lointain');
    }

    /**
     * @return array<string, array{string|null, string|null, string, string}>
     */
    public static function eventsWithoutCountdown(): array
    {
        return [
            'first day' => ['2027-03-10', '2027-03-11', 'Notre prochain rendez-vous', 'C’est en ce moment'],
            'last day' => ['2027-03-09', '2027-03-10', 'Notre prochain rendez-vous', 'C’est en ce moment'],
            'days not announced' => [null, null, 'Notre prochain rendez-vous', 'Dates à confirmer'],
            'over' => ['2027-03-08', '2027-03-09', 'Notre dernier rendez-vous', 'Cet événement est terminé'],
        ];
    }

    #[DataProvider('eventsWithoutCountdown')]
    public function test_a_message_replaces_the_countdown_when_no_start_is_ahead(?string $startsOn, ?string $endsOn, string $heading, string $message): void
    {
        $this->travelTo('2027-03-10 15:00:00');
        Event::factory()->create(['year' => 2027, 'starts_on' => $startsOn, 'ends_on' => $endsOn]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSeeInOrder([$heading, $message])
            ->assertDontSee('data-countdown=', false);
    }

    public function test_it_hides_the_events_section_without_any_event(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Nos missions')
            ->assertDontSee('Notre prochain rendez-vous')
            ->assertDontSee('Notre dernier rendez-vous');
    }
}
