<?php

// Initialize Kirby
$kirbyConfig = include __DIR__ . '/../../../../kirby.config.php';
$kirby = new Kirby($kirbyConfig);
$kirby->impersonate('kirby', function () use ($kirby) {
  // Run the import script
  $page = $kirby->site()->update();
  $page->update([
    'Metatemplate' => 'test'
  ]);
});
