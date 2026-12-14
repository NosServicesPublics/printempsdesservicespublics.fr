<?php

/** phpcs:disable PSR1.Files.SideEffects.FoundWithSymbols */

// load .env.local.php if it exists
$env = [];
if (file_exists(__DIR__ . '/env.local.php')) {
  $env = include __DIR__ . '/env.local.php';
}

return A::merge($env, [
  'languages' => true,
  'languages.detect' => true,
  'date.handler' => 'intl',
  'locale'       => 'fr_FR.utf-8',
  'smartypants' => true,
  'shallowred.meta' => [
    'canonicalBase' => 'https://printempsdesservicespublics.fr',
    'locale' => 'fr_FR',
    'robots.content' => "User-agent: *\nAllow: /\nDisallow: /panel",
  ],
  'shallowred.html-sitemap.ignore' => [
    "error",
  ],
  'shallowred.navigation-menus' => [
    'declared-navigation-menus' => [
      'primary' => [
        'name' => 'primaryNavigation',
        'label' => 'Menu de navigation principal',
      ],
      'secondary' => [
        'name' => 'secondaryNavigation',
        'label' => 'Menu de navigation secondaire',
      ],
    ]
  ],

  'timnarr.imagex' => [
    'cache' => true,
    'customLazyloading' => false,
    'formats' => ['avif', 'webp'],
    'includeInitialFormat' => false,
    'noSrcsetInImg' => false,
    'relativeUrls' => false,
  ],

  'thumbs' => [
    'srcsets' => [
      'default' => [
        '400w'  => ['width' =>  400, 'crop' => true, 'quality' => 80],
        '800w'  => ['width' =>  800, 'crop' => true, 'quality' => 80],
        '1200w' => ['width' => 1200, 'crop' => true, 'quality' => 80],
      ],
      'default-webp' => [
        '400w'  => ['width' =>  400, 'crop' => true, 'quality' => 75, 'format' => 'webp', 'sharpen' => 10],
        '800w'  => ['width' =>  800, 'crop' => true, 'quality' => 75, 'format' => 'webp', 'sharpen' => 10],
        '1200w' => ['width' => 1200, 'crop' => true, 'quality' => 75, 'format' => 'webp', 'sharpen' => 10],
      ],
      'default-avif' => [
        '400w'  => ['width' =>  400, 'crop' => true, 'quality' => 65, 'format' => 'avif', 'sharpen' => 25],
        '800w'  => ['width' =>  800, 'crop' => true, 'quality' => 65, 'format' => 'avif', 'sharpen' => 25],
        '1200w' => ['width' => 1200, 'crop' => true, 'quality' => 65, 'format' => 'avif', 'sharpen' => 25],
      ],
    ],
  ],

  "afbora.kirby-minify-html" => [
    "enabled" => true,
    "options" => [
      "doRemoveOmittedQuotes" => false,
      "doRemoveOmittedHtmlTags" => false
    ]
  ],

  'ready' => function () {
    return [
      'sylvainjule.matomo' => option('secrets.sylvainjule.matomo'),
      'cache' => [
        'pages' => [
          'active'  => false,
        ]
      ],
    ];
  },

]);
