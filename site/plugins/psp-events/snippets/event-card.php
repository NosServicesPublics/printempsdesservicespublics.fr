<article class="card event">
  <header>
    <h2><?php echo $title; ?></h2>
    <div class="event__info">
    <?php if ($date) : ?>
      <div class="event__date">
        <p>🗓 <?php echo $date; ?></p>
      </div>
    <?php endif ?>
    <?php if ($placelabel) : ?>
      <div class="event__place">
        <p>📍 <?php echo $placelabel; ?></p>
      </div>
    <?php endif ?>
    </div>
  </header>
  <?php echo $description; ?>
</article>