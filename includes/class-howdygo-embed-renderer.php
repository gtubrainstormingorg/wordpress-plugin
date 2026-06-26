<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class HowdyGo_Embed_Renderer {

	/**
	 * Render a HowdyGo embed by fetching from the API (with caching).
	 *
	 * @param array $args {
	 *     @type string $share_url          Required. The HowdyGo share URL.
	 *     @type bool   $launch_screen      Whether to show a launch screen. Default false.
	 *     @type string $launch_button_text  Button text for launch screen. Default 'Take a tour'.
	 *     @type string $mobile_strategy    'newTab' or 'inline'. Default 'newTab'.
	 * }
	 * @return string HTML output.
	 */
	public function render( array $args ): string {
		$defaults = array(
			'share_url'          => '',
			'launch_screen'      => false,
			'launch_button_text' => 'Take a tour',
			'mobile_strategy'    => 'newTab',
		);
		$args = wp_parse_args( $args, $defaults );

		$share_url = esc_url_raw( $args['share_url'] );

		if ( empty( $share_url ) || ! $this->is_valid_share_url( $share_url ) ) {
			return '';
		}

		$embed_data = $this->get_embed_data( $args );

		if ( is_wp_error( $embed_data ) ) {
			return '<p class="howdygo-error">' . esc_html__( 'Unable to load HowdyGo demo. Please try again later.', 'howdygo' ) . '</p>';
		}

		$this->enqueue_support_script();

		return wp_kses(
			$embed_data['html'],
			array(
				'div'    => array(
					'id'    => true,
					'class' => true,
					'style' => true,
				),
				'iframe' => array(
					'id'                    => true,
					'src'                   => true,
					'style'                 => true,
					'frameborder'           => true,
					'scrolling'             => true,
					'allow'                 => true,
					'allowfullscreen'       => true,
					'webkitallowfullscreen' => true,
					'mozallowfullscreen'    => true,
					'loading'               => true,
					'title'                 => true,
				),
				'script' => array(
					'src'                 => true,
					'data-hg-ga'          => true,
					'data-hg-heap'        => true,
					'data-hg-hsq'         => true,
					'data-hg-hsq-events'  => true,
				),
			)
		);
	}

	/**
	 * Fetch embed data from the HowdyGo API with transient caching.
	 *
	 * @param array $args Embed arguments.
	 * @return array|WP_Error Embed data or error.
	 */
	public function get_embed_data( array $args ) {
		$cache_key = $this->get_cache_key( $args );
		$cached    = get_transient( $cache_key );

		if ( false !== $cached ) {
			return $cached;
		}

		$api_url = $this->build_api_url( $args );

		$response = wp_remote_get( $api_url, array(
			'timeout' => 15,
			'headers' => array(
				'Accept' => 'application/json',
			),
		) );

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		$status_code = wp_remote_retrieve_response_code( $response );
		if ( 200 !== $status_code ) {
			return new WP_Error(
				'howdygo_api_error',
				sprintf( 'HowdyGo API returned status %d', $status_code )
			);
		}

		$body = wp_remote_retrieve_body( $response );
		$data = json_decode( $body, true );

		if ( empty( $data ) || empty( $data['html'] ) ) {
			return new WP_Error( 'howdygo_invalid_response', 'Invalid response from HowdyGo API' );
		}

		$cache_duration = (int) apply_filters( 'howdygo_cache_duration', DAY_IN_SECONDS );
		set_transient( $cache_key, $data, $cache_duration );

		return $data;
	}

	/**
	 * Build the HowdyGo API URL.
	 */
	private function build_api_url( array $args ): string {
		$params = array(
			'shareUrl' => $args['share_url'],
		);

		if ( ! empty( $args['launch_screen'] ) ) {
			$params['launchButtonText'] = $args['launch_button_text'];
			$params['mobileStrategy']   = $args['mobile_strategy'];
		}

		$endpoint = $this->is_collection_url( $args['share_url'] )
			? '/api/v2/collections/embed/wix'
			: '/api/v2/publications/embed/wix';

		return HOWDYGO_API_BASE . $endpoint . '?' . http_build_query( $params );
	}

	/**
	 * Generate a cache key for the given arguments.
	 */
	private function get_cache_key( array $args ): string {
		$key_parts = array(
			$args['share_url'],
			$args['launch_screen'] ? '1' : '0',
			$args['launch_button_text'],
			$args['mobile_strategy'],
		);

		return 'howdygo_embed_' . md5( implode( '|', $key_parts ) );
	}

	/**
	 * Validate a HowdyGo share URL.
	 */
	public function is_valid_share_url( string $url ): bool {
		return (bool) preg_match( '#^https?://[^/]+/(?:c/)?share/[a-zA-Z0-9_-]+$#', $url );
	}

	public function is_collection_url( string $url ): bool {
		return false !== strpos( $url, '/c/share/' );
	}

	/**
	 * Enqueue the HowdyGo support script (once per page load).
	 */
	public function enqueue_support_script(): void {
		if ( ! wp_script_is( 'howdygo-support', 'enqueued' ) ) {
			wp_enqueue_script(
				'howdygo-support',
				'https://js.howdygo.com/v1.2.1/index.js',
				array(),
				null,
				array(
					'in_footer' => true,
					'strategy'  => 'defer',
				)
			);
		}
	}
}
