<?php

namespace Tests\Feature\Admin;

use App\Enums\ArticleCategory;
use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_shows_the_real_figures(): void
    {
        Article::factory()->count(2)->create(['body' => '<p>Texte</p>']);
        Article::factory()->create(['body' => null]);
        Article::factory()->scheduled()->create(['body' => '<p>Texte</p>']);
        Article::factory()->draft()->create(['body' => '<p>Texte</p>']);
        ContactMessage::factory()->create();
        ContactMessage::factory()->read()->create();
        ContactMessage::factory()->handled()->create();

        $this->actingAs(User::factory()->create())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHasAll([
                'publishedCount' => 3,
                'scheduledCount' => 1,
                'draftCount' => 1,
                'withoutBodyCount' => 1,
                'unreadCount' => 1,
                'toHandleCount' => 2,
            ]);
    }

    public function test_publications_are_counted_over_the_last_twelve_months(): void
    {
        $this->travelTo('2026-12-31 10:00:00');
        Article::factory()->count(2)->create(['published_at' => '2026-12-05 09:00:00']);
        Article::factory()->create(['published_at' => '2026-02-28 09:00:00']);
        Article::factory()->create(['published_at' => '2025-12-31 23:00:00']);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.dashboard'))
            ->assertViewHas('months', fn ($months): bool => $months->pluck('total')->all() === [0, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 2]
                && $months->first()['label'] === 'janvier 2026');
    }

    public function test_the_most_used_category_comes_first(): void
    {
        Article::factory()->count(2)->create(['category' => ArticleCategory::Training]);
        Article::factory()->create(['category' => ArticleCategory::Partnership]);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.dashboard'))
            ->assertViewHas('categories', fn ($categories): bool => $categories->first() === ['category' => ArticleCategory::Training, 'total' => 2]
                && $categories->count() === count(ArticleCategory::cases()));
    }
}
