<?php

namespace Tests\Feature;

use App\Enums\JobOfferStatus;
use App\Models\JobOffer;
use Database\Seeders\JobOfferSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class JobOfferTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{string, string|null, JobOfferStatus}>
     */
    public static function offers(): array
    {
        return [
            'published tomorrow' => ['2026-12-30', null, JobOfferStatus::Scheduled],
            'published today' => ['2026-12-29', null, JobOfferStatus::Open],
            'last day to apply' => ['2026-12-01', '2026-12-29', JobOfferStatus::Open],
            'deadline yesterday' => ['2026-12-01', '2026-12-28', JobOfferStatus::Closed],
            'old offer with a later deadline' => ['2026-01-10', '2027-01-10', JobOfferStatus::Open],
            'six months without deadline' => ['2026-06-29', null, JobOfferStatus::Open],
            'more than six months without deadline' => ['2026-06-28', null, JobOfferStatus::Closed],
        ];
    }

    #[DataProvider('offers')]
    public function test_the_dates_decide_the_status(string $publishedOn, ?string $closesOn, JobOfferStatus $expected): void
    {
        $this->travelTo('2026-12-29 15:00:00');
        $offer = JobOffer::factory()->create(['published_on' => $publishedOn, 'closes_on' => $closesOn]);

        $this->assertSame($expected, $offer->fresh()->status());

        foreach (JobOfferStatus::cases() as $status) {
            $this->assertSame($status === $expected, JobOffer::query()->withStatus($status)->exists(), $status->label());
        }
    }

    public function test_open_offers_come_first_and_scheduled_ones_stay_hidden(): void
    {
        JobOffer::factory()->closed()->create(['title' => 'Offre passée']);
        JobOffer::factory()->create(['title' => 'Offre ouverte', 'organization' => 'FIPME', 'closes_on' => today()->addMonth()]);
        JobOffer::factory()->scheduled()->create(['title' => 'Offre programmée']);

        $this->get(route('jobs'))
            ->assertOk()
            ->assertSeeInOrder(['Offres en cours', 'Offre ouverte', 'FIPME – jusqu’au', 'Offres passées', 'Offre passée'])
            ->assertDontSee('Offre programmée');
    }

    public function test_the_page_says_when_no_offer_is_open(): void
    {
        $this->get(route('jobs'))
            ->assertOk()
            ->assertSee('Aucune offre n’est ouverte pour le moment.')
            ->assertDontSee('Offres passées');
    }

    public function test_the_original_offers_are_kept(): void
    {
        $this->seed(JobOfferSeeder::class);
        $this->seed(JobOfferSeeder::class);

        $this->assertDatabaseCount('job_offers', 9);
        $this->get(route('jobs'))->assertOk()->assertSee('Raynal &amp; Fadika RH – 19 janvier 2023', false);
    }
}
