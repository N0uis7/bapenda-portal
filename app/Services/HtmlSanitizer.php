<?php

namespace App\Services;

use DOMDocument;
use DOMElement;
use DOMNode;

class HtmlSanitizer
{
    private const ALLOWED_TAGS = [
        'p', 'br', 'strong', 'b', 'em', 'i', 'u',
        'h2', 'h3', 'ul', 'ol', 'li', 'blockquote', 'a',
    ];

    private const DROP_WITH_CONTENT = [
        'script', 'style', 'iframe', 'object', 'embed',
        'svg', 'math', 'form', 'input', 'button', 'textarea', 'select', 'noscript',
    ];

    private const ALIGNABLE_TAGS = ['p', 'h2', 'h3', 'li', 'blockquote'];

    private const ALLOWED_ALIGNS = ['left', 'center', 'right', 'justify'];

    public static function sanitize(?string $html): string
    {
        $raw = trim((string) $html);
        if ($raw === '') {
            return '';
        }

        // Convert legacy plain text (without HTML tags) into clean <p> blocks.
        if (! preg_match('/<[a-z][\s\S]*>/i', $raw)) {
            $paragraphs = preg_split('/\r?\n\r?\n/', $raw) ?: [];
            $wrapped = array_map(function (string $p): string {
                $escaped = e(trim($p));
                return $escaped !== '' ? '<p>' . nl2br($escaped, false) . '</p>' : '';
            }, $paragraphs);

            return implode("\n", array_filter($wrapped));
        }

        $previous = libxml_use_internal_errors(true);
        $dom = new DOMDocument('1.0', 'UTF-8');
        $wrappedHtml = '<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body>' . $raw . '</body></html>';
        $dom->loadHTML($wrappedHtml, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $body = $dom->getElementsByTagName('body')->item(0);
        if (! $body) {
            return e(strip_tags($raw));
        }

        self::cleanNode($body, $dom);

        $output = '';
        foreach ($body->childNodes as $child) {
            $output .= $dom->saveHTML($child);
        }

        return trim($output);
    }

    private static function cleanNode(DOMNode $parent, DOMDocument $dom): void
    {
        $children = [];
        foreach ($parent->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $node) {
            if (! $node instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($node->tagName);

            if (in_array($tag, self::DROP_WITH_CONTENT, true)) {
                $parent->removeChild($node);
                continue;
            }

            if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                self::cleanNode($node, $dom);
                while ($node->firstChild) {
                    $parent->insertBefore($node->firstChild, $node);
                }
                $parent->removeChild($node);
                continue;
            }

            self::cleanAttributes($node, $tag);
            self::cleanNode($node, $dom);
        }
    }

    private static function cleanAttributes(DOMElement $node, string $tag): void
    {
        $toRemove = [];
        foreach ($node->attributes as $attr) {
            $toRemove[] = $attr->nodeName;
        }

        $keepHref = null;
        $keepTarget = null;
        $keepAlign = null;

        if ($tag === 'a') {
            $href = trim($node->getAttribute('href'));
            if ($href !== '' && self::isSafeHref($href)) {
                $keepHref = $href;
            }
            if (strtolower(trim($node->getAttribute('target'))) === '_blank') {
                $keepTarget = '_blank';
            }
        }

        if (in_array($tag, self::ALIGNABLE_TAGS, true)) {
            $style = $node->getAttribute('style');
            if ($style !== '' && preg_match('/text-align\s*:\s*(left|center|right|justify)\b/i', $style, $m)) {
                $align = strtolower($m[1]);
                if (in_array($align, self::ALLOWED_ALIGNS, true)) {
                    $keepAlign = $align;
                }
            }
        }

        foreach ($toRemove as $name) {
            $node->removeAttribute($name);
        }

        if ($keepHref !== null) {
            $node->setAttribute('href', $keepHref);
        }
        if ($keepTarget === '_blank') {
            $node->setAttribute('target', '_blank');
            $node->setAttribute('rel', 'noopener noreferrer');
        }
        if ($keepAlign !== null) {
            $node->setAttribute('style', "text-align: {$keepAlign};");
        }
    }

    private static function isSafeHref(string $href): bool
    {
        return (bool) preg_match('#^(https?://|mailto:|tel:|/(?!\/))#i', $href);
    }
}
