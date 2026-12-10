<?php
/**
 * Plugin Name:       Grumeria Search
 * Plugin URI:        https://grumeria.com/for/woocommerce
 * Description:       Typo-tolerant product search with filters for WooCommerce. Adds the Grumeria search widget to your store; products come from a product feed that Grumeria builds from your store's public product data.
 * Version:           1.0.1
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            Grumeria
 * Author URI:        https://grumeria.com
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       grumeria-search
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'GRUMERIA_SEARCH_VERSION', '1.0.1' );
define( 'GRUMERIA_SEARCH_WIDGET_URL', 'https://grumeria.com/widget-consent-v1.js' );

/**
 * Engine ID as shown in the Grumeria account (letters and digits only).
 */
function grumeria_search_engine_id() {
	$id = get_option( 'grumeria_search_engine_id', '' );
	return is_string( $id ) && preg_match( '/^[A-Za-z0-9]{10,64}$/', $id ) ? $id : '';
}

/**
 * Feed address for this store: Grumeria reads the public WooCommerce Store API.
 */
function grumeria_search_feed_url() {
	$host = wp_parse_url( home_url(), PHP_URL_HOST );
	return 'https://grumeria.com/api/woocommerce-feed?shop=' . rawurlencode( (string) $host );
}

add_action(
	'wp_enqueue_scripts',
	function () {
		if ( '' === grumeria_search_engine_id() ) {
			return;
		}
		wp_enqueue_script(
			'grumeria-search-widget',
			GRUMERIA_SEARCH_WIDGET_URL,
			array(),
			GRUMERIA_SEARCH_VERSION,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}
);

/**
 * The widget reads its configuration from data attributes on its own script tag.
 */
add_filter(
	'script_loader_tag',
	function ( $tag, $handle ) {
		if ( 'grumeria-search-widget' !== $handle ) {
			return $tag;
		}
		$consent = get_option( 'grumeria_search_analytics_consent', '0' ) === '1' ? '1' : '0';
		$attrs   = sprintf( ' data-engine-id="%s" data-analytics-consent="%s"', esc_attr( grumeria_search_engine_id() ), esc_attr( $consent ) );
		return preg_replace( '/<script\b/', '<script' . $attrs, $tag, 1 );
	},
	10,
	2
);

add_action(
	'admin_init',
	function () {
		register_setting(
			'grumeria_search',
			'grumeria_search_engine_id',
			array(
				'type'              => 'string',
				'sanitize_callback' => function ( $value ) {
					$value = trim( (string) $value );
					return preg_match( '/^[A-Za-z0-9]{10,64}$/', $value ) ? $value : '';
				},
				'default'           => '',
			)
		);
		register_setting(
			'grumeria_search',
			'grumeria_search_analytics_consent',
			array(
				'type'              => 'string',
				'sanitize_callback' => function ( $value ) {
					return '1' === $value ? '1' : '0';
				},
				'default'           => '0',
			)
		);
	}
);

add_action(
	'admin_menu',
	function () {
		add_options_page( 'Grumeria Search', 'Grumeria Search', 'manage_options', 'grumeria-search', 'grumeria_search_settings_page' );
	}
);

add_filter(
	'plugin_action_links_' . plugin_basename( __FILE__ ),
	function ( $links ) {
		array_unshift( $links, '<a href="' . esc_url( admin_url( 'options-general.php?page=grumeria-search' ) ) . '">' . esc_html__( 'Settings', 'grumeria-search' ) . '</a>' );
		return $links;
	}
);

function grumeria_search_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$id = grumeria_search_engine_id();
	?>
	<div class="wrap">
		<h1>Grumeria Search</h1>
		<p><?php esc_html_e( 'Three steps:', 'grumeria-search' ); ?></p>
		<ol>
			<li>
				<?php esc_html_e( 'Create a Grumeria account (14 days free) and enter this address as your product feed:', 'grumeria-search' ); ?><br />
				<code><?php echo esc_html( grumeria_search_feed_url() ); ?></code><br />
				<a href="https://grumeria.com/signup" target="_blank" rel="noopener"><?php esc_html_e( 'Create account', 'grumeria-search' ); ?></a>
				&middot;
				<a href="<?php echo esc_url( 'https://grumeria.com/feed-check' ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Check your store first', 'grumeria-search' ); ?></a>
			</li>
			<li><?php esc_html_e( 'Copy the Engine ID from your Grumeria account and paste it below.', 'grumeria-search' ); ?></li>
			<li><?php esc_html_e( 'Save. The search widget then appears on your store\'s search fields.', 'grumeria-search' ); ?></li>
		</ol>
		<form method="post" action="options.php">
			<?php settings_fields( 'grumeria_search' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="grumeria_search_engine_id"><?php esc_html_e( 'Engine ID', 'grumeria-search' ); ?></label></th>
					<td>
						<input name="grumeria_search_engine_id" id="grumeria_search_engine_id" type="text" class="regular-text code" value="<?php echo esc_attr( $id ); ?>" />
						<p class="description"><?php echo $id ? esc_html__( 'Active: the widget is loaded on your store.', 'grumeria-search' ) : esc_html__( 'Not active yet: no script is loaded until an Engine ID is saved.', 'grumeria-search' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Search analytics', 'grumeria-search' ); ?></th>
					<td>
						<label><input name="grumeria_search_analytics_consent" type="checkbox" value="1" <?php checked( get_option( 'grumeria_search_analytics_consent', '0' ), '1' ); ?> />
						<?php esc_html_e( 'Send search and click statistics to Grumeria (only enable if your privacy notice and consent setup cover it).', 'grumeria-search' ); ?></label>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
