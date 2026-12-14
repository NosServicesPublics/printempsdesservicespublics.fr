<?php
snippet('html', slots: true) ?>
<?php slot('main') ?>
<?php snippet('layouts', ['layouts' => $page->layout()->toLayouts()]); ?>
<a class="back-link block mb-4" href="<?php echo $page->parent()->url() ?>">
  <span class="i-ri-arrow-left-line"></span>Revenir à la liste des événements
</a>
<?php snippet('event-card', compact([
  'date',
  'placelabel',
  'title',
  'description',
  'link',
])) ?>
<?php endslot() ?>
<?php endsnippet();
