<?php

namespace Tests\Feature;

use App\Enums\ArticleCategory;
use App\Models\Article;
use Database\Seeders\ArticleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_list_can_be_searched(): void
    {
        Article::factory()->create(['title' => 'Mission à Guangzhou']);
        Article::factory()->create(['title' => 'Forum à Rome']);

        $this->get(route('articles.index', ['q' => 'guangzhou']))
            ->assertOk()
            ->assertViewHas('articles', fn ($articles): bool => $articles->pluck('title')->all() === ['Mission à Guangzhou']);
    }

    public function test_the_list_can_be_filtered_by_category(): void
    {
        $training = Article::factory()->create(['category' => ArticleCategory::Training]);
        Article::factory()->create(['category' => ArticleCategory::International]);

        $this->get(route('articles.index', ['categorie' => 'formation']))
            ->assertOk()
            ->assertViewHas('articles', fn ($articles): bool => $articles->modelKeys() === [$training->id]);
    }

    public function test_an_unknown_category_shows_the_whole_list(): void
    {
        Article::factory()->create();

        $this->get(route('articles.index', ['categorie' => 'inconnue']))
            ->assertOk()
            ->assertViewHas('articles', fn ($articles): bool => $articles->total() === 1);
    }

    public function test_pagination_keeps_the_active_filters(): void
    {
        Article::factory()->count(10)->create(['category' => ArticleCategory::Training]);

        $this->get(route('articles.index', ['categorie' => 'formation']))
            ->assertOk()
            ->assertSee('categorie=formation&amp;page=2', false);
    }

    public function test_an_article_keeps_its_wordpress_address(): void
    {
        $article = Article::factory()->create(['slug' => 'visite-du-ministre', 'published_at' => '2026-10-15 09:00:00']);
        $this->travelTo('2026-12-29');

        $this->get('/visite-du-ministre')
            ->assertOk()
            ->assertSee($article->title)
            ->assertSee('15 octobre 2026');
    }

    public function test_an_article_without_body_links_to_the_original(): void
    {
        $article = Article::factory()->create(['body' => null]);

        $this->get(route('articles.show', $article))->assertOk()->assertSee('https://fipme.ci/'.$article->slug.'/');
    }

    public function test_a_scheduled_article_is_not_accessible(): void
    {
        $article = Article::factory()->scheduled()->create();

        $this->get(route('articles.show', $article))->assertNotFound();
    }

    public function test_seeding_again_does_not_overwrite_imported_content(): void
    {
        $this->seed(ArticleSeeder::class);
        $article = Article::query()->newest()->first();
        $article->update(['body' => '<p>Texte importé</p>']);
        $count = Article::count();

        $this->seed(ArticleSeeder::class);

        $this->assertSame($count, Article::count());
        $this->assertSame('<p>Texte importé</p>', $article->fresh()->body);
    }
}
