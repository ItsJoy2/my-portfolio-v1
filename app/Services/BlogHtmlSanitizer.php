<?php

namespace App\Services;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMXPath;
use RuntimeException;

class BlogHtmlSanitizer
{
    private const array ALLOWED_ELEMENTS = [
        'p', 'br', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'strong', 'b', 'em', 'i',
        'u', 's', 'blockquote', 'pre', 'code', 'ol', 'ul', 'li', 'a', 'img', 'hr',
    ];

    private const array DISCARDED_ELEMENTS = [
        'script', 'style', 'iframe', 'object', 'embed', 'svg', 'math', 'template',
        'form', 'input', 'button', 'textarea', 'video', 'audio', 'source',
    ];

    public function sanitize(string $html): string
    {
        $document = new DOMDocument('1.0', 'UTF-8');
        $previousErrorMode = libxml_use_internal_errors(true);

        try {
            $loaded = $document->loadHTML(
                '<!doctype html><html><head><meta charset="utf-8"></head><body><div id="blog-content">'.$html.'</div></body></html>',
                LIBXML_HTML_NODEFDTD | LIBXML_NONET,
            );
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previousErrorMode);
        }

        if (! $loaded) {
            throw new RuntimeException('Unable to parse the blog content for sanitization.');
        }

        $container = (new DOMXPath($document))->query('//div[@id="blog-content"]')->item(0);

        if (! $container instanceof DOMElement) {
            throw new RuntimeException('Unable to locate the blog content for sanitization.');
        }

        $this->sanitizeChildren($container);

        $sanitized = '';

        foreach ($container->childNodes as $child) {
            $sanitized .= $document->saveHTML($child);
        }

        return $sanitized;
    }

    private function sanitizeChildren(DOMNode $parent): void
    {
        foreach (iterator_to_array($parent->childNodes) as $child) {
            if (! $child instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($child->tagName);

            if (in_array($tag, self::DISCARDED_ELEMENTS, true)) {
                $parent->removeChild($child);

                continue;
            }

            $this->sanitizeChildren($child);

            if (! in_array($tag, self::ALLOWED_ELEMENTS, true)) {
                while ($child->firstChild !== null) {
                    $parent->insertBefore($child->firstChild, $child);
                }

                $parent->removeChild($child);

                continue;
            }

            foreach (iterator_to_array($child->attributes) as $attribute) {
                $name = strtolower($attribute->name);

                if ($tag === 'a' && $name === 'href' && $this->isSafeLink($attribute->value)) {
                    continue;
                }

                if ($tag === 'img' && $name === 'src' && $this->isSafeImage($attribute->value)) {
                    continue;
                }

                if ($tag === 'img' && $name === 'alt') {
                    continue;
                }

                if ($tag === 'img' && $name === 'class') {
                    $classes = array_intersect(
                        preg_split('/\s+/', trim($attribute->value)) ?: [],
                        ['blog-image-float-left', 'blog-image-center', 'blog-image-float-right'],
                    );

                    if ($classes !== []) {
                        $child->setAttribute('class', implode(' ', $classes));
                    } else {
                        $child->removeAttribute('class');
                    }

                    continue;
                }

                $child->removeAttributeNode($attribute);
            }

            if ($tag === 'img' && ! $child->hasAttribute('src')) {
                $parent->removeChild($child);

                continue;
            }

            if ($tag === 'a') {
                if (! $child->hasAttribute('href')) {
                    $child->removeAttribute('target');
                    $child->removeAttribute('rel');
                } elseif ($child->getAttribute('target') === '_blank') {
                    $child->setAttribute('rel', 'noopener noreferrer');
                } else {
                    $child->removeAttribute('target');
                    $child->removeAttribute('rel');
                }
            }
        }
    }

    private function isSafeLink(string $url): bool
    {
        if ($url === '' || preg_match('/[\x00-\x20\\\\]/', $url) === 1) {
            return false;
        }

        if (str_starts_with($url, '/') && ! str_starts_with($url, '//')) {
            return true;
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));

        return match ($scheme) {
            'http', 'https' => filter_var($url, FILTER_VALIDATE_URL) !== false,
            'mailto' => filter_var(substr($url, 7), FILTER_VALIDATE_EMAIL) !== false,
            'tel' => preg_match('/^tel:\+?[0-9(). -]{3,30}$/i', $url) === 1,
            default => false,
        };
    }

    private function isSafeImage(string $url): bool
    {
        return preg_match('~^/storage/blog-content/[A-Za-z0-9/_\-.]+$~D', $url) === 1
            && ! str_contains($url, '..');
    }
}
