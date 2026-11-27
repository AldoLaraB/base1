<?php

return [
    'encoding' => 'UTF-8',
    'finalize' => true,
    'ignoreNonStrings' => false,
    'cachePath' => storage_path('app/purifier'),
    'cacheFileMode' => 0755,

    'settings' => [
        'default' => [
            'HTML.Doctype' => 'HTML 4.01 Transitional',
            'HTML.Allowed' => 'div,b,strong,i,em,u,a[href|title],ul,ol,li,p[style],br,span[style],img[width|height|alt|src]',
            'CSS.AllowedProperties' => 'font,font-size,font-weight,font-style,font-family,text-decoration,padding-left,color,background-color,text-align',
            'AutoFormat.AutoParagraph' => true,
            'AutoFormat.RemoveEmpty' => true,
        ],

        // Output of the Quill editor used by the blog.
        'post' => [
            'HTML.Doctype' => 'HTML 4.01 Transitional',
            'HTML.Allowed' => 'p,h1,h2,h3,h4,h5,h6,strong,b,em,i,u,s,blockquote,ul,ol,li,br,a[href|title|rel],pre,code,hr,span,iframe[src|width|height|title|class|frameborder|allowfullscreen]',
            'HTML.TargetBlank' => true,
            'HTML.SafeIframe' => true,
            'URI.SafeIframeRegexp' => '%^(https?:)?//(www\.youtube(?:-nocookie)?\.com/embed/)%',
            'AutoFormat.AutoParagraph' => false,
            'AutoFormat.RemoveEmpty' => true,
        ],
        'custom_definition' => [
            'id' => 'blog-html5-definitions',
            'rev' => 1,
            'debug' => false,
            'elements' => [],
            'attributes' => [
                ['iframe', 'allowfullscreen', 'Bool'],
            ],
        ],

        'custom_attributes' => [
            ['iframe', 'allowfullscreen', 'Bool'],
        ],
    ],
];
