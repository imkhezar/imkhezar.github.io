<?php
if (!defined('ABSPATH')) { exit; }
$variant = ($attributes['variant'] ?? '') === 'dark' ? 'dark' : 'light';
$heading = trim($attributes['heading'] ?? '');
$description = trim($attributes['description'] ?? '');
$label = trim($attributes['label'] ?? '');
$url = esc_url($attributes['url'] ?? '', array('http', 'https'));
?>
<div <?php echo get_block_wrapper_attributes(array('class' => 'mk-card mk-card--' . $variant)); ?>>
    <?php if ($heading !== '') : ?><h3><?php echo esc_html($heading); ?></h3><?php endif; ?>
    <?php if ($description !== '') : ?><p><?php echo esc_html($description); ?></p><?php endif; ?>
    <?php if ($url !== '' && $label !== '') : ?>
        <a class="mk-card__link" href="<?php echo $url; ?>"><?php echo esc_html($label); ?> <span aria-hidden="true">→</span></a>
    <?php endif; ?>
</div>
