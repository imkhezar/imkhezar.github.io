<?php
if (!defined('ABSPATH')) { exit; }
$count = max(1, min(6, (int) ($attributes['count'] ?? 3)));
$query = new WP_Query(array('post_type'=>'post','post_status'=>'publish','posts_per_page'=>$count,'ignore_sticky_posts'=>true,'no_found_rows'=>true));
?>
<div <?php echo get_block_wrapper_attributes(array('class'=>'mk-post-grid')); ?>>
<?php if (!$query->have_posts()) : ?><p><?php echo esc_html__('No posts found.', 'mk-content-blocks'); ?></p><?php endif; ?>
<?php while ($query->have_posts()) : $query->the_post(); ?>
<article class="mk-post-grid__card"><h3><a href="<?php echo esc_url(get_permalink()); ?>"><?php echo esc_html(get_the_title()); ?></a></h3><p><?php echo esc_html(wp_trim_words(wp_strip_all_tags(get_the_excerpt()), 24)); ?></p></article>
<?php endwhile; wp_reset_postdata(); ?>
</div>