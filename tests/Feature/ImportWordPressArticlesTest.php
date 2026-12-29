<?php

namespace Tests\Feature;

use App\Enums\ArticleCategory;
use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ImportWordPressArticlesTest extends TestCase
{
    use RefreshDatabase;

    private string $file;

    protected function setUp(): void
    {
        parent::setUp();

        $this->file = tempnam(sys_get_temp_dir(), 'wxr');
    }

    protected function tearDown(): void
    {
        unlink($this->file);

        parent::tearDown();
    }

    public function test_it_imports_published_posts_with_their_image(): void
    {
        $this->writeExport(
            $this->item('attachment', 'photo', extra: '<wp:post_id>7</wp:post_id><wp:attachment_url>https://fipme.ci/wp-content/uploads/2026/12/photo.jpeg</wp:attachment_url>')
            .$this->item('post', 'atelier-fne', 'Atelier FNE', "Premier paragraphe.\n\nSecond paragraphe.", '<category domain="category" nicename="formation-et-renforcement-des-capacites">Formation</category><wp:postmeta><wp:meta_key>_thumbnail_id</wp:meta_key><wp:meta_value>7</wp:meta_value></wp:postmeta>')
            .$this->item('post', 'brouillon', 'Brouillon', 'Texte', status: 'draft')
        );

        $this->artisan('fipme:import-wordpress', ['file' => $this->file])->assertSuccessful();

        $article = Article::sole();
        $this->assertSame('Atelier FNE', $article->title);
        $this->assertSame('atelier-fne', $article->slug);
        $this->assertSame(ArticleCategory::Training, $article->category);
        $this->assertSame('2026/12/photo.jpeg', $article->image);
        $this->assertSame('Premier paragraphe. Second paragraphe.', $article->excerpt);
        $this->assertSame("<p>Premier paragraphe.</p>\n<p>Second paragraphe.</p>", $article->body);
        $this->assertSame('2026-12-01 10:00:00', $article->published_at->toDateTimeString());
    }

    public function test_it_completes_an_existing_article_and_keeps_its_category(): void
    {
        $article = Article::factory()->create(['slug' => 'atelier-fne', 'category' => ArticleCategory::International, 'body' => null]);
        $this->writeExport($this->item('post', 'atelier-fne', 'Atelier FNE', '<p>Texte complet</p>'));

        $this->artisan('fipme:import-wordpress', ['file' => $this->file])->assertSuccessful();

        $this->assertDatabaseCount('articles', 1);
        $this->assertSame('<p>Texte complet</p>', $article->fresh()->body);
        $this->assertSame(ArticleCategory::International, $article->fresh()->category);
    }

    public function test_it_removes_unsafe_markup(): void
    {
        $this->writeExport($this->item('post', 'test', 'Test', '[vc_row]<p onclick="x()" style="color:red">Bonjour <a href="javascript:x()">ici</a> et <a href="https://fipme.ci" target="_blank">là</a></p><script>x()</script><div><strong>é</strong></div>[/vc_row]'));

        $this->artisan('fipme:import-wordpress', ['file' => $this->file])->assertSuccessful();

        $this->assertSame('<p>Bonjour ici et <a href="https://fipme.ci">là</a></p><strong>é</strong>', Article::sole()->body);
    }

    public function test_it_rejects_an_unreadable_file(): void
    {
        file_put_contents($this->file, 'pas du XML');

        $this->artisan('fipme:import-wordpress', ['file' => $this->file])->assertFailed();
    }

    private function writeExport(string $items): void
    {
        file_put_contents($this->file, '<?xml version="1.0" encoding="UTF-8"?><rss version="2.0" xmlns:excerpt="http://wordpress.org/export/1.2/excerpt/" xmlns:content="http://purl.org/rss/1.0/modules/content/" xmlns:wp="http://wordpress.org/export/1.2/"><channel>'.$items.'</channel></rss>');
    }

    private function item(string $type, string $slug, string $title = '', string $content = '', string $extra = '', string $status = 'publish'): string
    {
        return "<item><title><![CDATA[{$title}]]></title><content:encoded><![CDATA[{$content}]]></content:encoded><excerpt:encoded><![CDATA[]]></excerpt:encoded><wp:post_name><![CDATA[{$slug}]]></wp:post_name><wp:post_date>2026-12-01 10:00:00</wp:post_date><wp:post_type>{$type}</wp:post_type><wp:status>{$status}</wp:status>{$extra}</item>";
    }
}
