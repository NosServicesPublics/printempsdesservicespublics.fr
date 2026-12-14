<?php
/** @var \Kirby\Cms\Block $block */
?>
<?php
$size = $block->size()->value();
$mobileSize = $block->mobile_size()->value();
$attrs = [
  'class' => A::join(array_filter([
    $size ? 'text--' . $block->size()->value() : null,
    $mobileSize ? 'lt-md-text--' . $mobileSize : null,
  ]), ' '),
];
$text = $block->text()->kt();
$text = preg_replace('/<p>/', '<p ' . attr($attrs) . '>', $text);
echo $text;
