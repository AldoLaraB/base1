<?php

use App\Services\Blog\VideoEmbedNormalizer;

test('youtube watch urls are normalized to embed urls', function () {
    $html = '<p>Watch:</p><iframe src="https://www.youtube.com/watch?v=dQw4w9WgXcQ"></iframe>';

    $result = (new VideoEmbedNormalizer)->normalize($html);

    expect($result)->toContain('https://www.youtube.com/embed/dQw4w9WgXcQ')
        ->not->toContain('watch?v=');
});

test('youtu.be short urls are normalized', function () {
    $html = '<iframe src="https://youtu.be/dQw4w9WgXcQ"></iframe>';

    expect((new VideoEmbedNormalizer)->normalize($html))
        ->toContain('https://www.youtube.com/embed/dQw4w9WgXcQ');
});

test('foreign iframes are removed', function () {
    $html = '<p>Bad</p><iframe src="https://evil.example.com/x"></iframe>';

    $result = (new VideoEmbedNormalizer)->normalize($html);

    expect($result)->not->toContain('<iframe')
        ->not->toContain('evil.example.com')
        ->toContain('<p>Bad</p>');
});

test('accented characters survive video normalization', function () {
    $html = '<h2>Questo è un titolo</h2><iframe src="https://www.youtube.com/watch?v=dQw4w9WgXcQ"></iframe>';

    expect((new VideoEmbedNormalizer)->normalize($html))
        ->toContain('Questo è un titolo');
});
