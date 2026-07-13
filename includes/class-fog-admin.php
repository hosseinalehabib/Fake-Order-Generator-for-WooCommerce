<?php
/**
 * Admin UI and AJAX handlers for the Fake Order Generator.
 *
 * @package WC_Fake_Order_Generator
 * @author  Hossein <hi@hossein.uk>
 */

// Prevent direct file access.
defined( 'ABSPATH' ) || exit;

/**
 * Class FOG_Admin
 *
 * Registers the WooCommerce submenu page and generation AJAX endpoints.
 *
 * @author Hossein <hi@hossein.uk>
 */
class FOG_Admin {

	/**
	 * Singleton instance.
	 *
	 * @var FOG_Admin|null
	 */
	private static $instance = null;

	/**
	 * Admin page slug.
	 *
	 * @var string
	 */
	const PAGE_SLUG = 'wc-fake-order-generator';

	/**
	 * Nonce action name used for AJAX requests.
	 *
	 * @var string
	 */
	const NONCE_ACTION = 'fog_generate_orders';

	/**
	 * Option key used to persist generator settings.
	 *
	 * @var string
	 */
	const OPTION_KEY = 'fog_settings';

	/**
	 * Return the singleton instance.
	 *
	 * @author Hossein <hi@hossein.uk>
	 * @return FOG_Admin
	 */
	public static function instance() {
		// Create the instance on first request only.
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		// Return the shared instance.
		return self::$instance;
	}

	/**
	 * Register WordPress hooks for the admin UI.
	 *
	 * @author Hossein <hi@hossein.uk>
	 */
	private function __construct() {
		// Add the submenu under WooCommerce.
		add_action( 'admin_menu', array( $this, 'add_menu_page' ) );

		// Load CSS and JS only on this plugin page.
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );

		// Handle batched order generation via AJAX.
		add_action( 'wp_ajax_fog_generate', array( $this, 'ajax_generate' ) );

