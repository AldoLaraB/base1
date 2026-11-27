<?php

namespace App\Services\Blog;

class VideoEmbedNormalizer
{
    /**
     * Normalize YouTube iframes inside an HTML fragment.
     *
     * Every iframe must point to YouTube. Valid YouTube URLs are rewritten to
     * the official embed URL; any other iframe is removed.
     */
    public function normalize(string $html): string
    {
        if ($html === '' || stripos($html, '<iframe') === false) {
            return $html;
        }

        $dom = new \DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);

        // The meta charset is required: without it libxml interprets the input
        // as ISO-8859-1 and corrupts accented characters.
        $dom->loadHTML(
            '<!DOCTYPE html><html><head>'
            .'<meta http-equiv="Content-Type" content="text/html; charset=utf-8">'
            .'</head><body><div id="video-embed-root">'.$html.'</div></body></html>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );

        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $dom->getElementById('video-embed-root');

        if (! $root) {
            return $html;
        }

        $allowedAttributes = ['src', 'class', 'frameborder', 'allowfullscreen', 'width', 'height', 'title'];

        foreach (iterator_to_array($root->getElementsByTagName('iframe')) as $iframe) {
            $src = $iframe->getAttribute('src');
            $videoId = $this->extractYoutubeId($src);

            if (! $videoId) {
                if ($iframe->parentNode) {
                    $iframe->parentNode->removeChild($iframe);
                }

                continue;
            }

            $iframe->setAttribute('src', "https://www.youtube.com/embed/{$videoId}");
            $iframe->setAttribute('class', 'ql-video');
            $iframe->setAttribute('frameborder', '0');
            $iframe->setAttribute('allowfullscreen', 'true');

            foreach (iterator_to_array($iframe->attributes) as $attribute) {
                if (! in_array($attribute->name, $allowedAttributes, true)) {
                    $iframe->removeAttribute($attribute->name);
                }
            }
        }

        $output = '';

        foreach ($root->childNodes as $child) {
            $output .= $dom->saveHTML($child);
        }

        return $output;
    }

    public function extractYoutubeId(string $url): ?string
    {
        foreach ([
            '/youtu\.be\/([A-Za-z0-9_\-]{6,})/',
            '/[?&]v=([A-Za-z0-9_\-]{6,})/',
            '/embed\/([A-Za-z0-9_\-]{6,})/',
            '/shorts\/([A-Za-z0-9_\-]{6,})/',
        ] as $pattern) {
            if (preg_match($pattern, $url, $matches)) {
                return $matches[1];
            }
        }

        return null;
    }
}
