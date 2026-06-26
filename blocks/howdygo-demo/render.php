<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$renderer = new HowdyGo_Embed_Renderer();
$mobile   = isset( $attributes['mobileStrategy'] ) && in_array( $attributes['mobileStrategy'], array( 'newTab', 'inline' ), true )
	? $attributes['mobileStrategy']
	: 'newTab';

echo $renderer->render( array(
	'share_url'          => sanitize_url( $attributes['url'] ?? '' ),
	'launch_screen'      => ! empty( $attributes['launchScreen'] ),
	'launch_button_text' => sanitize_text_field( $attributes['launchButtonText'] ?? 'Take a tour' ),
	'mobile_strategy'    => $mobile,
) );
