<?php

namespace Tests\Feature;

use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
}
