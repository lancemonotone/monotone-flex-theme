<?php

$spacing = match ( get_sub_field( 'spacer_height' ) ) {
    'short' => 'pt-short',
    'tall'  => 'pt-tall',
    default => 'pt-standard',
};

$id      = $args['id'] ?? '';
$classes = $args['classes'] ?? '';
$styles  = $args['styles'] ?? '';
?>

<div id="<?= esc_attr( $id ) ?>" class="<?= esc_attr( trim( "$classes $spacing" ) ) ?>" style="<?= esc_attr( $styles ) ?>" aria-hidden="true"></div>
