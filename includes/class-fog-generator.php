<?php
/**
 * Core WooCommerce order generation logic.
 *
 * @package WC_Fake_Order_Generator
 * @author  Hossein <hi@hossein.uk>
 */

// Prevent direct file access.
defined( 'ABSPATH' ) || exit;

/**
 * Class FOG_Generator
 *
 * Creates realistic fake WooCommerce orders for development testing.
 *
 * @author Hossein <hi@hossein.uk>
 */
class FOG_Generator {

	/**
	 * Generation settings for the current run.
	 *
	 * @var array
	 */
	private $settings;

	/**
	 * Log of success and error entries.
	 *
	 * @var array
	 */
	private $log = array();

	/**
	 * Temporarily suspended WordPress hooks.
	 *
	 * @var array
	 */
	private $suspended_hooks = array();

	/**
	 * Constructor.
	 *
	 * @author Hossein <hi@hossein.uk>
	 * @param array $settings Generation settings.
	 */
	public function __construct( array $settings ) {
        $this->settings = wp_parse_args( $settings, [
            'count'     => 10,
            'date_from' => date( 'Y-m-d', strtotime( '-30 days' ) ),
            'date_to'   => date( 'Y-m-d' ),
            'statuses'  => [ 'completed' => 95, 'processing' => 5 ],
            'min_items' => 1,
            'max_items' => 4,
            'min_qty'   => 1,
            'max_qty'   => 3,
        ] );
    }

    /**
     * Run the generator.
     *
     * @param callable|null $progress_callback
     * @return array
     * @author Hossein <hi@hossein.uk>
     */
    public function generate( $progress_callback = null ) {
        $count    = (int) $this->settings['count'];
        $products = $this->get_available_products();

        if ( empty( $products ) ) {
            $this->log[] = [
                'type'    => 'error',
                'message' => 'No products found in the store. Please add products first.',
            ];
            return $this->log;
        }

        $from_ts = strtotime( $this->settings['date_from'] . ' 00:00:00' );
        $to_ts   = strtotime( $this->settings['date_to'] . ' 23:59:59' );

        if ( $from_ts === false || $to_ts === false ) {
            $this->log[] = [
                'type'    => 'error',
                'message' => 'Invalid date format provided.',
            ];
            return $this->log;
        }

        if ( $from_ts > $to_ts ) {
            $this->log[] = [
                'type'    => 'error',
                'message' => 'Date range is invalid: "From" date is after "To" date.',
            ];
            return $this->log;
        }

        for ( $i = 1; $i <= $count; $i++ ) {
            try {
                $order_id = $this->create_single_order( $products, $from_ts, $to_ts );
                $this->log[] = [
                    'type'     => 'success',
                    'message'  => "Order #{$order_id} created successfully.",
                    'order_id' => $order_id,
                ];
            } catch ( Exception $e ) {
                $this->log[] = [
                    'type'    => 'error',
                    'message' => 'Failed to create order: ' . $e->getMessage(),
                ];
            }

            if ( $progress_callback ) {
                call_user_func( $progress_callback, $i, $count );
            }

            if ( $i % 50 === 0 ) {
                usleep( 100000 );
            }
        }

        return $this->log;
    }

