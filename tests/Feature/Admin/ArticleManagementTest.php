<?php

namespace Tests\Feature\Admin;

use App\Enums\ArticleCategory;
use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ArticleManagementTest extends TestCase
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
    private function validArticle(array $changes = []): array
    {
        return [
            'title' => 'Rencontre avec le ministre à Bouaké',
            'slug' => '',
            'category' => 'partenariats',
            'excerpt' => 'La FIPME a rencontré le ministre.',
            'body' => '<p>Le texte de l’article.</p>',
            'status' => 'publie',
            'published_at' => '',
            ...$changes,
        ];
    }

    private function signIn(): static
    {
        return $this->actingAs(User::factory()->create());
    }

    public function test_the_list_shows_drafts_first(): void
    {
        $published = Article::factory()->create();
        $scheduled = Article::factory()->scheduled()->create();
        $draft = Article::factory()->draft()->create();

        $this->signIn()->get(route('admin.articles.index'))
            ->assertOk()
            ->assertViewHas('articles', fn ($articles): bool => $articles->modelKeys() === [$draft->id, $scheduled->id, $published->id]);
    }

    /**
     * @return array<string, array{array<string, string>, string}>
     */
    public static function filters(): array
    {
        return [
            'draft' => [['statut' => 'brouillon'], 'Un brouillon'],
            'scheduled' => [['statut' => 'programme'], 'Un article programmé'],
            'published' => [['statut' => 'publie'], 'Un article publié'],
            'category' => [['categorie' => 'international'], 'Un brouillon'],
            'search' => [['q' => 'programmé'], 'Un article programmé'],
            'without text' => [['sans-texte' => '1'], 'Un article publié'],
        ];
    }

    /**
     * @param  array<string, string>  $filter
     */
    #[DataProvider('filters')]
    public function test_the_list_can_be_filtered(array $filter, string $expectedTitle): void
    {
        $common = ['category' => ArticleCategory::Training, 'excerpt' => 'Résumé', 'body' => '<p>Texte</p>'];
        Article::factory()->create([...$common, 'title' => 'Un article publié', 'body' => null]);
        Article::factory()->scheduled()->create([...$common, 'title' => 'Un article programmé']);
        Article::factory()->draft()->create([...$common, 'title' => 'Un brouillon', 'category' => ArticleCategory::International]);

        $this->signIn()->get(route('admin.articles.index', $filter))
            ->assertOk()
            ->assertViewHas('articles', fn ($articles): bool => $articles->pluck('title')->all() === [$expectedTitle]);
    }

    public function test_a_published_article_appears_on_the_site_at_an_address_built_from_its_title(): void
    {
        $this->signIn()->post(route('admin.articles.store'), $this->validArticle())
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.articles.edit', Article::query()->sole()));

        auth()->logout();
        $this->get('/rencontre-avec-le-ministre-a-bouake')->assertOk()->assertSee('Le texte de l’article.');
    }

    public function test_a_draft_is_only_visible_to_administrators(): void
    {
        $this->signIn()->post(route('admin.articles.store'), $this->validArticle(['status' => 'brouillon', 'published_at' => '2026-01-01T08:00']));

        $draft = Article::query()->sole();
        $this->assertNull($draft->published_at);
        $this->get(route('articles.show', $draft))->assertOk()->assertSee($draft->title);

        auth()->logout();
        $this->get(route('articles.show', $draft))->assertNotFound();
        $this->get(route('articles.index'))->assertDontSee($draft->title);
        $this->get(route('sitemap'))->assertDontSee($draft->slug);
    }

    public function test_a_future_date_schedules_the_article(): void
    {
        $this->travelTo('2026-12-29 10:00:00');

        $this->signIn()->post(route('admin.articles.store'), $this->validArticle(['published_at' => '2027-01-05T08:30']));

        $this->assertSame('2027-01-05 08:30', Article::query()->sole()->published_at->format('Y-m-d H:i'));
        auth()->logout();
        $this->get('/rencontre-avec-le-ministre-a-bouake')->assertNotFound();
        $this->travelTo('2027-01-05 08:31:00');
        $this->get('/rencontre-avec-le-ministre-a-bouake')->assertOk();
    }

    public function test_dangerous_markup_is_removed_from_the_text(): void
    {
        $this->signIn()->post(route('admin.articles.store'), $this->validArticle([
            'body' => '<h2 onclick="alert(1)">Titre</h2><script>alert(1)</script><p style="color:red">Bon <strong>texte</strong> [sic] <a href="javascript:alert(1)">piège</a> <a href="https://fipme.ci">lien</a></p>',
        ]));

        $this->assertSame(
            '<h2>Titre</h2><p>Bon <strong>texte</strong> [sic] piège <a href="https://fipme.ci">lien</a></p>',
            Article::query()->sole()->body,
        );
    }

    /**
     * @return array<string, array{array<string, mixed>, string, string}>
     */
    public static function invalidArticles(): array
    {
        return [
            'no title' => [['title' => ''], 'title', 'Donnez un titre à l’article.'],
            'no excerpt' => [['excerpt' => ''], 'excerpt', 'Écrivez un résumé.'],
            'excerpt too long' => [['excerpt' => str_repeat('a', 301)], 'excerpt', 'Ce champ ne peut pas dépasser 300 caractères.'],
            'published without text' => [['body' => '<p><br></p>'], 'body', 'Écrivez le texte de l’article pour le publier, ou gardez-le en brouillon.'],
            'unknown category' => [['category' => 'sport'], 'category', 'Choisissez une rubrique.'],
            'unknown status' => [['status' => 'programme'], 'status', 'Choisissez l’état de l’article.'],
            'invalid date' => [['published_at' => 'demain peut-être'], 'published_at', 'Cette date n’est pas valide.'],
            'address with spaces' => [['slug' => 'mon article'], 'slug', 'L’adresse ne peut contenir que des lettres sans accent, des chiffres et des tirets.'],
            'address of a page' => [['slug' => 'missions'], 'slug', 'Cette adresse est déjà celle d’une page du site. Choisissez-en une autre.'],
            'address of the administration' => [['slug' => 'admin'], 'slug', 'Cette adresse est déjà celle d’une page du site. Choisissez-en une autre.'],
            'address of a public folder' => [['slug' => 'images'], 'slug', 'Cette adresse est déjà celle d’une page du site. Choisissez-en une autre.'],
        ];
    }

    /**
     * @param  array<string, mixed>  $changes
     */
    #[DataProvider('invalidArticles')]
    public function test_an_invalid_article_is_refused(array $changes, string $field, string $message): void
    {
        $this->signIn()->post(route('admin.articles.store'), $this->validArticle($changes))
            ->assertSessionHasErrors([$field => $message]);

        $this->assertDatabaseCount('articles', 0);
    }

    public function test_two_articles_cannot_share_an_address(): void
    {
        Article::factory()->create(['slug' => 'assemblee-generale']);

        $this->signIn()->post(route('admin.articles.store'), $this->validArticle(['slug' => 'assemblee-generale']))
            ->assertSessionHasErrors(['slug' => 'Un autre article utilise déjà cette adresse.']);
    }

    public function test_an_article_is_updated_without_changing_its_address(): void
    {
        $article = Article::factory()->create(['slug' => 'ancienne-adresse', 'published_at' => '2026-03-02 09:15:00']);

        $this->signIn()->put(route('admin.articles.update', $article), $this->validArticle([
            'title' => 'Nouveau titre',
            'slug' => 'ancienne-adresse',
            'published_at' => '2026-03-02T09:15',
        ]))->assertSessionHasNoErrors();

        $article->refresh();
        $this->assertSame('Nouveau titre', $article->title);
        $this->assertSame('ancienne-adresse', $article->slug);
        $this->assertSame(ArticleCategory::Partnership, $article->category);
        $this->assertSame('2026-03-02 09:15', $article->published_at->format('Y-m-d H:i'));
    }

    public function test_a_draft_can_wait_for_its_text(): void
    {
        $this->signIn()->post(route('admin.articles.store'), $this->validArticle(['status' => 'brouillon', 'body' => '']))
            ->assertSessionHasNoErrors();
        $draft = Article::query()->sole();

        $this->put(route('admin.articles.update', $draft), $this->validArticle(['body' => '']))->assertSessionHasErrors('body');

        $this->assertNull($draft->fresh()->published_at);
    }

    public function test_an_article_left_on_the_former_site_can_be_corrected_without_its_text(): void
    {
        $article = Article::factory()->create(['body' => null]);

        $this->signIn()->put(route('admin.articles.update', $article), $this->validArticle(['title' => 'Titre corrigé', 'body' => '', 'published_at' => '2026-03-02T09:15']))
            ->assertSessionHasNoErrors();

        $this->assertSame('Titre corrigé', $article->fresh()->title);
    }

    public function test_the_form_escapes_the_text_it_shows(): void
    {
        $article = Article::factory()->create(['title' => 'Un titre "piégé" <script>alert(1)</script>']);

        $this->signIn()->get(route('admin.articles.edit', $article))
            ->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('value="Un titre &quot;piégé&quot; &lt;script&gt;', false);
    }

    public function test_a_new_image_replaces_the_previous_one(): void
    {
        $this->signIn()->post(route('admin.articles.store'), $this->validArticle(['image' => UploadedFile::fake()->image('photo.jpg', 800, 450)]));
        $article = Article::query()->sole();
        $firstImage = $article->image;
        Storage::disk('uploads')->assertExists($firstImage);

        $this->put(route('admin.articles.update', $article), $this->validArticle(['image' => UploadedFile::fake()->image('autre.png', 800, 450)]))
            ->assertSessionHasNoErrors();

        $article->refresh();
        $this->assertNotSame($firstImage, $article->image);
        Storage::disk('uploads')->assertExists($article->image)->assertMissing($firstImage);
        $this->get(route('articles.show', $article))->assertSee('wp-content/uploads/'.$article->image);
    }

    public function test_an_original_wordpress_image_can_be_removed_from_an_article_but_stays_on_disk(): void
    {
        Storage::disk('uploads')->put('2023/01/ministre.jpg', 'image');
        $article = Article::factory()->create(['image' => '2023/01/ministre.jpg']);

        $this->signIn()->put(route('admin.articles.update', $article), $this->validArticle(['remove_image' => '1']))
            ->assertSessionHasNoErrors();

        $this->assertNull($article->fresh()->image);
        Storage::disk('uploads')->assertExists('2023/01/ministre.jpg');
    }

    /**
     * @return array<string, array{string, int, string}>
     */
    public static function refusedFiles(): array
    {
        return [
            'script' => ['shell.php', 1, 'application/x-php'],
            'vector drawing' => ['dessin.svg', 1, 'image/svg+xml'],
            'too heavy' => ['photo.jpg', 2049, 'image/jpeg'],
        ];
    }

    #[DataProvider('refusedFiles')]
    public function test_a_file_that_is_not_a_light_photo_is_refused(string $name, int $kilobytes, string $mimeType): void
    {
        $this->signIn()->post(route('admin.articles.store'), $this->validArticle(['image' => UploadedFile::fake()->create($name, $kilobytes, $mimeType)]))
            ->assertSessionHasErrors('image');

        $this->assertDatabaseCount('articles', 0);
        $this->assertSame([], Storage::disk('uploads')->allFiles());
    }

    public function test_deleting_an_article_removes_it_with_its_image(): void
    {
        Storage::disk('uploads')->put('articles/photo.jpg', 'image');
        $article = Article::factory()->create(['image' => 'articles/photo.jpg']);

        $this->signIn()->delete(route('admin.articles.destroy', $article))->assertRedirect(route('admin.articles.index'));

        $this->assertModelMissing($article);
        Storage::disk('uploads')->assertMissing('articles/photo.jpg');
    }

    public function test_a_guest_cannot_change_or_delete_an_article(): void
    {
        $article = Article::factory()->create(['title' => 'Intact']);

        $this->put(route('admin.articles.update', $article), $this->validArticle())->assertRedirect(route('login'));
        $this->delete(route('admin.articles.destroy', $article))->assertRedirect(route('login'));

        $this->assertSame('Intact', $article->fresh()->title);
    }
}
