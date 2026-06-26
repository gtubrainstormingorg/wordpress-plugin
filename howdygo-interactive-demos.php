<?php
/**
 * Plugin Name: HowdyGo Interactive Demos
 * Plugin URI: https://howdygo.com
 * Description: Embed HowdyGo interactive demos in your WordPress site. Use the block editor, the [howdygo] shortcode, the Classic Editor toolbar button, or simply paste a HowdyGo share URL.
 * Version: 1.0.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author: HowdyGo
 * Author URI: https://howdygo.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: howdygo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'HOWDYGO_VERSION', '1.0.0' );
define( 'HOWDYGO_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'HOWDYGO_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
if ( ! defined( 'HOWDYGO_API_BASE' ) ) {
	define( 'HOWDYGO_API_BASE', 'https://app.howdygo.com' );
}

// Auto-update from GitHub releases.
require_once HOWDYGO_PLUGIN_DIR . 'vendor/autoload.php';

use YahnisElsts\PluginUpdateChecker\v5\PucFactory;

$howdygo_update_checker = PucFactory::buildUpdateChecker(
	'https://github.com/gtubrainstormingorg/wordpress-plugin/',
	__FILE__,
	'howdygo-interactive-demos'
);
$howdygo_update_checker->getVcsApi()->enableReleaseAssets();

require_once HOWDYGO_PLUGIN_DIR . 'includes/class-howdygo-embed-renderer.php';
require_once HOWDYGO_PLUGIN_DIR . 'includes/class-howdygo-oembed.php';
require_once HOWDYGO_PLUGIN_DIR . 'includes/class-howdygo-shortcode.php';
require_once HOWDYGO_PLUGIN_DIR . 'includes/class-howdygo-rest-api.php';
require_once HOWDYGO_PLUGIN_DIR . 'includes/class-howdygo-tinymce.php';

new HowdyGo_oEmbed();
new HowdyGo_Shortcode();
new HowdyGo_REST_API();
new HowdyGo_TinyMCE();

add_action( 'init', function () {
	register_block_type( HOWDYGO_PLUGIN_DIR . 'blocks/howdygo-demo' );
} );
