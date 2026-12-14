<?php

return function ($page) {
  $id = $page->id();
  $title = $page->content()->title()->value();
  $description = $page->content()->description()->toBlocks();
  $date = $page->content()->date()->toDate('EEEE d MMMM YYYY', 'fr_FR.utf-8');
  $location = $page->content()->location()->yaml();
  $placelabel = $page->content()->placeLabel()->value();
  $link = $page->url();

  // Extract lat and lon values from location
  $lat = $location['lat'] ?? null;
  $lon = $location['lon'] ?? null;

  return compact([
    'id',
    'title',
    'description',
    'date',
    'location',
    'placelabel',
    'link',
    'lat',
    'lon',
  ]);
};
