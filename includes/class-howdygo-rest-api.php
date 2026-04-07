<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class HowdyGo_REST_API {

	public function __construct() {
		add_action( 'rest_api_init', array( $this, 'register_routes' ) );
	}

	public function register_routes(): void {
		register_rest_route( 'howdygo/v1', '/embed', array(
			'methods'             => 'GET',
			'callback'            => array( $this, 'get_embed' ),
			'permission_callback' => function () {
				return current_user_can( 'edit_posts' );
			},
			'args'                => array(
				'url' => array(
					'required'          => true,
					'type'              => 'string',
					'sanitize_callback' => 'sanitize_url',
				),
				'launch_screen' => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'launch_button_text' => array(
					'type'              => 'string',
					'default'           => 'Take a tour',
					'sanitize_callback' => 'sanitize_text_field',
				),
				'mobile_strategy' => array(
					'type'    => 'string',
					'default' => 'newTab',
					'enum'    => array( 'newTab', 'inline' ),
				),
			),
		) );
	}

	/**
	 * Handle the embed REST request.
	 */
	public function get_embed( WP_REST_Request $request ): WP_REST_Response {
		$renderer = new HowdyGo_Embed_Renderer();

		$args = array(
			'share_url'          => $request->get_param( 'url' ),
			'launch_screen'      => (bool) $request->get_param( 'launch_screen' ),
			'launch_button_text' => $request->get_param( 'launch_button_text' ),
			'mobile_strategy'    => $request->get_param( 'mobile_strategy' ),
		);

		if ( ! $renderer->is_valid_share_url( $args['share_url'] ) ) {
			return new WP_REST_Response(
				array( 'error' => 'Invalid HowdyGo share URL' ),
				400
			);
		}

		$data = $renderer->get_embed_data( $args );

		if ( is_wp_error( $data ) ) {
			return new WP_REST_Response(
				array( 'error' => $data->get_error_message() ),
				502
			);
		}

		return new WP_REST_Response( $data, 200 );
	}
}
