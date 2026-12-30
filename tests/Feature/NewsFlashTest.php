<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\NewsFlash;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewsFlashTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_the_messages_of_the_day_are_shown_from_the_newest_to_the_oldest(): void
    {
        NewsFlash::factory()->create(['text' => 'Depuis hier', 'starts_on' => today()->subDay()]);
        NewsFlash::factory()->create(['text' => 'Seulement aujourd’hui', 'starts_on' => today(), 'ends_on' => today()]);
        NewsFlash::factory()->scheduled()->create(['text' => 'À partir de demain']);
        NewsFlash::factory()->ended()->create(['text' => 'Jusqu’à hier']);

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('header-top-area--flash')
            ->assertSeeInOrder(['Infos flash', 'Seulement aujourd’hui', 'Depuis hier'])
            ->assertDontSee('À partir de demain')
            ->assertDontSee('Jusqu’à hier');
    }

    public function test_the_latest_article_is_shown_only_when_no_message_is_online(): void
    {
        $article = Article::factory()->create(['title' => 'Dernier article publié', 'published_at' => now()->subDay()]);
        NewsFlash::factory()->ended()->create();

        $this->get(route('about'))->assertSeeInOrder(['Infos flash', 'href="'.route('articles.show', $article).'"', 'Dernier article publié'], false);

        NewsFlash::factory()->create(['text' => 'Message en ligne']);

        $this->get(route('about'))->assertSee('Message en ligne')->assertDontSee('Dernier article publié');
    }

    public function test_the_slogan_is_shown_when_there_is_nothing_to_announce(): void
    {
        $this->get(route('about'))
            ->assertOk()
            ->assertDontSee('Infos flash')
            ->assertDontSee('header-top-area--flash')
            ->assertSee('<p class="top-desc">'.e(config('fipme.site.slogan')).'</p>', false);
    }

    public function test_only_a_link_to_another_site_opens_a_new_tab(): void
    {
        NewsFlash::factory()->create(['text' => 'Nos contacts', 'url' => route('contact.create')]);
        NewsFlash::factory()->create(['text' => 'Salon partenaire', 'url' => 'https://example.org/salon']);

        $page = $this->get(route('about'))->assertOk()->getContent();

        $this->assertMatchesRegularExpression('#<a href="'.preg_quote(route('contact.create')).'"\s*>Nos contacts</a>#', $page);
        $this->assertMatchesRegularExpression('#<a href="https://example\.org/salon"\s+target="_blank" rel="noopener"\s*>Salon partenaire</a>#', $page);
    }

    public function test_a_message_never_adds_markup_to_the_page(): void
    {
        NewsFlash::factory()->create(['text' => '<script>alert(1)</script>']);

        $this->get(route('about'))->assertSee('<script>alert(1)</script>')->assertDontSee('<script>alert(1)</script>', false);
    }
}
