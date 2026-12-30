<?php // phpcs:ignore WordPress.Files.FileName.NotHyphenatedLowercase -- WordPress requires the .asset.php suffix for editor scripts.
/**
 * Dependencies for the build-free block editor script.
 *
 * @package Betterplace_Donation_Embed
 */

return array(
	'dependencies' => array( 'wp-element', 'wp-i18n', 'wp-blocks', 'wp-block-editor', 'wp-components' ),
	'version'      => '0.1.6',
);
