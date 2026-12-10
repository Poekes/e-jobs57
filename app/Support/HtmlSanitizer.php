<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

class HtmlSanitizer
{
    private const ALLOWED_TAGS = [
        'p',
        'br',
        'strong',
        'b',
        'em',
        'i',
        'u',
        'h2',
        'h3',
        'h4',
        'ul',
        'ol',
        'li',
        'blockquote',
        'a',
        'div',
        'span',
    ];

    private const ALLOWED_BUTTON_CLASSES = [
        'ejobs-apply-btn',
        'ejobs-apply-btn-red',
    ];

    public static function clean(?string $html): string
    {
        $html = trim((string) $html);
        if ($html === '') {
            return '';
        }

        if (! str_contains($html, '<')) {
            return '<p>'.e($html).'</p>';
        }

        $dom = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $dom->loadHTML(
            '<?xml encoding="utf-8" ?><div id="__sanitizer_root">'.$html.'</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $dom->getElementById('__sanitizer_root');
        if (! $root) {
            return '';
        }

        self::sanitizeNode($root);

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $dom->saveHTML($child);
        }

        return trim($output);
    }

    private static function sanitizeNode(DOMNode $node): void
    {
        $children = [];
        foreach ($node->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $child) {
            if (! $child instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($child->tagName);

            if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'form'], true)) {
                $node->removeChild($child);

                continue;
            }

            self::sanitizeNode($child);

            if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                while ($child->firstChild) {
                    $node->insertBefore($child->firstChild, $child);
                }
                $node->removeChild($child);

                continue;
            }

            self::sanitizeAttributes($child, $tag);
        }
    }

    private static function sanitizeAttributes(DOMElement $element, string $tag): void
    {
        $attributes = [];
        foreach ($element->attributes as $attr) {
            $attributes[] = $attr->name;
        }

        foreach ($attributes as $attrName) {
            $lower = strtolower($attrName);

            if ($tag === 'a' && $lower === 'href') {
                $href = trim($element->getAttribute($attrName));
                if (! self::isSafeUrl($href)) {
                    $element->removeAttribute($attrName);
                }

                continue;
            }

            if ($tag === 'a' && $lower === 'target') {
                $target = $element->getAttribute($attrName);
                if ($target === '_blank') {
                    $element->setAttribute('rel', 'noopener noreferrer');
                } else {
                    $element->removeAttribute($attrName);
                }

                continue;
            }

            if ($tag === 'a' && $lower === 'rel') {
                continue;
            }

            if ($tag === 'a' && $lower === 'class') {
                $classes = array_filter(
                    preg_split('/\s+/', trim($element->getAttribute($attrName))) ?: [],
                    fn (string $cls): bool => in_array($cls, self::ALLOWED_BUTTON_CLASSES, true)
                );
                if ($classes !== []) {
                    $element->setAttribute('class', implode(' ', $classes));
                } else {
                    $element->removeAttribute($attrName);
                }

                continue;
            }

            $element->removeAttribute($attrName);
        }
    }

    private static function isSafeUrl(string $url): bool
    {
        if ($url === '') {
            return false;
        }

        if (str_starts_with($url, '/') || str_starts_with($url, '#')) {
            return true;
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));

        return in_array($scheme, ['http', 'https', 'mailto'], true);
    }
}
