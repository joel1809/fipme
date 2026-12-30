<?php

namespace Tests\Feature\Admin;

use App\Models\Slide;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SlideManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('uploads');
    }

    /**
     * @param  array<string, mixed>  $changes
     * @return array<string, mixed>
     */
    private function validSlide(array $changes = []): array
    {
        return [
            'subtitle' => 'Assemblée générale',
            'title' => 'Tous les membres',
            'highlight' => 'réunis',
            'text' => 'Rendez-vous le 15 janvier à Abidjan.',
            'button_label' => 'Voir le programme',
            'url' => '/nos-evenements',
            'image' => UploadedFile::fake()->image('Assemblée 2027.jpg', 1600, 900),
            'is_visible' => '1',
            ...$changes,
        ];
    }

    private function signIn(): static
    {
        return $this->actingAs(User::factory()->create());
    }

    public function test_the_list_shows_every_slide_in_its_order(): void
    {
        Slide::factory()->create(['title' => 'Deuxième', 'position' => 2]);
        Slide::factory()->hidden()->create(['title' => 'Premier', 'position' => 1]);

        $this->signIn()->get(route('admin.slides.index'))
            ->assertOk()
            ->assertSeeInOrder(['Premier', 'Masqué', 'Deuxième', 'Affiché']);
    }

    public function test_a_new_slide_appears_last_on_the_home_page(): void
    {
        Slide::factory()->create(['title' => 'Slide déjà présent', 'position' => 4]);

        $this->signIn()->post(route('admin.slides.store'), $this->validSlide())
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.slides.index'));

        $slide = Slide::query()->firstWhere('title', 'Tous les membres');
        $this->assertStringStartsWith('slides/assemblee-2027-', $slide->image);
        Storage::disk('uploads')->assertExists($slide->image);
        $this->get(route('home'))->assertSeeInOrder([
            'Slide déjà présent',
            'wp-content/uploads/'.$slide->image,
            'Assemblée générale',
            'Tous les membres',
            'réunis',
            'Rendez-vous le 15 janvier à Abidjan.',
            'href="'.route('events').'"',
            'Voir le programme',
        ], false);
    }

    public function test_only_the_title_and_the_image_are_needed(): void
    {
        $this->signIn()->post(route('admin.slides.store'), $this->validSlide([
            'subtitle' => '', 'highlight' => '', 'text' => '', 'button_label' => '', 'url' => '',
        ]))->assertSessionHasNoErrors();

        $this->assertDatabaseHas('slides', [
            'title' => 'Tous les membres', 'subtitle' => null, 'highlight' => null, 'text' => null, 'button_label' => null, 'url' => null,
        ]);
    }

    public function test_the_form_suggests_the_pages_of_the_site(): void
    {
        $this->signIn()->get(route('admin.slides.create'))
            ->assertOk()
            ->assertSee('<option value="/missions">', false)
            ->assertSee('<option value="/nos-evenements">', false);
    }

    /**
     * @return array<string, array{array<string, mixed>, string, string}>
     */
    public static function invalidSlides(): array
    {
        $link = 'Choisissez une page de la liste ou collez une adresse qui commence par https://';
        $image = 'Choisissez une image JPG, PNG ou WebP de 2 Mo au plus.';

        return [
            'no title' => [['title' => ''], 'title', 'Donnez un titre au slide.'],
            'title too long' => [['title' => str_repeat('a', 61)], 'title', 'Ce champ ne peut pas dépasser 60 caractères.'],
            'end of the title too long' => [['highlight' => str_repeat('a', 21)], 'highlight', 'Ce champ ne peut pas dépasser 20 caractères.'],
            'text too long' => [['text' => str_repeat('a', 201)], 'text', 'Ce champ ne peut pas dépasser 200 caractères.'],
            'button without a link' => [['url' => ''], 'url', 'Indiquez la page à ouvrir, ou retirez le texte du bouton.'],
            'link without a button' => [['button_label' => ''], 'button_label', 'Indiquez le texte du bouton, ou retirez le lien.'],
            'incomplete address' => [['url' => 'fipme.ci'], 'url', $link],
            'script as an address' => [['url' => 'javascript:alert(1)'], 'url', $link],
            'address without a protocol' => [['url' => '//example.org'], 'url', $link],
            'no image' => [['image' => null], 'image', 'Choisissez l’image du slide.'],
            'script as an image' => [['image' => UploadedFile::fake()->create('shell.php', 1, 'application/x-php')], 'image', $image],
            'vector drawing' => [['image' => UploadedFile::fake()->create('dessin.svg', 1, 'image/svg+xml')], 'image', $image],
            'image too heavy' => [['image' => UploadedFile::fake()->create('photo.jpg', 2049, 'image/jpeg')], 'image', 'L’image ne peut pas dépasser 2 Mo.'],
            'unknown state' => [['is_visible' => 'peut-être'], 'is_visible', 'Choisissez l’état du slide.'],
        ];
    }

    /**
     * @param  array<string, mixed>  $changes
     */
    #[DataProvider('invalidSlides')]
    public function test_an_invalid_slide_is_refused(array $changes, string $field, string $message): void
    {
        $this->signIn()->post(route('admin.slides.store'), $this->validSlide($changes))
            ->assertSessionHasErrors([$field => $message]);

        $this->assertDatabaseCount('slides', 0);
        $this->assertSame([], Storage::disk('uploads')->allFiles());
    }

    public function test_a_slide_keeps_its_image_and_its_place_when_its_text_is_corrected(): void
    {
        Storage::disk('uploads')->put('slides/photo.jpg', 'image');
        $slide = Slide::factory()->create(['title' => 'Tous les membre', 'image' => 'slides/photo.jpg', 'position' => 3]);

        $this->signIn()->get(route('admin.slides.edit', $slide))->assertOk()->assertSee('value="Tous les membre"', false);
        $this->put(route('admin.slides.update', $slide), $this->validSlide(['image' => null]))
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.slides.index'));

        $this->assertDatabaseHas('slides', ['title' => 'Tous les membres', 'image' => 'slides/photo.jpg', 'position' => 3]);
        Storage::disk('uploads')->assertExists('slides/photo.jpg');
    }

    public function test_a_new_image_replaces_the_previous_one(): void
    {
        Storage::disk('uploads')->put('slides/photo.jpg', 'image');
        $slide = Slide::factory()->create(['image' => 'slides/photo.jpg']);

        $this->signIn()->put(route('admin.slides.update', $slide), $this->validSlide())->assertSessionHasNoErrors();

        $this->assertNotSame('slides/photo.jpg', $slide->refresh()->image);
        Storage::disk('uploads')->assertExists($slide->image)->assertMissing('slides/photo.jpg');
    }

    public function test_a_slide_can_be_hidden_without_being_deleted(): void
    {
        $slide = Slide::factory()->create();

        $this->signIn()->put(route('admin.slides.update', $slide), $this->validSlide(['image' => null, 'is_visible' => '0']))
            ->assertSessionHasNoErrors();

        $this->assertModelExists($slide);
        $this->get(route('home'))->assertDontSee('Tous les membres');
        $this->get(route('admin.slides.edit', $slide))->assertSee('<option value="0" selected>', false);
    }

    /**
     * @return array<string, array{string, int, list<string>}>
     */
    public static function moves(): array
    {
        return [
            'up' => ['C', 2, ['A', 'C', 'B']],
            'down' => ['A', 2, ['B', 'A', 'C']],
            'to the start' => ['C', 1, ['C', 'A', 'B']],
            'after the end' => ['A', 9, ['B', 'C', 'A']],
        ];
    }

    /**
     * @param  list<string>  $expectedOrder
     */
    #[DataProvider('moves')]
    public function test_a_slide_can_change_places(string $title, int $position, array $expectedOrder): void
    {
        Slide::factory()->count(3)->sequence(
            ['title' => 'A', 'position' => 1],
            ['title' => 'B', 'position' => 5],
            ['title' => 'C', 'position' => 5],
        )->create();

        $this->signIn()->put(route('admin.slides.move', Slide::query()->firstWhere('title', $title)), ['position' => $position])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.slides.index'));

        $this->assertSame(array_combine([1, 2, 3], $expectedOrder), Slide::query()->ordered()->pluck('title', 'position')->all());
    }

    public function test_deleting_a_slide_removes_it_with_its_image(): void
    {
        Storage::disk('uploads')->put('slides/photo.jpg', 'image');
        $slide = Slide::factory()->create(['image' => 'slides/photo.jpg']);

        $this->signIn()->delete(route('admin.slides.destroy', $slide))->assertRedirect(route('admin.slides.index'));

        $this->assertModelMissing($slide);
        Storage::disk('uploads')->assertMissing('slides/photo.jpg');
    }

    public function test_a_guest_cannot_change_the_slides(): void
    {
        $slide = Slide::factory()->create(['title' => 'Intact', 'position' => 1]);

        $this->post(route('admin.slides.store'), $this->validSlide())->assertRedirect(route('login'));
        $this->put(route('admin.slides.update', $slide), $this->validSlide())->assertRedirect(route('login'));
        $this->put(route('admin.slides.move', $slide), ['position' => 2])->assertRedirect(route('login'));
        $this->delete(route('admin.slides.destroy', $slide))->assertRedirect(route('login'));

        $this->assertSame([1 => 'Intact'], Slide::query()->pluck('title', 'position')->all());
    }
}
