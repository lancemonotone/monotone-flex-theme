<?php

$image_id = (int) get_sub_field( 'card_image_part' );
if ( ! $image_id ) {
    return;
}

$alignment = match ( get_sub_field( 'image_justify' ) ) {
    'start' => 'text-start',
    'end'   => 'text-end',
    default => 'text-center',
};

$max_width = trim( (string) get_sub_field( 'image_max_width' ) );
$image_attributes = [ 'class' => 'img-fluid' ];
if ( preg_match( '/\A(?:[0-9]+(?:\.[0-9]+)?|\.[0-9]+)(?:%|px|em|rem|ch|vw|vi)\z/i', $max_width ) ) {
    $image_attributes['style'] = "max-inline-size: min(100%, $max_width);";
}

$image = wp_get_attachment_image( $image_id, 'large', false, $image_attributes );
if ( ! $image ) {
    return;
}

$id      = $args['id'] ?? '';
$classes = $args['classes'] ?? '';
$styles  = $args['styles'] ?? '';
?>

<div id="<?= esc_attr( $id ) ?>" class="<?= esc_attr( $classes ) ?>" style="<?= esc_attr( $styles ) ?>">
    <div class="container <?= esc_attr( $alignment ) ?>">
        <?= $image ?>
    </div>
</div>
