<?php

namespace Tests\Feature;

use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class StaticPagesTest extends TestCase
{
    use RefreshDatabase;

    #[DataProvider('pages')]
    public function test_the_page_is_displayed(string $path, string $expected): void
    {
        $this->get($path)->assertOk()->assertSee($expected);
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function pages(): array
    {
        return [
            'about' => ['/presentation', 'Jean-Baptiste Amethier'],
            'president message' => ['/mot-du-president', 'Cinq défis à relever ensemble'],
            'president biography' => ['/kanigui-m-h-ouattara', '28 juin 2022'],
            'missions' => ['/missions', 'Représenter'],
            'governance' => ['/organigramme-gouvernance', 'Guillaume K. Tondoh'],
            'presidents' => ['/historique-des-presidents', '1995 – 2000'],
            'representations' => ['/nos-representations', 'Yamoussoukro'],
            'commissions' => ['/nos-commissions', 'Toussaint Adjo'],
            'sectors' => ['/secteurs-dactivites', 'Industrie hôtelière'],
            'members' => ['/organisations-membre-fipme', 'SYNADIGAZ-CI'],
            'videos' => ['/web-tv', 'Film bilan'],
            'gallery' => ['/galerie-photos-et-videos', 'Lancement du programme PEPITE'],
            'inser-pharm' => ['/projet-inser-pharm-2026', '150 jeunes'],
            'association membership' => ['/associations', 'fiches-dadhésion-association-4.docx'],
            'company membership' => ['/entreprises', 'Fiche-Adhésion-des-Entreprise.docx'],
            'contact' => ['/nos-contacts', '+225 27 22 40 42 32'],
        ];
    }

    public function test_inner_pages_keep_the_home_page_header(): void
    {
        $article = Article::factory()->create(['published_at' => now()->subDay()]);

        foreach (['/', '/presentation', '/nos-contacts', route('articles.show', $article), '/page/inconnue'] as $address) {
            $this->get($address)
                ->assertSee('rts-header-area header-one', false)
                ->assertSeeInOrder(['Infos flash', $article->title, 'Nous appeler', 'Nous écrire', 'Navigation principale']);
        }
    }

    public function test_the_footer_links_to_the_administration_login(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder(['footer-condition', 'href="'.route('login').'"', 'Administration</a>'], false);
    }

    #[DataProvider('legacyAddresses')]
    public function test_legacy_addresses_redirect_permanently(string $from, string $to): void
    {
        $this->get($from)->assertMovedPermanently()->assertRedirect($to);
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function legacyAddresses(): array
    {
        return [
            'commissions' => ['/les-6-commissions-techniques-2', '/nos-commissions'],
            'web tv' => ['/web-tv-2', '/web-tv'],
            'articles' => ['/articles', '/actualites'],
        ];
    }

    public function test_an_unknown_address_shows_the_404_page(): void
    {
        $this->get('/adresse-inconnue')->assertNotFound()->assertSee('Page introuvable');
    }

    public function test_the_sitemap_lists_pages_and_published_articles(): void
    {
        $article = Article::factory()->create();
        $scheduled = Article::factory()->scheduled()->create();

        $this->get(route('sitemap'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml')
            ->assertSee(route('missions'))
            ->assertSee(route('articles.show', $article))
            ->assertDontSee(route('articles.show', $scheduled));
    }
}
