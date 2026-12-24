<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;
use RuntimeException;

final class NoteContentSanitizer
{
    private const ALLOWED_TAGS = [
        'blockquote',
        'br',
        'div',
        'em',
        'h1',
        'h2',
        'h3',
        'h4',
        'i',
        'li',
        'ol',
        'p',
        's',
        'strike',
        'strong',
        'u',
        'ul',
    ];

    private const DISCARDED_TAGS = [
        'iframe',
        'object',
        'script',
        'style',
        'svg',
    ];

    public static function sanitize(string $content): string
    {
        if (trim($content) === '') {
            return '';
        }

        $document = new DOMDocument('1.0', 'UTF-8');
        $previousErrorMode = libxml_use_internal_errors(true);
        $loaded = $document->loadHTML(
            '<?xml encoding="UTF-8"><div data-note-content="true">'.$content.'</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD,
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previousErrorMode);

        if (! $loaded) {
            throw new RuntimeException('Catatan tidak dapat diproses.');
        }

        $container = $document->getElementsByTagName('div')->item(0);

        if (! $container instanceof DOMElement) {
            throw new RuntimeException('Konten catatan tidak ditemukan.');
        }

        self::sanitizeChildren($container);

        $sanitized = '';
        foreach ($container->childNodes as $child) {
            $sanitized .= $document->saveHTML($child);
        }

        return $sanitized;
    }

    private static function sanitizeChildren(DOMNode $parent): void
    {
        $children = [];
        foreach ($parent->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $child) {
            if (! $child instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($child->tagName);
            if (in_array($tag, self::DISCARDED_TAGS, true)) {
                $child->parentNode?->removeChild($child);

                continue;
            }

            self::sanitizeChildren($child);

            if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                $parentNode = $child->parentNode;
                if ($parentNode === null) {
                    continue;
                }

                while ($child->firstChild !== null) {
                    $parentNode->insertBefore($child->firstChild, $child);
                }
                $parentNode->removeChild($child);

                continue;
            }

            self::sanitizeAttributes($child);
        }
    }

    private static function sanitizeAttributes(DOMElement $element): void
    {
        $alignment = null;
        foreach (iterator_to_array($element->attributes) as $attribute) {
            $value = strtolower(trim($attribute->value));

            if ($attribute->name === 'align' && in_array($value, ['left', 'center', 'right', 'justify'], true)) {
                $alignment = $value;
            } elseif ($attribute->name === 'style') {
                foreach (explode(';', $attribute->value) as $style) {
                    if (preg_match('/^\s*text-align\s*:\s*(left|center|right|justify)\s*$/i', $style, $matches)) {
                        $alignment = strtolower($matches[1]);
                    }
                }
            }

            $element->removeAttributeNode($attribute);
        }

        if ($alignment !== null) {
            $element->setAttribute('style', 'text-align: '.$alignment);
        }
    }
}
