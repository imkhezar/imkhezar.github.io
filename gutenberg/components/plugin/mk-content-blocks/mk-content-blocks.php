<?php
/**
 * Plugin Name: MK Content Blocks
 * Author: Muhammad Khezar
 * Version: 1.0.0
 * Requires at least: 6.3
 * Requires PHP: 7.4
 * License: GPL-2.0-or-later
 */
if (!defined('ABSPATH')) { exit; }
add_action('init', static function () {
    register_block_type(__DIR__ . '/latest-posts');
    register_block_pattern('mkhezar/faq', array(
        'title' => 'MK FAQ',
        'categories' => array('text'),
        'content' => '<!-- wp:heading --><h2 class="wp-block-heading">Frequently asked questions</h2><!-- /wp:heading --><!-- wp:details --><details class="wp-block-details"><summary>Can I edit my content?</summary><!-- wp:paragraph --><p>Yes, use the WordPress block editor.</p><!-- /wp:paragraph --></details><!-- /wp:details -->'
    ));
});