    /**
     * Create a single realistic order.
     *
     * @param array $products
     * @param int   $from_ts
     * @param int   $to_ts
     * @return int  Order ID
     * @throws Exception
     * @author Hossein <hi@hossein.uk>
     */
    private function create_single_order( array $products, $from_ts, $to_ts ) {

        // ── Customer Data ──
        $first_names = FOG_Data_Provider::get_first_names();
        $last_names  = FOG_Data_Provider::get_last_names();
        $first_name  = $first_names[ array_rand( $first_names ) ];
        $last_name   = $last_names[ array_rand( $last_names ) ];
        $email       = FOG_Data_Provider::generate_email( $first_name, $last_name );
        $phone       = FOG_Data_Provider::generate_phone();
        $address     = FOG_Data_Provider::generate_address();

        $ship_address = ( mt_rand( 1, 10 ) <= 8 )
            ? $address
            : FOG_Data_Provider::generate_address();

        // ── Random Timestamp Within Range ──
        $order_timestamp = mt_rand( $from_ts, $to_ts );

        // ── Status ──
        $status = FOG_Data_Provider::weighted_random( $this->settings['statuses'] );

        // ── Payment Method ──
        $payment_methods = [
            'stripe' => [ 'title' => 'Credit Card (Stripe)',   'weight' => 50 ],
            'paypal' => [ 'title' => 'PayPal',                  'weight' => 30 ],
            'bacs'   => [ 'title' => 'Direct Bank Transfer',    'weight' => 5  ],
            'cheque' => [ 'title' => 'Check Payment',           'weight' => 3  ],
            'cod'    => [ 'title' => 'Cash on Delivery',        'weight' => 7  ],
            'square' => [ 'title' => 'Credit Card (Square)',    'weight' => 5  ],
        ];

        $pm_weights = [];
        foreach ( $payment_methods as $key => $data ) {
            $pm_weights[ $key ] = $data['weight'];
        }
        $pm_id    = FOG_Data_Provider::weighted_random( $pm_weights );
        $pm_title = $payment_methods[ $pm_id ]['title'];

        // ── Shipping Method ──
        $shipping_options = [
            [ 'id' => 'flat_rate:1',     'title' => 'Standard Shipping',  'cost' => (float) mt_rand( 0, 899 ) / 100,     'weight' => 40 ],
            [ 'id' => 'free_shipping:1', 'title' => 'Free Shipping',      'cost' => 0.00,                                 'weight' => 35 ],
            [ 'id' => 'flat_rate:2',     'title' => 'Express Shipping',   'cost' => (float) mt_rand( 999, 1999 ) / 100,  'weight' => 15 ],
            [ 'id' => 'flat_rate:3',     'title' => 'Overnight Shipping', 'cost' => (float) mt_rand( 1999, 3999 ) / 100, 'weight' => 10 ],
        ];

        $sm_weights = [];
        foreach ( $shipping_options as $sm ) {
            $sm_weights[ $sm['id'] ] = $sm['weight'];
        }
        $sm_id       = FOG_Data_Provider::weighted_random( $sm_weights );
        $sm_selected = null;
        foreach ( $shipping_options as $sm ) {
            if ( $sm['id'] === $sm_id ) {
                $sm_selected = $sm;
                break;
            }
        }

        // ── Create Order Object ──
        $order = wc_create_order( [
            'status'       => 'pending',
            'customer_id'  => 0,
            'created_via'  => 'fog_generator',
        ] );

        if ( is_wp_error( $order ) ) {
            throw new Exception( $order->get_error_message() );
        }

        // ── Force Dates Immediately ──
        $this->force_order_dates( $order, $order_timestamp, $status );

        // ── Billing Address ──
        $order->set_billing_first_name( $first_name );
        $order->set_billing_last_name( $last_name );
        $order->set_billing_email( $email );
        $order->set_billing_phone( $phone );
        $order->set_billing_address_1( $address['address_1'] );
        $order->set_billing_address_2( '' );
        $order->set_billing_city( $address['city'] );
        $order->set_billing_state( $address['state'] );
        $order->set_billing_postcode( $address['postcode'] );
        $order->set_billing_country( $address['country'] );
        $order->set_billing_company( '' );

        // ── Shipping Address ──
        $order->set_shipping_first_name( $first_name );
        $order->set_shipping_last_name( $last_name );
        $order->set_shipping_address_1( $ship_address['address_1'] );
        $order->set_shipping_address_2( '' );
        $order->set_shipping_city( $ship_address['city'] );
        $order->set_shipping_state( $ship_address['state'] );
        $order->set_shipping_postcode( $ship_address['postcode'] );
        $order->set_shipping_country( $ship_address['country'] );
        $order->set_shipping_company( '' );

        // ── Payment ──
        $order->set_payment_method( $pm_id );
        $order->set_payment_method_title( $pm_title );

        // ── Add Products ──
        $num_items    = mt_rand(
            max( 1, (int) $this->settings['min_items'] ),
            max( 1, (int) $this->settings['max_items'] )
        );
        $product_pool = $products;
        shuffle( $product_pool );
        $num_items = min( $num_items, count( $product_pool ) );

        for ( $p = 0; $p < $num_items; $p++ ) {
            $product = wc_get_product( $product_pool[ $p ]['id'] );
            if ( ! $product || ! $product->is_purchasable() ) {
                continue;
            }

            $quantity = mt_rand(
                max( 1, (int) $this->settings['min_qty'] ),
                max( 1, (int) $this->settings['max_qty'] )
            );

            if ( $product->is_type( 'variation' ) ) {
                $args = [ 'variation' => $product->get_variation_attributes() ];
            } else {
                $args = [];
            }

            $order->add_product( $product, $quantity, $args );
        }

        // ── Shipping Line Item ──
        if ( $sm_selected ) {
            $shipping_item = new WC_Order_Item_Shipping();
            $shipping_item->set_method_title( $sm_selected['title'] );
            $shipping_item->set_method_id( $sm_selected['id'] );
            $shipping_item->set_total( $sm_selected['cost'] );
            $order->add_item( $shipping_item );
        }

        // ── Customer Note ──
        $notes = FOG_Data_Provider::get_order_notes();
        $note  = $notes[ array_rand( $notes ) ];
        if ( ! empty( $note ) ) {
            $order->set_customer_note( $note );
        }

        // ── Meta ──
        $order->set_customer_ip_address( $this->generate_fake_ip() );
        $order->set_customer_user_agent( $this->generate_fake_user_agent() );

        // ── Transaction ID ──
        $paid_statuses = [ 'completed', 'processing', 'refunded', 'on-hold' ];
        if ( in_array( $status, $paid_statuses, true ) ) {
            $order->set_transaction_id( $this->generate_transaction_id( $pm_id ) );
        }

        // ── Force Dates Again Before Totals ──
        $this->force_order_dates( $order, $order_timestamp, $status );

        // ── Calculate Totals ──
        $order->calculate_totals();

        // ── Force Dates Again After Totals ──
        $this->force_order_dates( $order, $order_timestamp, $status );

        // ── Set Status ──
        $order->set_status( $status );

        // ── Force Dates Again After Status ──
        $this->force_order_dates( $order, $order_timestamp, $status );

        // ── Suspend WC Hooks & Save ──
        $this->suspend_date_hooks();
        $order->save();
        $this->restore_date_hooks();

        $order_id = $order->get_id();

        // ── Direct DB Fix ──
        $this->fix_dates_in_db( $order_id, $order_timestamp, $status );

        // ── Clear Cache ──
        $this->clear_order_cache( $order_id );

        // ── Verify & Re-fix If Needed ──
        $this->verify_and_refix( $order_id, $order_timestamp, $status );

        return $order_id;
    }

