<?php
/**
 * Run with wp eval-file tests/smoke/editor-dependencies.php on an active test install.
 *
 * @package Betterplace_Donation_Embed
 */

( defined( 'WP_CLI' ) && WP_CLI ) || exit;

$block = WP_Block_Type_Registry::get_instance()->get_registered( 'betterplace-embed/donation' );
if ( ! $block ) {
	WP_CLI::error( 'Donation block is missing.' );
}
$handles = $block->editor_script_handles ?? array( $block->editor_script );
$script  = wp_scripts()->registered[ $handles[0] ] ?? null;
if ( ! $script ) {
	WP_CLI::error( 'Donation editor script is missing.' );
}

$missing = array_diff( array( 'wp-element', 'wp-i18n', 'wp-blocks', 'wp-block-editor', 'wp-components' ), $script->deps );
if ( $missing ) {
	WP_CLI::error( 'Missing editor dependencies: ' . implode( ', ', $missing ) );
}
WP_CLI::success( 'Donation editor script declares all five WordPress dependencies.' );
