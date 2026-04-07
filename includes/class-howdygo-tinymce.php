<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class HowdyGo_TinyMCE {

	public function __construct() {
		add_action( 'admin_init', array( $this, 'init' ) );
	}

	public function init(): void {
		if ( ! current_user_can( 'edit_posts' ) ) {
			return;
		}

		add_filter( 'mce_buttons', array( $this, 'register_button' ) );
		add_filter( 'mce_external_plugins', array( $this, 'register_plugin' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_editor_styles' ) );
	}

	/**
	 * Add the HowdyGo button to the TinyMCE toolbar.
	 */
	public function register_button( array $buttons ): array {
		$buttons[] = 'howdygo_demo';
		return $buttons;
	}

	/**
	 * Register the TinyMCE plugin JS file.
	 */
	public function register_plugin( array $plugins ): array {
		$plugins['howdygo_demo'] = HOWDYGO_PLUGIN_URL . 'assets/js/howdygo-tinymce-plugin.js';
		return $plugins;
	}

	/**
	 * Enqueue editor styles for post editing screens.
	 */
	public function enqueue_editor_styles( string $hook ): void {
		if ( 'post.php' !== $hook && 'post-new.php' !== $hook ) {
			return;
		}

		wp_enqueue_style(
			'howdygo-editor',
			HOWDYGO_PLUGIN_URL . 'assets/css/howdygo-editor.css',
			array(),
			HOWDYGO_VERSION
		);
	}
}