    /**
     * Force all date properties on the WC_Order object.
     *
     * @param WC_Order $order
     * @param int      $timestamp
     * @param string   $status
     * @author Hossein <hi@hossein.uk>
     */
    private function force_order_dates( $order, $timestamp, $status ) {
        $order->set_date_created( $timestamp );
        $order->set_date_modified( $timestamp );

        $paid_statuses = [ 'completed', 'processing', 'refunded', 'on-hold' ];
        if ( in_array( $status, $paid_statuses, true ) ) {
            $order->set_date_paid( $timestamp + mt_rand( 30, 300 ) );
        }

        if ( $status === 'completed' ) {
            $completed_offset = mt_rand( DAY_IN_SECONDS, DAY_IN_SECONDS * 7 );
            $completed_ts     = min( $timestamp + $completed_offset, time() );
            $order->set_date_completed( $completed_ts );
        }
    }

    /**
     * Fix order dates directly in the database.
     *
     * @param int    $order_id
     * @param int    $timestamp
     * @param string $status
     * @author Hossein <hi@hossein.uk>
     */
    private function fix_dates_in_db( $order_id, $timestamp, $status ) {
        global $wpdb;

        $local_date = date( 'Y-m-d H:i:s', $timestamp );
        $gmt_date   = gmdate( 'Y-m-d H:i:s', $timestamp );
        $mod_ts     = $timestamp + mt_rand( 10, 600 );
        $mod_local  = date( 'Y-m-d H:i:s', $mod_ts );
        $mod_gmt    = gmdate( 'Y-m-d H:i:s', $mod_ts );

        $paid_statuses = [ 'completed', 'processing', 'refunded', 'on-hold' ];

        if ( $this->is_hpos_enabled() ) {

            // ── HPOS: wc_orders table ──
            $data   = [
                'date_created_gmt' => $gmt_date,
                'date_updated_gmt' => $mod_gmt,
            ];
            $format = [ '%s', '%s' ];

            if ( in_array( $status, $paid_statuses, true ) ) {
                $data['date_paid_gmt'] = gmdate( 'Y-m-d H:i:s', $timestamp + mt_rand( 30, 300 ) );
                $format[]              = '%s';
            }

            if ( $status === 'completed' ) {
                $comp_ts                     = min( $timestamp + mt_rand( DAY_IN_SECONDS, DAY_IN_SECONDS * 7 ), time() );
                $data['date_completed_gmt']  = gmdate( 'Y-m-d H:i:s', $comp_ts );
                $format[]                    = '%s';
            }

            $wpdb->update(
                $wpdb->prefix . 'wc_orders',
                $data,
                [ 'id' => $order_id ],
                $format,
                [ '%d' ]
            );

        } else {

            // ── Legacy: wp_posts table ──
            $wpdb->update(
                $wpdb->posts,
                [
                    'post_date'         => $local_date,
                    'post_date_gmt'     => $gmt_date,
                    'post_modified'     => $mod_local,
                    'post_modified_gmt' => $mod_gmt,
                ],
                [ 'ID' => $order_id ],
                [ '%s', '%s', '%s', '%s' ],
                [ '%d' ]
            );

            // Fix postmeta dates
            if ( in_array( $status, $paid_statuses, true ) ) {
                $paid_ts = $timestamp + mt_rand( 30, 300 );
                $this->update_order_postmeta( $order_id, '_date_paid', $paid_ts );
            }

            if ( $status === 'completed' ) {
                $comp_ts = min( $timestamp + mt_rand( DAY_IN_SECONDS, DAY_IN_SECONDS * 7 ), time() );
                $this->update_order_postmeta( $order_id, '_date_completed', $comp_ts );
            }

            // Also update _date_created postmeta if it exists
            $this->update_order_postmeta( $order_id, '_date_created', $timestamp );
        }
    }

