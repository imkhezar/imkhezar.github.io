<?php
/**
 * Plugin Name: MK Service Card
 * Description: A custom, server-rendered Gutenberg service card.
 * Version: 1.0.0
 * Author: Muhammad Khezar
 * Requires at least: 6.3
 * Requires PHP: 7.4
 * License: GPL-2.0-or-later
 */
if (!defined('ABSPATH')) { exit; }
add_action('init', static function () {
    register_block_type(__DIR__);
});
