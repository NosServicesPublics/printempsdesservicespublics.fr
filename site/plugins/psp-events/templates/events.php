<?php snippet('html', slots: true) ?>
<?php slot('main') ?>
<?php snippet('layouts', ['layouts' => $page->layout()->toLayouts()]); ?>
    <div class="events-views-container">
      <fieldset class="segmented-control" aria-label="Choisir le mode d'affichage">
        <legend><h3>Mode d'affichage</h3></legend>
        <div class="segmented-control__elements" role="group">
          <div class="segmented-control__element">
            <input value="map" type="radio" id="view-map" name="events-view" checked>
            <label for="view-map">
              Carte des événements
            </label>
          </div>
          <div class="segmented-control__element">
            <input value="list" type="radio" id="view-list" name="events-view">
            <label for="view-list">
              Liste des événements
            </label>
          </div>
        </div>
      </fieldset>
    </div>
    <div class="k-layouts">
      <div id="events-list" class="view-inactive">
        <section class="events-list k-row">
          <?php foreach ($events as $event) : ?>
            <div class="k-column k-column--span-2">
            <div class="k-block">
            <?php snippet('event-card', $event); ?>
            </div>
            </div>
          <?php endforeach; ?>
        </section>
      </div>
      <div id="events-map" class="view-active">
        <article id="events-map-inner">
          <div 
            id="map-container" 
            data-events="<?php echo htmlspecialchars(json_encode($events)) ?>">
          </div>
      </article>
      </div>
    </div>
<?php endslot() ?>
<?php endsnippet();
