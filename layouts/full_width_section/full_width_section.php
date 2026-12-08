<?php

$section_heading = get_sub_field('section_heading') ?? '';
$heading_size    = get_sub_field('heading_size') ?? 'fs-2';
$content         = get_sub_field('content') ?? '';

$id      = $args['id'] ?? '';
$classes = $args['classes'] ?? '';
$styles  = $args['styles'] ?? '';
?>

<div id="<?= esc_attr($id) ?>" class="<?= esc_attr($classes) ?>" style="<?= esc_attr($styles) ?>">

    <div class="container">

        <?php if ($section_heading) { ?>
            <h3 class="<?= esc_attr($heading_size) ?>"><?= esc_html($section_heading) ?></h3>
        <?php } ?>

        <?php if ($content) { ?>
            <?= $content ?>
        <?php } ?>

    </div>
</div>