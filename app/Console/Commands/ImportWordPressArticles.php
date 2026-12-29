<?php

namespace App\Console\Commands;

use App\Enums\ArticleCategory;
use App\Models\Article;
use App\Support\ArticleHtml;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Str;
use SimpleXMLElement;

#[Signature('fipme:import-wordpress {file : Fichier XML exporté depuis WordPress (Outils > Exporter)}')]
#[Description('Importe les articles publiés d’un export WordPress, avec leur texte, leur date et leur image')]
class ImportWordPressArticles extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $file = $this->argument('file');
        $xml = is_file($file) ? @simplexml_load_file($file, options: LIBXML_NOCDATA | LIBXML_NONET | LIBXML_PARSEHUGE) : false;

        if (! $xml || ! isset($xml->channel->item)) {
            $this->error('Ce fichier n’est pas un export WordPress lisible.');

            return self::FAILURE;
        }

        $attachments = [];
        $posts = [];

        foreach ($xml->channel->item as $item) {
            $wordpress = $item->children('wp', true);

            if ((string) $wordpress->post_type === 'attachment') {
                $attachments[(string) $wordpress->post_id] = Str::after((string) $wordpress->attachment_url, '/wp-content/uploads/');
            } elseif ((string) $wordpress->post_type === 'post' && (string) $wordpress->status === 'publish') {
                $posts[] = $item;
            }
        }

        foreach ($posts as $post) {
            $this->import($post, $attachments);
        }

        $this->info(count($posts).' article(s) importé(s).');

        return self::SUCCESS;
    }

    /**
     * @param  array<string, string>  $attachments
     */
    private function import(SimpleXMLElement $item, array $attachments): void
    {
        $wordpress = $item->children('wp', true);
        $body = ArticleHtml::clean((string) $item->children('content', true)->encoded);
        $plainText = Str::squish(html_entity_decode(strip_tags(str_replace('<', ' <', $body))));
        $excerpt = Str::squish(strip_tags((string) $item->children('excerpt', true)->encoded));
        $title = Str::squish(html_entity_decode((string) $item->title));
        $slug = rawurldecode((string) $wordpress->post_name);

        $article = Article::firstOrNew(['slug' => $slug]);

        $article->fill([
            'title' => Str::limit($title ?: Str::limit($plainText, 80), 250),
            'excerpt' => $excerpt ?: Str::limit($plainText, 220),
            'body' => $body ?: null,
            'image' => $attachments[$this->thumbnailId($wordpress)] ?? null,
            'published_at' => (string) $wordpress->post_date,
        ]);
        $article->category ??= $this->category($item);
        $article->save();
    }

    private function thumbnailId(SimpleXMLElement $wordpress): string
    {
        foreach ($wordpress->postmeta as $meta) {
            if ((string) $meta->meta_key === '_thumbnail_id') {
                return (string) $meta->meta_value;
            }
        }

        return '';
    }

    private function category(SimpleXMLElement $item): ArticleCategory
    {
        $names = [];

        foreach ($item->category as $category) {
            $names[] = (string) $category['nicename'];
        }

        return match (true) {
            Str::contains(implode(' ', $names), 'formation') => ArticleCategory::Training,
            Str::contains(implode(' ', $names), ['genre-femme', 'entrepreneuriat']) => ArticleCategory::Entrepreneurship,
            Str::contains(implode(' ', $names), ['juridique', 'emploi', 'energie']) => ArticleCategory::PublicPolicy,
            Str::contains(implode(' ', $names), 'financement') => ArticleCategory::Partnership,
            default => ArticleCategory::Federation,
        };
    }
}