		// Handle deletion of previously generated orders via AJAX.
		add_action( 'wp_ajax_fog_delete_generated', array( $this, 'ajax_delete_generated' ) );
	}

	/**
	 * Register the WooCommerce submenu page.
	 *
	 * @author Hossein <hi@hossein.uk>
	 * @return void
	 */
	public function add_menu_page() {
		// Add Fake Order Generator under the WooCommerce menu.
		add_submenu_page(
			'woocommerce',
			__( 'Fake Order Generator', 'wc-fog' ),
			__( 'Fake Order Generator', 'wc-fog' ),
			'manage_woocommerce',
			self::PAGE_SLUG,
			array( $this, 'render_page' )
		);
	}

	/**
	 * Enqueue admin CSS and JavaScript on the generator page.
	 *
	 * @author Hossein <hi@hossein.uk>
	 * @param string $hook Current admin page hook suffix.
	 * @return void
	 */
	public function enqueue_assets( $hook ) {
		// Skip assets on unrelated admin screens.
		if ( false === strpos( $hook, self::PAGE_SLUG ) ) {
			return;
		}

		// Enqueue the admin stylesheet from the assets folder.
		wp_enqueue_style(
			'fog-admin-css',
			WC_FOG_PLUGIN_URL . 'assets/css/fog-admin.css',
			array(),
			WC_FOG_VERSION
		);

		// Enqueue the admin script that drives batch AJAX generation.
		wp_enqueue_script(
			'fog-admin-js',
			WC_FOG_PLUGIN_URL . 'assets/js/fog-admin.js',
			array( 'jquery' ),
			WC_FOG_VERSION,
			true
		);

		// Pass AJAX URL, nonce, and translatable strings to JavaScript.
		wp_localize_script(
			'fog-admin-js',
			'FOG_DATA',
			array(
				'ajax_url' => admin_url( 'admin-ajax.php' ),
				'nonce'    => wp_create_nonce( self::NONCE_ACTION ),
				'strings'  => array(
					'generating'   => __( 'Generating orders, please wait...', 'wc-fog' ),
					'done'         => __( 'Generation complete!', 'wc-fog' ),
					'confirm_del'  => __( 'Are you sure you want to delete ALL generated orders? This cannot be undone.', 'wc-fog' ),
					'deleting'     => __( 'Deleting orders...', 'wc-fog' ),
					'del_done'     => __( 'All generated orders have been deleted.', 'wc-fog' ),
					'status_error' => __( 'Please add at least one order status.', 'wc-fog' ),
					'pct_error'    => __( 'Status percentages must add up to 100%.', 'wc-fog' ),
				),
			)
		);
	}

	/**
	 * Render the generator admin page.
	 *
	 * @author Hossein <hi@hossein.uk>
	 * @return void
	 */
	public function render_page() {
		// Load previously saved settings from the options table.
		$saved = get_option( self::OPTION_KEY, array() );

		// Merge saved values with plugin defaults.
		$defaults = $this->get_defaults();
		$s        = wp_parse_args( $saved, $defaults );

		// Fetch registered WooCommerce order statuses for the form.
		$wc_statuses = wc_get_order_statuses();

		// Load the page markup template.
		include WC_FOG_PLUGIN_DIR . 'includes/views/page-generator.php';
	}

	/**
	 * Return default generator settings.
	 *
	 * @author Hossein <hi@hossein.uk>
	 * @return array
	 */
	private function get_defaults() {
		// Provide sensible defaults for first-time use.
		return array(
			'count'      => 50,
			'date_from'  => gmdate( 'Y-m-d', strtotime( '-90 days' ) ),
			'date_to'    => gmdate( 'Y-m-d' ),
			'statuses'   => array(
				'wc-completed'  => 95,
				'wc-processing' => 5,
			),
			'min_items'  => 1,
			'max_items'  => 4,
			'min_qty'    => 1,
			'max_qty'    => 3,
			'batch_size' => 10,
		);
	}

	/**
	 * AJAX handler that generates orders in batches.
	 *
	 * @author Hossein <hi@hossein.uk>
	 * @return void
	 */
	public function ajax_generate() {
		// Verify the request nonce before doing any work.
		check_ajax_referer( self::NONCE_ACTION, 'nonce' );

		// Restrict generation to users who can manage WooCommerce.
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_send_json_error(
				array( 'message' => esc_html__( 'Unauthorized.', 'wc-fog' ) ),
				403
			);
		}

		// Read the posted settings payload.
		$raw = isset( $_POST['settings'] ) ? wp_unslash( $_POST['settings'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized

		// Reject non-array payloads early.
		if ( ! is_array( $raw ) ) {
			wp_send_json_error(
				array( 'message' => esc_html__( 'Invalid settings.', 'wc-fog' ) )
			);
		}

		// Sanitize every setting value before use or storage.
		$settings = $this->sanitize_settings( $raw );

		// Persist settings so the form stays filled on the next visit.
		update_option( self::OPTION_KEY, $settings );

		// Resolve batch size for this AJAX request.
		$batch_size = max( 1, (int) ( isset( $raw['batch_size'] ) ? $raw['batch_size'] : 10 ) );

		// Resolve the zero-based batch index from the top-level AJAX field.
		$batch_index = isset( $_POST['batch_index'] ) ? absint( wp_unslash( $_POST['batch_index'] ) ) : 0;

		// Total orders requested for the full run.
		$total = (int) $settings['count'];

		// Calculate how many orders have already been generated.
		$offset = $batch_index * $batch_size;

		// Calculate how many orders remain after previous batches.
		$remaining = $total - $offset;

		// Cap this batch so we never exceed the requested total.
		$this_batch = min( $batch_size, $remaining );

		// Nothing left to generate, report completion.
		if ( $this_batch <= 0 ) {
			wp_send_json_success(
				array(
					'done'    => true,
					'message' => esc_html__( 'All orders generated.', 'wc-fog' ),
				)
			);
		}

		// Clone settings and override count for the current batch only.
		$batch_settings          = $settings;
		$batch_settings['count'] = $this_batch;

		// Convert WooCommerce status keys (wc-completed) into bare status slugs.
		$clean_statuses = array();
		foreach ( $settings['statuses'] as $status => $weight ) {
			$clean                    = str_replace( 'wc-', '', $status );
			$clean_statuses[ $clean ] = (int) $weight;
		}
		$batch_settings['statuses'] = $clean_statuses;

		// Run the generator for this batch.
		$generator = new FOG_Generator( $batch_settings );
		$log       = $generator->generate();

		// Separate successful creations from failures.
		$successes = array_filter(
			$log,
			function ( $entry ) {
				return isset( $entry['type'] ) && 'success' === $entry['type'];
			}
		);
		$errors = array_filter(
			$log,
			function ( $entry ) {
				return isset( $entry['type'] ) && 'error' === $entry['type'];
			}
		);

		// Store generated order IDs so they can be deleted later.
		if ( ! empty( $successes ) ) {
			$ids = get_transient( 'fog_generated_ids' );
			if ( ! is_array( $ids ) ) {
				$ids = array();
			}
			foreach ( $successes as $entry ) {
				if ( ! empty( $entry['order_id'] ) ) {
					$ids[] = absint( $entry['order_id'] );
				}
			}
			set_transient( 'fog_generated_ids', $ids, DAY_IN_SECONDS * 30 );
		}

		// Compute progress for the client UI.
		$next_offset = $offset + $this_batch;
		$is_done     = $next_offset >= $total;

		// Collect human-readable error messages for the progress panel.
		$error_messages = array_values(
			array_map(
				function ( $entry ) {
					return isset( $entry['message'] ) ? $entry['message'] : '';
				},
				$errors
			)
		);

		// Send batch progress back to JavaScript.
		wp_send_json_success(
			array(
				'done'           => $is_done,
				'batch_index'    => $batch_index,
				'generated'      => count( $successes ),
				'errors'         => count( $errors ),
				'error_messages' => $error_messages,
				'total_so_far'   => $next_offset,
				'total'          => $total,
				'percent'        => min( 100, (int) round( ( $next_offset / max( 1, $total ) ) * 100 ) ),
			)
		);
	}

	/**
	 * AJAX handler that deletes orders created by this plugin.
	 *
	 * @author Hossein <hi@hossein.uk>
	 * @return void
	 */
	public function ajax_delete_generated() {
		// Verify the request nonce before deleting anything.
		check_ajax_referer( self::NONCE_ACTION, 'nonce' );

		// Restrict deletion to users who can manage WooCommerce.
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_send_json_error(
				array( 'message' => esc_html__( 'Unauthorized.', 'wc-fog' ) ),
				403
			);
		}

		// Load tracked generated order IDs from the transient.
		$ids     = get_transient( 'fog_generated_ids' );
		$deleted = 0;

		// Delete each tracked order permanently when it still exists.
		if ( is_array( $ids ) && ! empty( $ids ) ) {
			foreach ( $ids as $order_id ) {
				$order = wc_get_order( absint( $order_id ) );
				if ( $order ) {
					$order->delete( true );
					$deleted++;
				}
			}
			// Clear the tracking list after deletion.
			delete_transient( 'fog_generated_ids' );
		}

		// Report how many orders were removed.
		wp_send_json_success(
			array(
				'deleted' => $deleted,
				'message' => sprintf(
					/* translators: %d: number of deleted orders */
					esc_html__( '%d generated orders deleted.', 'wc-fog' ),
					$deleted
				),
			)
		);
	}

	/**
	 * Sanitize generator settings received from POST data.
	 *
	 * @author Hossein <hi@hossein.uk>
	 * @param array $raw Raw settings from the AJAX request.
	 * @return array Sanitized settings.
	 */
	private function sanitize_settings( $raw ) {
		// Build a clean status distribution map.
		$statuses = array();

		if ( ! empty( $raw['statuses'] ) && is_array( $raw['statuses'] ) ) {
			foreach ( $raw['statuses'] as $status => $pct ) {
				$clean_status               = sanitize_key( $status );
				$statuses[ $clean_status ] = max( 0, min( 100, (int) $pct ) );
			}
		}

		// Fall back to completed when no statuses were provided.
		if ( empty( $statuses ) ) {
			$statuses = array( 'wc-completed' => 100 );
		}

		// Return fully sanitized settings with safe bounds.
		return array(
			'count'      => max( 1, min( 10000, (int) ( isset( $raw['count'] ) ? $raw['count'] : 10 ) ) ),
			'date_from'  => sanitize_text_field( isset( $raw['date_from'] ) ? $raw['date_from'] : gmdate( 'Y-m-d', strtotime( '-30 days' ) ) ),
			'date_to'    => sanitize_text_field( isset( $raw['date_to'] ) ? $raw['date_to'] : gmdate( 'Y-m-d' ) ),
			'statuses'   => $statuses,
			'min_items'  => max( 1, (int) ( isset( $raw['min_items'] ) ? $raw['min_items'] : 1 ) ),
			'max_items'  => max( 1, (int) ( isset( $raw['max_items'] ) ? $raw['max_items'] : 4 ) ),
			'min_qty'    => max( 1, (int) ( isset( $raw['min_qty'] ) ? $raw['min_qty'] : 1 ) ),
			'max_qty'    => max( 1, (int) ( isset( $raw['max_qty'] ) ? $raw['max_qty'] : 3 ) ),
			'batch_size' => max( 1, min( 100, (int) ( isset( $raw['batch_size'] ) ? $raw['batch_size'] : 10 ) ) ),
		);
	}
}
