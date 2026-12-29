<?php

namespace Tests\Feature;

use App\Enums\DocumentCategory;
use App\Models\Document;
use Database\Seeders\DocumentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentTest extends TestCase
{
    use RefreshDatabase;

    public function test_documents_are_grouped_by_category_with_the_newest_first(): void
    {
        Document::factory()->create(['title' => 'Annexe fiscale', 'category' => DocumentCategory::Taxation]);
        Document::factory()->create(['title' => 'Rapport 2023', 'category' => DocumentCategory::Audits, 'year' => 2023]);
        Document::factory()->create(['title' => 'Rapport 2024', 'category' => DocumentCategory::Audits, 'year' => 2024]);

        $this->get(route('library'))
            ->assertOk()
            ->assertSeeInOrder(['Rapports d’audit', 'Rapport 2024', 'Rapport 2023', 'Fiscalité', 'Annexe fiscale'])
            ->assertDontSee('Assemblées générales');
    }

    public function test_a_document_without_a_file_is_available_on_request(): void
    {
        Document::factory()->onRequest()->create();

        $this->get(route('library'))
            ->assertOk()
            ->assertSee('Sur demande')
            ->assertSee(route('contact.create', ['objet' => 'renseignement']));
    }

    public function test_a_file_is_served_from_the_former_site_until_it_is_copied_here(): void
    {
        Storage::fake('uploads');
        Document::factory()->create(['path' => '2023/01/annexe.pdf']);

        $this->get(route('library'))->assertSee('https://fipme.ci/wp-content/uploads/2023/01/annexe.pdf');

        Storage::disk('uploads')->put('2023/01/annexe.pdf', 'contenu');

        $this->get(route('library'))->assertSee(asset('wp-content/uploads/2023/01/annexe.pdf'));
    }

    public function test_the_latest_downloadable_publication_is_highlighted_on_the_home_page(): void
    {
        $publication = ['category' => DocumentCategory::Publications];
        Document::factory()->create([...$publication, 'title' => 'Magazine 2025', 'year' => 2025]);
        Document::factory()->create([...$publication, 'title' => 'Magazine 2026', 'year' => 2026]);
        Document::factory()->onRequest()->create([...$publication, 'title' => 'Magazine 2027', 'year' => 2027]);
        Document::factory()->create(['title' => 'Statuts', 'category' => DocumentCategory::FoundingTexts, 'year' => 2027]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Magazine 2026')
            ->assertDontSee('Magazine 2025')
            ->assertDontSee('Magazine 2027');
    }

    public function test_the_pages_work_without_any_document(): void
    {
        $this->get(route('library'))->assertOk()->assertSee('Aucun document n’est en ligne pour le moment.');
        $this->get(route('home'))->assertOk()->assertDontSee('Publication de la FIPME');
    }

    public function test_the_original_documents_are_kept(): void
    {
        $this->seed(DocumentSeeder::class);
        $this->seed(DocumentSeeder::class);

        $this->assertDatabaseCount('documents', 11);
        $this->get(route('library'))->assertOk()->assertSee('Règlement intérieur')->assertSee('ANNEXE-FISCALE-2023-1-2.pdf');
    }
}
