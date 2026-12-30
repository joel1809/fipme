<?php

namespace Tests\Feature;

use App\Models\Slide;
use Database\Seeders\SlideSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SlideTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('uploads');
    }

    public function test_the_home_page_shows_the_visible_slides_in_their_order(): void
    {
        Slide::factory()->create(['title' => 'Slide du milieu', 'position' => 2]);
        Slide::factory()->create(['title' => 'Slide de la fin', 'position' => 3]);
        Slide::factory()->create(['title' => 'Slide du début', 'position' => 1]);
        Slide::factory()->hidden()->create(['title' => 'Slide masqué']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSeeInOrder(['À la une', 'Slide du début', 'Slide du milieu', 'Slide de la fin'])
            ->assertSee('banner-slider-active')
            ->assertDontSee('Slide masqué');
    }

    public function test_the_key_figures_come_right_after_the_slides(): void
    {
        Slide::factory()->create(['title' => 'Slide seul']);

        $page = $this->get(route('home'))->assertOk()->getContent();

        $this->assertMatchesRegularExpression('#Slide seul(?:(?!<section).)*</section>\s*<section[^>]*aria-label="La FIPME en chiffres"#s', $page);
        $this->assertSame(1, substr_count($page, 'aria-label="La FIPME en chiffres"'));
    }

    public function test_a_single_slide_does_not_move(): void
    {
        Slide::factory()->create(['title' => 'Slide seul']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Slide seul')
            ->assertSee('swiper-slide-active')
            ->assertDontSee('banner-slider-active')
            ->assertDontSee('rts-banner-pagination');
    }

    public function test_the_home_page_works_without_any_visible_slide(): void
    {
        Slide::factory()->hidden()->create();

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('À la une')
            ->assertSeeInOrder(['La FIPME en chiffres', 'Découvrir la FIPME']);
    }

    public function test_a_slide_can_show_its_title_only(): void
    {
        Slide::factory()->create([
            'title' => 'Titre seul',
            'subtitle' => null,
            'highlight' => null,
            'text' => null,
            'button_label' => null,
            'url' => null,
        ]);

        $page = $this->get(route('home'))->assertOk()->getContent();

        $this->assertMatchesRegularExpression('#<div class="rts-banner-content-wrappper">\s*<h2 class="title">Titre seul\s*</h2>\s*</div>#', $page);
    }

    public function test_only_a_link_to_another_site_opens_a_new_tab(): void
    {
        Slide::factory()->create(['button_label' => 'Voir nos missions', 'url' => '/missions']);
        Slide::factory()->create(['button_label' => 'Voir le salon', 'url' => 'https://example.org/salon']);

        $page = $this->get(route('home'))->assertOk()->getContent();

        $this->assertMatchesRegularExpression('#<a href="'.preg_quote(route('missions')).'" class="rts-btn btn-primary"\s*>Voir nos missions#', $page);
        $this->assertMatchesRegularExpression('#<a href="https://example\.org/salon" class="rts-btn btn-primary"\s+target="_blank" rel="noopener"\s*>Voir le salon#', $page);
    }

    public function test_a_slide_never_adds_markup_to_the_page(): void
    {
        Slide::factory()->create(['title' => '<script>alert(1)</script>']);

        $this->get(route('home'))->assertSee('<script>alert(1)</script>')->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_the_first_slides_are_added_with_their_images(): void
    {
        $this->seed(SlideSeeder::class);

        Storage::disk('uploads')->assertExists(['slides/4.webp', 'slides/6.webp', 'slides/20.webp']);
        $this->get(route('home'))->assertSeeInOrder([
            'wp-content/uploads/slides/4.webp', 'Produire et transformer', 'href="'.route('events').'"',
            'wp-content/uploads/slides/6.webp', 'De la PME au', 'href="'.route('missions').'"',
            'wp-content/uploads/slides/20.webp', 'Financer ceux qui', 'href="'.route('membership.companies').'"',
        ], false);
    }

    public function test_seeding_again_does_not_bring_back_a_deleted_slide(): void
    {
        $this->seed(SlideSeeder::class);
        Slide::query()->firstWhere('title', 'De la PME au')->delete();

        $this->seed(SlideSeeder::class);

        $this->assertSame(['Produire et transformer', 'Financer ceux qui'], Slide::query()->ordered()->pluck('title')->all());
    }
}
