<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class HowdyGo_Shortcode {

	public function __construct() {
		add_shortcode( 'howdygo', array( $this, 'render' ) );
	}

	/**
	 * Render the [howdygo] shortcode.
	 *
	 * Usage: [howdygo url="https://app.howdygo.com/share/abc123" launch_screen="true" launch_button_text="Start Demo" mobile_strategy="newTab"]
	 */
	public function render( $atts ): string {
		$atts = shortcode_atts(
			array(
				'url'                => '',
				'launch_screen'      => 'false',
				'launch_button_text' => 'Take a tour',
				'mobile_strategy'    => 'newTab',
			),
			$atts,
			'howdygo'
		);

		$mobile_strategy = in_array( $atts['mobile_strategy'], array( 'newTab', 'inline' ), true )
			? $atts['mobile_strategy']
			: 'newTab';

		$renderer = new HowdyGo_Embed_Renderer();
		return $renderer->render( array(
			'share_url'          => sanitize_url( $atts['url'] ),
			'launch_screen'      => filter_var( $atts['launch_screen'], FILTER_VALIDATE_BOOLEAN ),
			'launch_button_text' => sanitize_text_field( $atts['launch_button_text'] ),
			'mobile_strategy'    => $mobile_strategy,
		) );
	}
}
