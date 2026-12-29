<?php

namespace Tests\Feature\Admin;

use App\Enums\DocumentCategory;
use App\Models\Document;
use App\Models\Event;
use App\Models\User;
use App\Support\Uploads;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class DocumentManagementTest extends TestCase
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
    private function validDocument(array $changes = []): array
    {
        return ['title' => 'Rapport d’audit – exercice 2025', 'category' => 'rapports-audit', 'year' => '2025', ...$changes];
    }

    private function pdf(string $name = 'Rapport été 2025.pdf', int $kilobytes = 100): UploadedFile
    {
        return UploadedFile::fake()->create($name, $kilobytes, 'application/pdf');
    }

    private function signIn(): static
    {
        return $this->actingAs(User::factory()->create());
    }

    /**
     * @return array<string, array{array<string, string>, string}>
     */
    public static function filters(): array
    {
        return [
            'category' => [['categorie' => 'fiscalite'], 'Annexe fiscale'],
            'without file' => [['sans-fichier' => '1'], 'Statuts'],
            'search' => [['q' => 'statut'], 'Statuts'],
        ];
    }

    /**
     * @param  array<string, string>  $filter
     */
    #[DataProvider('filters')]
    public function test_the_list_can_be_filtered(array $filter, string $expectedTitle): void
    {
        Document::factory()->create(['title' => 'Annexe fiscale', 'category' => DocumentCategory::Taxation]);
        Document::factory()->onRequest()->create(['title' => 'Statuts', 'category' => DocumentCategory::FoundingTexts]);

        $this->signIn()->get(route('admin.documents.index', $filter))
            ->assertOk()
            ->assertViewHas('documents', fn ($documents): bool => $documents->pluck('title')->all() === [$expectedTitle]);
    }

    public function test_a_new_document_can_be_downloaded_under_a_readable_name(): void
    {
        $this->signIn()->post(route('admin.documents.store'), $this->validDocument(['file' => $this->pdf()]))
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.documents.index'));

        $path = Document::query()->sole()->path;
        $this->assertMatchesRegularExpression('#^documents/rapport-ete-2025-[a-z0-9]{8}\.pdf$#', $path);
        Storage::disk('uploads')->assertExists($path);
        $this->get(route('library'))->assertSee(asset('wp-content/uploads/'.$path));
    }

    public function test_a_document_can_be_listed_before_its_file_is_ready(): void
    {
        $this->signIn()->post(route('admin.documents.store'), $this->validDocument())->assertSessionHasNoErrors();

        $this->assertNull(Document::query()->sole()->path);
    }

    /**
     * @return array<string, array{array<string, mixed>, string, string}>
     */
    public static function invalidDocuments(): array
    {
        return [
            'no title' => [['title' => ''], 'title', 'Donnez un titre au document.'],
            'unknown category' => [['category' => 'divers'], 'category', 'Choisissez une catégorie.'],
            'impossible year' => [['year' => '1890'], 'year', 'Indiquez une année entre 1995 et 2027.'],
        ];
    }

    /**
     * @param  array<string, mixed>  $changes
     */
    #[DataProvider('invalidDocuments')]
    public function test_an_invalid_document_is_refused(array $changes, string $field, string $message): void
    {
        $this->travelTo('2026-12-29');

        $this->signIn()->post(route('admin.documents.store'), $this->validDocument($changes))
            ->assertSessionHasErrors([$field => $message]);

        $this->assertDatabaseCount('documents', 0);
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function refusedFiles(): array
    {
        return [
            'script' => ['shell.php', 'application/x-php'],
            'web page' => ['page.html', 'text/html'],
            'script renamed as a document' => ['shell.pdf', 'application/x-php'],
        ];
    }

    #[DataProvider('refusedFiles')]
    public function test_a_file_that_is_not_a_document_is_refused(string $name, string $mimeType): void
    {
        $this->signIn()->post(route('admin.documents.store'), $this->validDocument(['file' => UploadedFile::fake()->create($name, 1, $mimeType)]))
            ->assertSessionHasErrors(['file' => 'Choisissez un fichier PDF, Word, Excel, JPG ou PNG.']);

        $this->assertSame([], Storage::disk('uploads')->allFiles());
    }

    public function test_a_file_over_the_limit_is_refused(): void
    {
        $limit = Uploads::maxMegabytes();

        $this->signIn()->post(route('admin.documents.store'), $this->validDocument(['file' => $this->pdf('lourd.pdf', $limit * 1024 + 1)]))
            ->assertSessionHasErrors(['file' => 'Ce fichier n’a pas pu être reçu. Il ne doit pas dépasser '.$limit.' Mo.']);
    }

    public function test_a_new_file_replaces_the_previous_one(): void
    {
        Storage::disk('uploads')->put('documents/ancien.pdf', 'contenu');
        $document = Document::factory()->create(['path' => 'documents/ancien.pdf']);

        $this->signIn()->put(route('admin.documents.update', $document), $this->validDocument(['file' => $this->pdf('nouveau.pdf')]))
            ->assertSessionHasNoErrors();

        Storage::disk('uploads')->assertMissing('documents/ancien.pdf')->assertExists($document->fresh()->path);
    }

    public function test_the_file_is_kept_when_only_the_title_changes(): void
    {
        $document = Document::factory()->create(['path' => '2023/01/annexe.pdf']);

        $this->signIn()->put(route('admin.documents.update', $document), $this->validDocument())->assertSessionHasNoErrors();

        $this->assertSame('2023/01/annexe.pdf', $document->fresh()->path);
    }

    public function test_removing_a_former_site_file_leaves_it_on_disk(): void
    {
        Storage::disk('uploads')->put('2023/01/annexe.pdf', 'contenu');
        $document = Document::factory()->create(['path' => '2023/01/annexe.pdf']);

        $this->signIn()->put(route('admin.documents.update', $document), $this->validDocument(['remove_file' => '1']))
            ->assertSessionHasNoErrors();

        $this->assertNull($document->fresh()->path);
        Storage::disk('uploads')->assertExists('2023/01/annexe.pdf');
    }

    public function test_deleting_a_document_keeps_the_event_that_used_it(): void
    {
        Storage::disk('uploads')->put('documents/programme.pdf', 'contenu');
        $document = Document::factory()->create(['path' => 'documents/programme.pdf']);
        $event = Event::factory()->for($document)->create();

        $this->signIn()->delete(route('admin.documents.destroy', $document))->assertRedirect(route('admin.documents.index'));

        $this->assertModelMissing($document);
        $this->assertNull($event->fresh()->document_id);
        Storage::disk('uploads')->assertMissing('documents/programme.pdf');
    }

    public function test_a_guest_cannot_add_or_delete_a_document(): void
    {
        $document = Document::factory()->create();

        $this->post(route('admin.documents.store'), $this->validDocument(['file' => $this->pdf()]))->assertRedirect(route('login'));
        $this->delete(route('admin.documents.destroy', $document))->assertRedirect(route('login'));

        $this->assertDatabaseCount('documents', 1);
        $this->assertSame([], Storage::disk('uploads')->allFiles());
    }
}
