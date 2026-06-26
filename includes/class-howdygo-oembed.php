<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class HowdyGo_oEmbed {

	public function __construct() {
		add_action( 'init', array( $this, 'register_provider' ) );
	}

	public function register_provider(): void {
		wp_oembed_add_provider(
			'https://app.howdygo.com/share/*',
			HOWDYGO_API_BASE . '/api/v2/oembed',
			false
		);
		wp_oembed_add_provider(
			'https://app.howdygo.com/c/share/*',
			HOWDYGO_API_BASE . '/api/v2/oembed',
			false
		);
	}
}
