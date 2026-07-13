<?php
/**
 * Admin UI template for the Fake Order Generator.
 *
 * @package WC_Fake_Order_Generator
 * @author  Hossein <hi@hossein.uk>
 */

// Prevent direct file access.
defined( 'ABSPATH' ) || exit;
?>

<div class="wrap fog-wrap">

	<h1 class="fog-title">
		<span class="dashicons dashicons-cart"></span>
		<?php esc_html_e( 'Fake Order Generator', 'wc-fog' ); ?>
		<span class="fog-version">v<?php echo esc_html( WC_FOG_VERSION ); ?></span>
	</h1>

	<div class="fog-notice fog-notice-warning">
		<span class="dashicons dashicons-warning"></span>
		<div>
			<strong><?php esc_html_e( 'Development / testing use only.', 'wc-fog' ); ?></strong>
			<?php esc_html_e( 'This plugin generates fake WooCommerce orders for local and staging environments. Do not use it on production sites. The author is not responsible for any misuse or abuse by third parties.', 'wc-fog' ); ?>
		</div>
	</div>

    <div class="fog-layout">

        <!-- ===== MAIN FORM ===== -->
        <div class="fog-card fog-main-card">

            <div class="fog-card-header">
                <h2><?php esc_html_e( 'Generator Settings', 'wc-fog' ); ?></h2>
            </div>

            <form id="fog-form" class="fog-form">
                <?php wp_nonce_field( FOG_Admin::NONCE_ACTION, '_fog_nonce' ); ?>

                <!-- ── Order Count ── -->
                <div class="fog-section">
                    <h3 class="fog-section-title">
                        <span class="dashicons dashicons-list-view"></span>
                        <?php esc_html_e( 'Order Volume', 'wc-fog' ); ?>
                    </h3>

                    <div class="fog-field-row">
                        <div class="fog-field">
                            <label for="fog-count">
                                <?php esc_html_e( 'Number of Orders', 'wc-fog' ); ?>
                            </label>
                            <input
                                type="number"
                                id="fog-count"
                                name="count"
                                value="<?php echo esc_attr( $s['count'] ); ?>"
                                min="1"
                                max="10000"
                                class="fog-input"
                            />
                            <p class="fog-help"><?php esc_html_e( 'How many fake orders to generate (1–10,000).', 'wc-fog' ); ?></p>
                        </div>

                        <div class="fog-field">
                            <label for="fog-batch-size">
                                <?php esc_html_e( 'Batch Size', 'wc-fog' ); ?>
                            </label>
                            <input
                                type="number"
                                id="fog-batch-size"
                                name="batch_size"
                                value="<?php echo esc_attr( $s['batch_size'] ); ?>"
                                min="1"
                                max="100"
                                class="fog-input"
                            />
                            <p class="fog-help"><?php esc_html_e( 'Orders per AJAX batch (lower = safer for slow servers).', 'wc-fog' ); ?></p>
                        </div>
                    </div>
                </div>

                <!-- ── Date Range ── -->
                <div class="fog-section">
                    <h3 class="fog-section-title">
                        <span class="dashicons dashicons-calendar-alt"></span>
                        <?php esc_html_e( 'Date Range', 'wc-fog' ); ?>
                    </h3>

                    <div class="fog-field-row">
                        <div class="fog-field">
                            <label for="fog-date-from">
                                <?php esc_html_e( 'From Date', 'wc-fog' ); ?>
                            </label>
                            <input
                                type="date"
                                id="fog-date-from"
                                name="date_from"
                                value="<?php echo esc_attr( $s['date_from'] ); ?>"
                                class="fog-input"
                            />
                        </div>

                        <div class="fog-field fog-field-center">
                            <span class="fog-arrow">→</span>
                        </div>

                        <div class="fog-field">
                            <label for="fog-date-to">
                                <?php esc_html_e( 'To Date', 'wc-fog' ); ?>
                            </label>
                            <input
                                type="date"
                                id="fog-date-to"
                                name="date_to"
                                value="<?php echo esc_attr( $s['date_to'] ); ?>"
                                max="<?php echo esc_attr( date( 'Y-m-d' ) ); ?>"
                                class="fog-input"
                            />
                        </div>
                    </div>
                    <p class="fog-help"><?php esc_html_e( 'Orders will be randomly distributed within this date range.', 'wc-fog' ); ?></p>
                </div>

                <!-- ── Order Statuses ── -->
                <div class="fog-section">
                    <h3 class="fog-section-title">
                        <span class="dashicons dashicons-tag"></span>
                        <?php esc_html_e( 'Order Statuses & Distribution', 'wc-fog' ); ?>
                    </h3>

                    <p class="fog-help"><?php esc_html_e( 'Set the percentage for each status. Total must equal 100%.', 'wc-fog' ); ?></p>

                    <div id="fog-statuses-container">
                        <?php
                        $saved_statuses = $s['statuses'] ?? [ 'wc-completed' => 95, 'wc-processing' => 5 ];
                        foreach ( $saved_statuses as $status_key => $pct ) :
                            $status_label = $wc_statuses[ $status_key ] ?? ucfirst( str_replace( 'wc-', '', $status_key ) );
                        ?>
                        <div class="fog-status-row">
                            <div class="fog-status-select-wrap">
                                <select name="statuses[key][]" class="fog-status-key fog-select">
                                    <?php foreach ( $wc_statuses as $key => $label ) : ?>
                                        <option value="<?php echo esc_attr( $key ); ?>" <?php selected( $key, $status_key ); ?>>
                                            <?php echo esc_html( $label ); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="fog-status-pct-wrap">
                                <input
                                    type="number"
                                    name="statuses[pct][]"
                                    class="fog-status-pct fog-input fog-pct-input"
                                    value="<?php echo esc_attr( $pct ); ?>"
                                    min="0"
                                    max="100"
                                    step="1"
                                />
                                <span class="fog-pct-symbol">%</span>
                            </div>

                            <div class="fog-status-bar-wrap">
                                <div class="fog-status-bar" style="width: <?php echo esc_attr( $pct ); ?>%"></div>
                            </div>

                            <button type="button" class="fog-btn fog-btn-remove-status" title="<?php esc_attr_e( 'Remove', 'wc-fog' ); ?>">
                                <span class="dashicons dashicons-trash"></span>
                            </button>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="fog-status-footer">
                        <button type="button" id="fog-add-status" class="fog-btn fog-btn-secondary">
                            <span class="dashicons dashicons-plus-alt2"></span>
                            <?php esc_html_e( 'Add Status', 'wc-fog' ); ?>
                        </button>

                        <div class="fog-pct-total-wrap">
                            <?php esc_html_e( 'Total:', 'wc-fog' ); ?>
                            <span id="fog-pct-total" class="fog-pct-total">100</span>%
                            <span id="fog-pct-indicator" class="fog-pct-ok">✓</span>
                        </div>
                    </div>
                </div>

                <!-- ── Products ── -->
                <div class="fog-section">
                    <h3 class="fog-section-title">
                        <span class="dashicons dashicons-products"></span>
                        <?php esc_html_e( 'Product Configuration', 'wc-fog' ); ?>
                    </h3>

                    <div class="fog-field-row">
                        <div class="fog-field">
                            <label for="fog-min-items">
                                <?php esc_html_e( 'Min Line Items per Order', 'wc-fog' ); ?>
                            </label>
                            <input
                                type="number"
                                id="fog-min-items"
                                name="min_items"
                                value="<?php echo esc_attr( $s['min_items'] ); ?>"
                                min="1"
                                max="20"
                                class="fog-input"
                            />
                        </div>

                        <div class="fog-field">
                            <label for="fog-max-items">
                                <?php esc_html_e( 'Max Line Items per Order', 'wc-fog' ); ?>
                            </label>
                            <input
                                type="number"
                                id="fog-max-items"
                                name="max_items"
                                value="<?php echo esc_attr( $s['max_items'] ); ?>"
                                min="1"
                                max="20"
                                class="fog-input"
                            />
                        </div>
                    </div>

                    <div class="fog-field-row">
                        <div class="fog-field">
                            <label for="fog-min-qty">
                                <?php esc_html_e( 'Min Quantity per Item', 'wc-fog' ); ?>
                            </label>
                            <input
                                type="number"
                                id="fog-min-qty"
                                name="min_qty"
                                value="<?php echo esc_attr( $s['min_qty'] ); ?>"
                                min="1"
                                max="100"
                                class="fog-input"
                            />
                        </div>

                        <div class="fog-field">
                            <label for="fog-max-qty">
                                <?php esc_html_e( 'Max Quantity per Item', 'wc-fog' ); ?>
                            </label>
                            <input
                                type="number"
                                id="fog-max-qty"
                                name="max_qty"
                                value="<?php echo esc_attr( $s['max_qty'] ); ?>"
                                min="1"
                                max="100"
                                class="fog-input"
                            />
                        </div>
                    </div>

                    <p class="fog-help">
                        <?php esc_html_e( 'Products are randomly selected from your store\'s published, in-stock products. Variable products will use their actual variations.', 'wc-fog' ); ?>
                    </p>
                </div>

                <!-- ── Actions ── -->
                <div class="fog-actions">
                    <button type="submit" id="fog-generate-btn" class="fog-btn fog-btn-primary fog-btn-large">
                        <span class="dashicons dashicons-update"></span>
                        <?php esc_html_e( 'Generate Orders', 'wc-fog' ); ?>
                    </button>

                    <button type="button" id="fog-delete-btn" class="fog-btn fog-btn-danger fog-btn-large">
                        <span class="dashicons dashicons-trash"></span>
                        <?php esc_html_e( 'Delete Generated Orders', 'wc-fog' ); ?>
                    </button>
                </div>

            </form>
        </div><!-- .fog-main-card -->

        <!-- ===== SIDEBAR / PROGRESS ===== -->
        <div class="fog-sidebar">

            <!-- Progress Card -->
            <div class="fog-card fog-progress-card" id="fog-progress-card" style="display:none;">
                <div class="fog-card-header">
                    <h2><?php esc_html_e( 'Generation Progress', 'wc-fog' ); ?></h2>
                </div>

                <div class="fog-progress-body">
                    <div class="fog-progress-bar-wrap">
                        <div id="fog-progress-bar" class="fog-progress-bar-inner" style="width:0%"></div>
                    </div>

                    <div class="fog-progress-stats">
                        <span id="fog-stat-created">0</span>
                        <?php esc_html_e( 'of', 'wc-fog' ); ?>
                        <span id="fog-stat-total">0</span>
                        <?php esc_html_e( 'orders created', 'wc-fog' ); ?>
                        (<span id="fog-stat-pct">0</span>%)
                    </div>

                    <div id="fog-progress-status" class="fog-progress-status">
                        <?php esc_html_e( 'Initializing...', 'wc-fog' ); ?>
                    </div>

                    <div id="fog-error-list" class="fog-error-list" style="display:none;"></div>
                </div>
            </div>

            <!-- Info Card -->
            <div class="fog-card fog-info-card">
                <div class="fog-card-header">
                    <h2><?php esc_html_e( 'Quick Guide', 'wc-fog' ); ?></h2>
                </div>

                <div class="fog-info-body">
                    <ul class="fog-info-list">
                        <li>
                            <span class="dashicons dashicons-yes-alt fog-icon-green"></span>
                            <?php esc_html_e( 'Orders use real American names, addresses, and phone numbers.', 'wc-fog' ); ?>
                        </li>
                        <li>
                            <span class="dashicons dashicons-yes-alt fog-icon-green"></span>
                            <?php esc_html_e( 'Variable products automatically use a random variation.', 'wc-fog' ); ?>
                        </li>
                        <li>
                            <span class="dashicons dashicons-yes-alt fog-icon-green"></span>
                            <?php esc_html_e( 'Payment methods, shipping methods, and transaction IDs are realistic.', 'wc-fog' ); ?>
                        </li>
                        <li>
                            <span class="dashicons dashicons-yes-alt fog-icon-green"></span>
                            <?php esc_html_e( 'Orders are distributed randomly within your date range.', 'wc-fog' ); ?>
                        </li>
                        <li>
                            <span class="dashicons dashicons-yes-alt fog-icon-green"></span>
                            <?php esc_html_e( '"Delete Generated Orders" only removes orders created by this plugin.', 'wc-fog' ); ?>
                        </li>
                        <li>
                            <span class="dashicons dashicons-warning fog-icon-yellow"></span>
                            <?php esc_html_e( 'Use batches of 10–25 on slow/shared hosting.', 'wc-fog' ); ?>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Stats Card -->
            <div class="fog-card fog-stats-card">
                <div class="fog-card-header">
                    <h2><?php esc_html_e( 'Store Stats', 'wc-fog' ); ?></h2>
                </div>
                <div class="fog-info-body">
                    <?php
                    $product_count = wp_count_posts( 'product' )->publish ?? 0;
                    $gen_ids       = get_transient( 'fog_generated_ids' );
                    $gen_count     = is_array( $gen_ids ) ? count( $gen_ids ) : 0;
                    ?>
                    <div class="fog-stat-row">
                        <span><?php esc_html_e( 'Published Products:', 'wc-fog' ); ?></span>
                        <strong><?php echo esc_html( $product_count ); ?></strong>
                    </div>
                    <div class="fog-stat-row">
                        <span><?php esc_html_e( 'Generated Orders (tracked):', 'wc-fog' ); ?></span>
                        <strong id="fog-gen-count"><?php echo esc_html( $gen_count ); ?></strong>
                    </div>
                </div>
            </div>

        </div><!-- .fog-sidebar -->

    </div><!-- .fog-layout -->

</div><!-- .fog-wrap -->

<!-- Status Row Template (hidden) -->
<template id="fog-status-row-tpl">
    <div class="fog-status-row">
        <div class="fog-status-select-wrap">
            <select name="statuses[key][]" class="fog-status-key fog-select">
                <?php foreach ( $wc_statuses as $key => $label ) : ?>
                    <option value="<?php echo esc_attr( $key ); ?>">
                        <?php echo esc_html( $label ); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="fog-status-pct-wrap">
            <input
                type="number"
                name="statuses[pct][]"
                class="fog-status-pct fog-input fog-pct-input"
                value="0"
                min="0"
                max="100"
                step="1"
            />
            <span class="fog-pct-symbol">%</span>
        </div>
        <div class="fog-status-bar-wrap">
            <div class="fog-status-bar" style="width:0%"></div>
        </div>
        <button type="button" class="fog-btn fog-btn-remove-status" title="Remove">
            <span class="dashicons dashicons-trash"></span>
        </button>
    </div>
</template>