    /**
     * Verify order date is correct after save, re-fix if not.
     *
     * @param int    $order_id
     * @param int    $timestamp
     * @param string $status
     * @author Hossein <hi@hossein.uk>
     */
    private function verify_and_refix( $order_id, $timestamp, $status ) {
        $this->clear_order_cache( $order_id );

        $order = wc_get_order( $order_id );
        if ( ! $order ) {
            return;
        }

        $created = $order->get_date_created();
        if ( ! $created ) {
            $this->fix_dates_in_db( $order_id, $timestamp, $status );
            return;
        }

        $stored_ts = $created->getTimestamp();

        // Allow 60-second tolerance
        if ( abs( $stored_ts - $timestamp ) > 60 ) {
            // Date still wrong – force via object and re-save
            $this->force_order_dates( $order, $timestamp, $status );
            $this->suspend_date_hooks();
            $order->save();
            $this->restore_date_hooks();

            // Final DB fix
            $this->fix_dates_in_db( $order_id, $timestamp, $status );
            $this->clear_order_cache( $order_id );
        }
    }

    /**
     * Suspend WC hooks that reset order dates.
     * @author Hossein <hi@hossein.uk>
     */
    private function suspend_date_hooks() {
        global $wp_filter;

        $hooks_to_suspend = [
            'woocommerce_new_order',
            'woocommerce_update_order',
            'woocommerce_before_order_object_save',
            'woocommerce_after_order_object_save',
        ];

        foreach ( $hooks_to_suspend as $hook ) {
            if ( isset( $wp_filter[ $hook ] ) ) {
                $this->suspended_hooks[ $hook ] = $wp_filter[ $hook ];
                unset( $wp_filter[ $hook ] );
            }
        }
    }

