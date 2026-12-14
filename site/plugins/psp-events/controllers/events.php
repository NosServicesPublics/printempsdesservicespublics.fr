<?php

return function ($page) {

  $events = [];
  $eventsLocations = [];

  $pages = $page
    ->children()
    ->listed()
    ->sortBy(fn ($p) => $p->content()->date(), 'asc');

  foreach ($pages as $event) {
    $eventData = kirby()->controller('event', ['page' => $event]);
    $events[] = $eventData;
  }

  return compact([
    'events',
  ]);
};
