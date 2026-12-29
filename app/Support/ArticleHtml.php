<?php

namespace App\Support;

use Dom\Element;
use Dom\HTMLDocument;

class ArticleHtml
{
    private const array ALLOWED_TAGS = ['p', 'h2', 'h3', 'ul', 'ol', 'li', 'strong', 'em', 'b', 'i', 'blockquote', 'br', 'a'];

    private const array REMOVED_TAGS = ['script', 'style', 'iframe', 'object', 'embed', 'form', 'noscript', 'svg', 'template'];

    /**
     * Reduce WordPress markup, shortcodes included, to a small, safe set of tags.
     */
    public static function clean(string $html): string
    {
        return self::sanitize(preg_replace('/\[\/?[a-z][a-z0-9_-]*(?:\s[^\]]*)?\]/i', '', preg_replace('/<!--.*?-->/s', '', $html)));
    }

    /**
     * Reduce any markup to a small, safe set of tags.
     */
    public static function sanitize(string $html): string
    {
        $html = preg_replace('/<!--.*?-->/s', '', $html);
        $document = HTMLDocument::createFromString('<!DOCTYPE html><meta charset="utf-8"><body>'.self::paragraphs($html), LIBXML_NOERROR);

        foreach (iterator_to_array($document->body->querySelectorAll(implode(',', self::REMOVED_TAGS))) as $element) {
            $element->remove();
        }

        foreach (iterator_to_array($document->body->querySelectorAll('*')) as $element) {
            self::cleanElement($element);
        }

        return trim(preg_replace('/<p>(?:\s|&nbsp;|<br>)*<\/p>/', '', $document->body->innerHTML));
    }

    private static function cleanElement(Element $element): void
    {
        $tag = strtolower($element->tagName);
        $href = $tag === 'a' ? (string) $element->getAttribute('href') : '';

        foreach ($element->getAttributeNames() as $attribute) {
            $element->removeAttribute($attribute);
        }

        $isUnsafeLink = $tag === 'a' && ! preg_match('/^(https?:\/\/|mailto:|\/(?!\/))/i', $href);

        if (! in_array($tag, self::ALLOWED_TAGS, true) || $isUnsafeLink) {
            $element->replaceWith(...iterator_to_array($element->childNodes));

            return;
        }

        if ($tag === 'a') {
            $element->setAttribute('href', $href);
        }
    }

    /**
     * WordPress stores classic content without paragraph tags, separated by blank lines.
     */
    private static function paragraphs(string $html): string
    {
        if (preg_match('/<p[\s>]/i', $html)) {
            return $html;
        }

        return collect(preg_split('/\R\s*\R/', trim($html)))
            ->map(fn (string $block): string => preg_match('/^<(h[1-6]|ul|ol|blockquote|div)/i', trim($block)) ? $block : '<p>'.$block.'</p>')
            ->implode("\n");
    }
}
