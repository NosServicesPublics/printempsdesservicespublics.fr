<?php

Kirby::plugin('psp/events', [

  'controllers' => [
    'events' =>  include __DIR__ . '/controllers/events.php',
    'event' => include __DIR__ . '/controllers/event.php'
  ],

  'blueprints' => [
    'pages/events' => __DIR__ . '/blueprints/pages/events.yml',
    'pages/event' => __DIR__ . '/blueprints/pages/event.yml',
  ],

  'templates' => [
    'events' => __DIR__ . '/templates/events.php',
    'event' => __DIR__ . '/templates/event.php',
  ],

  'snippets' => [
    'event-card' => __DIR__ . '/snippets/event-card.php',
  ],
]);
