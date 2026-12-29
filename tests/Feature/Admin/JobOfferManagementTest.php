<?php

namespace Tests\Feature\Admin;

use App\Models\JobOffer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class JobOfferManagementTest extends TestCase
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
    private function validOffer(array $changes = []): array
    {
        return [
            'title' => 'Comptable confirmé',
            'organization' => 'FIPME',
            'published_on' => today()->format('Y-m-d'),
            'closes_on' => today()->addMonth()->format('Y-m-d'),
            ...$changes,
        ];
    }

    private function file(): UploadedFile
    {
        return UploadedFile::fake()->create('annonce.docx', 40, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document');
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
            'open' => [['statut' => 'en-cours'], 'Comptable'],
            'closed' => [['statut' => 'passee'], 'Juriste'],
            'scheduled' => [['statut' => 'programmee'], 'Formateur'],
            'organization' => [['q' => 'cagrh'], 'Juriste'],
        ];
    }

    /**
     * @param  array<string, string>  $filter
     */
    #[DataProvider('filters')]
    public function test_the_list_can_be_filtered(array $filter, string $expectedTitle): void
    {
        JobOffer::factory()->create(['title' => 'Comptable', 'organization' => 'FIPME']);
        JobOffer::factory()->closed()->create(['title' => 'Juriste', 'organization' => 'CAGRH']);
        JobOffer::factory()->scheduled()->create(['title' => 'Formateur', 'organization' => 'FIPME']);

        $this->signIn()->get(route('admin.job-offers.index', $filter))
            ->assertOk()
            ->assertViewHas('offers', fn ($offers): bool => $offers->pluck('title')->all() === [$expectedTitle]);
    }

    public function test_a_new_offer_appears_on_the_site_with_its_file(): void
    {
        $this->signIn()->post(route('admin.job-offers.store'), $this->validOffer(['file' => $this->file()]))
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.job-offers.index'));

        $path = JobOffer::query()->sole()->path;
        Storage::disk('uploads')->assertExists($path);
        $this->assertMatchesRegularExpression('#^offres/annonce-[a-z0-9]{8}\.docx$#', $path);
        $this->get(route('jobs'))->assertSeeInOrder(['Offres en cours', 'Comptable confirmé'])->assertSee(asset('wp-content/uploads/'.$path));
    }

    /**
     * @return array<string, array{array<string, mixed>, string, string}>
     */
    public static function invalidOffers(): array
    {
        return [
            'no title' => [['title' => ''], 'title', 'Indiquez le poste ou l’objet de l’offre.'],
            'no organization' => [['organization' => ''], 'organization', 'Indiquez qui recrute.'],
            'no publication date' => [['published_on' => ''], 'published_on', 'Indiquez la date de publication.'],
            'deadline before publication' => [['closes_on' => '2020-01-01'], 'closes_on', 'La date limite doit suivre la publication.'],
            'no file' => [['file' => null], 'file', 'Ajoutez le fichier de l’offre.'],
        ];
    }

    /**
     * @param  array<string, mixed>  $changes
     */
    #[DataProvider('invalidOffers')]
    public function test_an_invalid_offer_is_refused(array $changes, string $field, string $message): void
    {
        $this->signIn()->post(route('admin.job-offers.store'), $this->validOffer(['file' => $this->file(), ...$changes]))
            ->assertSessionHasErrors([$field => $message]);

        $this->assertDatabaseCount('job_offers', 0);
        $this->assertSame([], Storage::disk('uploads')->allFiles());
    }

    public function test_the_file_is_kept_when_the_offer_is_corrected_without_a_new_one(): void
    {
        $offer = JobOffer::factory()->create(['path' => '2023/01/annonce.docx']);

        $this->signIn()->put(route('admin.job-offers.update', $offer), $this->validOffer(['title' => 'Titre corrigé']))
            ->assertSessionHasNoErrors();

        $this->assertSame(['Titre corrigé', '2023/01/annonce.docx'], [$offer->fresh()->title, $offer->fresh()->path]);
    }

    public function test_replacing_then_deleting_an_offer_cleans_its_files(): void
    {
        Storage::disk('uploads')->put('offres/ancienne.pdf', 'contenu');
        $offer = JobOffer::factory()->create(['path' => 'offres/ancienne.pdf']);

        $this->signIn()->put(route('admin.job-offers.update', $offer), $this->validOffer(['file' => $this->file()]));
        $this->assertSame([$offer->fresh()->path], Storage::disk('uploads')->allFiles());

        $this->delete(route('admin.job-offers.destroy', $offer))->assertRedirect(route('admin.job-offers.index'));

        $this->assertModelMissing($offer);
        $this->assertSame([], Storage::disk('uploads')->allFiles());
    }

    public function test_a_guest_cannot_change_or_delete_an_offer(): void
    {
        $offer = JobOffer::factory()->create(['title' => 'Intacte']);

        $this->put(route('admin.job-offers.update', $offer), $this->validOffer())->assertRedirect(route('login'));
        $this->delete(route('admin.job-offers.destroy', $offer))->assertRedirect(route('login'));

        $this->assertSame('Intacte', $offer->fresh()->title);
    }
}
