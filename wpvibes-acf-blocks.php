<?php
/**
 * Plugin Name: WPVibes ACF Blocks
 * Description: Custom Gutenberg blocks built with Advanced Custom Fields.
 * Version:     1.0.0
 * Author:      WPVibes
 * Requires at least: 6.2
 * Requires PHP: 7.4
 * Text Domain: wpvibes-acf-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register all ACF blocks.
 *
 * WordPress automatically discovers block.json files inside registered paths.
 * We tell it to look inside our blocks/ folder.
 */
add_action( 'init', 'wpvibes_acf_register_blocks' );

function wpvibes_acf_register_blocks() {

	// Only run if ACF Pro is active.
	if ( ! function_exists( 'acf_register_block_type' ) ) {
		return;
	}

	// Register every block folder inside blocks/.
	$blocks_dir = plugin_dir_path( __FILE__ ) . 'blocks/';

	if ( ! is_dir( $blocks_dir ) ) {
		return;
	}

	foreach ( glob( $blocks_dir . '*', GLOB_ONLYDIR ) as $block_folder ) {
		register_block_type( $block_folder );
	}
}