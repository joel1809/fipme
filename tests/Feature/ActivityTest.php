<?php

namespace Tests\Feature;

use App\Models\Activity;
use Database\Seeders\ActivitySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ActivityTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{string, string}>
     */
    public static function pagesWithActivities(): array
    {
        return [
            'home' => ['home', 'Des rendez-vous toute l’année'],
            'missions' => ['missions', 'Comment nous agissons'],
            'events' => ['events', 'Nos activités'],
        ];
    }

    #[DataProvider('pagesWithActivities')]
    public function test_the_page_shows_the_visible_activities_in_their_order(string $route, string $heading): void
    {
        Activity::factory()->create(['title' => 'Activité du milieu', 'position' => 2]);
        Activity::factory()->create(['title' => 'Activité de la fin', 'position' => 3]);
        Activity::factory()->create(['title' => 'Activité du début', 'position' => 1]);
        Activity::factory()->hidden()->create(['title' => 'Activité masquée']);

        $this->get(route($route))
            ->assertOk()
            ->assertSeeInOrder([$heading, 'Activité du début', 'Activité du milieu', 'Activité de la fin'])
            ->assertDontSee('Activité masquée');
    }

    #[DataProvider('pagesWithActivities')]
    public function test_the_section_disappears_without_any_visible_activity(string $route, string $heading): void
    {
        Activity::factory()->hidden()->create();

        $this->get(route($route))->assertOk()->assertDontSee($heading);
    }

    public function test_an_activity_never_adds_markup_to_the_page(): void
    {
        Activity::factory()->create(['title' => '<script>alert(1)</script>', 'text' => '<script>alert(2)</script>']);

        $this->get(route('home'))
            ->assertSee(['<script>alert(1)</script>', '<script>alert(2)</script>'])
            ->assertDontSeeHtml(['<script>alert(1)</script>', '<script>alert(2)</script>']);
    }

    public function test_seeding_again_does_not_bring_back_a_deleted_activity(): void
    {
        $this->seed(ActivitySeeder::class);
        Activity::query()->firstWhere('title', 'Caravane')->delete();

        $this->seed(ActivitySeeder::class);

        $this->assertSame(['JNPPME', 'JERPME', 'Ateliers', 'Financement'], Activity::query()->ordered()->pluck('title')->all());
    }
}