    /**
     * Restore previously suspended hooks.
     * @author Hossein <hi@hossein.uk>
     */
    private function restore_date_hooks() {
        global $wp_filter;

        foreach ( $this->suspended_hooks as $hook => $callbacks ) {
            $wp_filter[ $hook ] = $callbacks;
        }
        $this->suspended_hooks = [];
    }

    /**
     * Update or insert order postmeta value.
     *
     * @param int    $order_id
     * @param string $key
     * @param mixed  $value
     * @author Hossein <hi@hossein.uk>
     */
    private function update_order_postmeta( $order_id, $key, $value ) {
        global $wpdb;

        $exists = $wpdb->get_var( $wpdb->prepare(
            "SELECT meta_id FROM {$wpdb->postmeta}
             WHERE post_id = %d AND meta_key = %s
             LIMIT 1",
            $order_id,
            $key
        ) );

        if ( $exists ) {
            $wpdb->update(
                $wpdb->postmeta,
                [ 'meta_value' => $value ],
                [ 'post_id' => $order_id, 'meta_key' => $key ],
                [ '%s' ],
                [ '%d', '%s' ]
            );
        } else {
            $wpdb->insert(
                $wpdb->postmeta,
                [
                    'post_id'    => $order_id,
                    'meta_key'   => $key,
                    'meta_value' => $value,
                ],
                [ '%d', '%s', '%s' ]
            );
        }
    }

    /**
     * Clear all WooCommerce caches for an order.
     *
     * @param int $order_id
     * @author Hossein <hi@hossein.uk>
     */
    private function clear_order_cache( $order_id ) {
        // Standard WP cache
        wp_cache_delete( $order_id, 'posts' );
        wp_cache_delete( $order_id, 'post_meta' );
        clean_post_cache( $order_id );

        // WC cache group
        WC_Cache_Helper::invalidate_cache_group( 'orders' );

        // WC order items cache
        $prefix    = WC_Cache_Helper::get_cache_prefix( 'orders' );
        $cache_key = $prefix . 'order-items-' . $order_id;
        wp_cache_delete( $cache_key, 'orders' );

        // Try HPOS order cache if available
        if ( function_exists( 'wc_get_container' ) ) {
            try {
                $cache_class = '\Automattic\WooCommerce\Caching\OrderCache';
                if ( class_exists( $cache_class ) ) {
                    $cache = wc_get_container()->get( $cache_class );
                    if ( method_exists( $cache, 'remove' ) ) {
                        $cache->remove( $order_id );
                    }
                }
            } catch ( Exception $e ) {
                // Silently ignore
            }
        }
    }

    /**
     * Check if HPOS (High Performance Order Storage) is enabled.
     *
     * @return bool
     * @author Hossein <hi@hossein.uk>
     */
    private function is_hpos_enabled() {
        if ( class_exists( '\Automattic\WooCommerce\Utilities\OrderUtil' ) ) {
            return \Automattic\WooCommerce\Utilities\OrderUtil::custom_orders_table_usage_is_enabled();
        }
        return false;
    }

    /**
     * Get all purchasable products, expanding variables to variations.
     *
     * @return array
     * @author Hossein <hi@hossein.uk>
     */
    private function get_available_products() {
        $products = [];

        $query = new WP_Query( [
            'post_type'      => 'product',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'fields'         => 'ids',
        ] );

        foreach ( $query->posts as $product_id ) {
            $product = wc_get_product( $product_id );
            if ( ! $product ) {
                continue;
            }

            if ( $product->is_type( 'variable' ) ) {
                $variation_ids = $product->get_children();
                foreach ( $variation_ids as $variation_id ) {
                    $variation = wc_get_product( $variation_id );
                    if ( $variation
                        && $variation->is_purchasable()
                        && $variation->is_in_stock()
                    ) {
                        $products[] = [
                            'id'   => $variation_id,
                            'type' => 'variation',
                        ];
                    }
                }
            } elseif (
                $product->is_purchasable()
                && $product->is_in_stock()
                && ! in_array( $product->get_type(), [ 'grouped', 'external' ], true )
            ) {
                $products[] = [
                    'id'   => $product_id,
                    'type' => $product->get_type(),
                ];
            }
        }

        return $products;
    }

    /**
     * Generate a fake US IPv4 address.
     *
     * @return string
     * @author Hossein <hi@hossein.uk>
     */
    private function generate_fake_ip() {
        $first_octets = [ 24, 50, 67, 68, 70, 71, 72, 73, 75, 96, 97, 98, 99, 107, 108 ];
        return $first_octets[ array_rand( $first_octets ) ]
            . '.' . mt_rand( 0, 255 )
            . '.' . mt_rand( 0, 255 )
            . '.' . mt_rand( 1, 254 );
    }

    /**
     * Generate a realistic browser user agent string.
     *
     * @return string
     * @author Hossein <hi@hossein.uk>
     */
    private function generate_fake_user_agent() {
        $agents = [
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
            'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:120.0) Gecko/20100101 Firefox/120.0',
            'Mozilla/5.0 (Macintosh; Intel Mac OS X 14_1) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.1 Safari/605.1.15',
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36 Edg/120.0.0.0',
            'Mozilla/5.0 (iPhone; CPU iPhone OS 17_1 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.1 Mobile/15E148 Safari/604.1',
            'Mozilla/5.0 (Linux; Android 13; Pixel 7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.6099.43 Mobile Safari/537.36',
            'Mozilla/5.0 (iPad; CPU OS 17_1 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.1 Mobile/15E148 Safari/604.1',
        ];
        return $agents[ array_rand( $agents ) ];
    }

    /**
     * Generate a realistic transaction ID based on payment method.
     *
     * @param string $pm_id
     * @return string
     * @author Hossein <hi@hossein.uk>
     */
    private function generate_transaction_id( $pm_id ) {
        switch ( $pm_id ) {
            case 'stripe':
                return 'ch_' . $this->random_string( 24 );

            case 'paypal':
                return strtoupper(
                    $this->random_string( 17, '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ' )
                );

            case 'square':
                return implode( '-', [
                    $this->random_string( 8,  '0123456789abcdef' ),
                    $this->random_string( 4,  '0123456789abcdef' ),
                    $this->random_string( 4,  '0123456789abcdef' ),
                    $this->random_string( 4,  '0123456789abcdef' ),
                    $this->random_string( 12, '0123456789abcdef' ),
                ] );

            default:
                return $this->random_string( 20 );
        }
    }

    /**
     * Generate a random alphanumeric string.
     *
     * @param int    $length
     * @param string $chars
     * @return string
     * @author Hossein <hi@hossein.uk>
     */
    private function random_string( $length, $chars = 'abcdefghijklmnopqrstuvwxyz0123456789' ) {
        $result = '';
        $max    = strlen( $chars ) - 1;
        for ( $i = 0; $i < $length; $i++ ) {
            $result .= $chars[ mt_rand( 0, $max ) ];
        }
        return $result;
    }
}