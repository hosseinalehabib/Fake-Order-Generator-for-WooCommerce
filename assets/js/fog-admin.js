/**
 * Admin UI scripts for WC Fake Order Generator.
 *
 * Handles status row UI, batched AJAX generation, and delete actions.
 *
 * @author Hossein <hi@hossein.uk>
 * @package WC_Fake_Order_Generator
 */

/* global jQuery, FOG_DATA */

(function ($) {
    'use strict';

    /**
     * Whether a generation run is currently in progress.
     *
     * @type {boolean}
     */
    let isGenerating = false;

    /**
     * Total number of orders requested for the current run.
     *
     * @type {number}
     */
    let totalOrders = 0;

    /**
     * Number of orders created per AJAX batch.
     *
     * @type {number}
     */
    let batchSize = 10;

    /**
     * Successful order count accumulated across batches.
     *
     * @type {number}
     */
    let createdSoFar = 0;

    /**
     * Error count accumulated across batches.
     *
     * @type {number}
     */
    let totalErrors = 0;

    /**
     * Boot UI handlers when the DOM is ready.
     *
     * @author Hossein <hi@hossein.uk>
     * @returns {void}
     */
    $(function () {
        // Wire status percentage and remove handlers.
        initStatusRows();
        // Wire the "Add Status" button.
        initStatusAdd();
        // Wire the generate form submit handler.
        initForm();
        // Wire the delete generated orders button.
        initDeleteBtn();
        // Refresh the percentage total indicator on load.
        updatePctTotal();
    });

    /* ════════════════════════════════════════
       STATUS ROW LOGIC
    ════════════════════════════════════════ */

    /**
     * Bind events for existing and future status rows.
     *
     * @author Hossein <hi@hossein.uk>
     * @returns {void}
     */
    function initStatusRows() {
        // Update bar width and total when a percentage changes.
        $(document).on('change keyup', '.fog-pct-input', function () {
            updateBar($(this));
            updatePctTotal();
        });

        // Remove a status row when trash is clicked (keep at least one).
        $(document).on('click', '.fog-btn-remove-status', function () {
            const $container = $('#fog-statuses-container');
            if ($container.find('.fog-status-row').length > 1) {
                $(this).closest('.fog-status-row').remove();
                updatePctTotal();
            } else {
                alert('You must have at least one status.');
            }
        });

        // Initialize bar widths for rows rendered by PHP.
        $('.fog-pct-input').each(function () {
            updateBar($(this));
        });
    }

    /**
     * Clone the hidden status row template into the form.
     *
     * @author Hossein <hi@hossein.uk>
     * @returns {void}
     */
    function initStatusAdd() {
        $('#fog-add-status').on('click', function () {
            const tpl = document.getElementById('fog-status-row-tpl');
            const node = tpl.content.cloneNode(true);
            $('#fog-statuses-container').append(node);
            updatePctTotal();
        });
    }

    /**
     * Sync the visual percentage bar with an input value.
     *
     * @author Hossein <hi@hossein.uk>
     * @param {jQuery} $input Percentage input element.
     * @returns {void}
     */
    function updateBar($input) {
        const val = Math.max(0, Math.min(100, parseInt($input.val(), 10) || 0));
        $input.closest('.fog-status-row').find('.fog-status-bar').css('width', val + '%');
    }

    /**
     * Recalculate and display the status percentage total.
     *
     * @author Hossein <hi@hossein.uk>
     * @returns {void}
     */
    function updatePctTotal() {
        let total = 0;
        $('.fog-pct-input').each(function () {
            total += parseInt($(this).val(), 10) || 0;
        });

        const $total = $('#fog-pct-total');
        const $indicator = $('#fog-pct-indicator');

        $total.text(total);

        if (total === 100) {
            $indicator.text('✓').removeClass('fog-pct-error').addClass('fog-pct-ok');
        } else {
            $indicator.text('✗').removeClass('fog-pct-ok').addClass('fog-pct-error');
        }
    }

    /* ════════════════════════════════════════
       FORM SUBMISSION (BATCH AJAX)
    ════════════════════════════════════════ */

    /**
     * Bind the generate form and validate before starting batches.
     *
     * @author Hossein <hi@hossein.uk>
     * @returns {void}
     */
    function initForm() {
        $('#fog-form').on('submit', function (e) {
            e.preventDefault();

            // Prevent overlapping generation runs.
            if (isGenerating) {
                return;
            }

            let pctTotal = 0;
            const statuses = {};

            // Build the status => percentage map from the UI rows.
            $('.fog-status-row').each(function () {
                const key = $(this).find('.fog-status-key').val();
                const pct = parseInt($(this).find('.fog-pct-input').val(), 10) || 0;
                pctTotal += pct;
                if (key && pct > 0) {
                    statuses[key] = pct;
                }
            });

            // Require at least one status with a positive percentage.
            if (Object.keys(statuses).length === 0) {
                alert(FOG_DATA.strings.status_error);
                return;
            }

            // Require percentages to total exactly 100.
            if (pctTotal !== 100) {
                alert(FOG_DATA.strings.pct_error + ' (current: ' + pctTotal + '%)');
                return;
            }

            // Capture run totals for progress reporting.
            totalOrders = parseInt($('#fog-count').val(), 10) || 10;
            batchSize = parseInt($('#fog-batch-size').val(), 10) || 10;
            createdSoFar = 0;
            totalErrors = 0;

            // Collect all generator settings from the form fields.
            const settings = {
                count: totalOrders,
                date_from: $('#fog-date-from').val(),
                date_to: $('#fog-date-to').val(),
                statuses: statuses,
                min_items: parseInt($('#fog-min-items').val(), 10) || 1,
                max_items: parseInt($('#fog-max-items').val(), 10) || 4,
                min_qty: parseInt($('#fog-min-qty').val(), 10) || 1,
                max_qty: parseInt($('#fog-max-qty').val(), 10) || 3,
                batch_size: batchSize,
            };

            // Start the first AJAX batch.
            startGeneration(settings);
        });
    }

    /**
     * Prepare the UI and kick off batch generation.
     *
     * @author Hossein <hi@hossein.uk>
     * @param {Object} settings Generator settings payload.
     * @returns {void}
     */
    function startGeneration(settings) {
        isGenerating = true;

        const $btn = $('#fog-generate-btn');
        $btn.prop('disabled', true)
            .html('<span class="fog-spinner"></span>' + FOG_DATA.strings.generating);

        $('#fog-progress-card').slideDown(200);
        $('#fog-error-list').hide().empty();
        updateProgress(0, totalOrders, 0);
        setProgressStatus('Starting batch generation...');

        runBatch(settings, 0);
    }

    /**
     * Request one generation batch from the server.
     *
     * @author Hossein <hi@hossein.uk>
     * @param {Object} settings Generator settings payload.
     * @param {number} batchIndex Zero-based batch index.
     * @returns {void}
     */
    function runBatch(settings, batchIndex) {
        const postData = {
            action: 'fog_generate',
            nonce: FOG_DATA.nonce,
            batch_index: batchIndex,
            settings: Object.assign({}, settings),
        };

        // Ensure batch size is present on every request.
        postData.settings.batch_size = batchSize;

        $.post(FOG_DATA.ajax_url, postData)
            .done(function (res) {
                if (!res.success) {
                    finishGeneration(false, res.data ? res.data.message : 'Unknown error.');
                    return;
                }

                const data = res.data;

                createdSoFar += data.generated || 0;
                totalErrors += data.errors || 0;

                // Append any batch error messages into the progress card.
                if (data.error_messages && data.error_messages.length > 0) {
                    const $errList = $('#fog-error-list');
                    data.error_messages.forEach(function (msg) {
                        $errList.append('<div>⚠ ' + $('<span>').text(msg).html() + '</div>');
                    });
                    $errList.show();
                }

                updateProgress(data.total_so_far, totalOrders, data.percent);
                setProgressStatus(
                    'Batch ' + (batchIndex + 1) + ' done. ' +
                    createdSoFar + ' orders created' +
                    (totalErrors > 0 ? ', ' + totalErrors + ' errors' : '') + '.'
                );

                if (data.done) {
                    finishGeneration(true);
                } else {
                    // Short pause between batches to reduce server pressure.
                    setTimeout(function () {
                        runBatch(settings, batchIndex + 1);
                    }, 300);
                }
            })
            .fail(function (xhr) {
                finishGeneration(false, 'Server error: ' + xhr.status + ' ' + xhr.statusText);
            });
    }

    /**
     * Restore the UI after a successful or failed generation run.
     *
     * @author Hossein <hi@hossein.uk>
     * @param {boolean} success Whether the run finished successfully.
     * @param {string} [errorMsg] Optional failure message.
     * @returns {void}
     */
    function finishGeneration(success, errorMsg) {
        isGenerating = false;

        const $btn = $('#fog-generate-btn');
        $btn.prop('disabled', false)
            .html('<span class="dashicons dashicons-update"></span>Generate Orders');

        if (success) {
            updateProgress(totalOrders, totalOrders, 100);
            setProgressStatus('✓ ' + FOG_DATA.strings.done + ' ' + createdSoFar + ' orders created.');

            const prev = parseInt($('#fog-gen-count').text(), 10) || 0;
            $('#fog-gen-count').text(prev + createdSoFar);

            showSuccessFlash(createdSoFar + ' orders generated successfully!');
        } else {
            setProgressStatus('✗ Generation failed: ' + (errorMsg || 'Unknown error.'));
        }
    }

    /**
     * Update the progress bar and counters.
     *
     * @author Hossein <hi@hossein.uk>
     * @param {number} current Orders processed so far.
     * @param {number} total Total orders requested.
     * @param {number} pct Completion percentage.
     * @returns {void}
     */
    function updateProgress(current, total, pct) {
        $('#fog-progress-bar').css('width', pct + '%');
        $('#fog-stat-created').text(current);
        $('#fog-stat-total').text(total);
        $('#fog-stat-pct').text(pct);
    }

    /**
     * Set the human-readable progress status text.
     *
     * @author Hossein <hi@hossein.uk>
     * @param {string} msg Status message.
     * @returns {void}
     */
    function setProgressStatus(msg) {
        $('#fog-progress-status').text(msg);
    }

    /**
     * Show a temporary success message under the action buttons.
     *
     * @author Hossein <hi@hossein.uk>
     * @param {string} msg Success message.
     * @returns {void}
     */
    function showSuccessFlash(msg) {
        const $flash = $('<div class="fog-success-flash">' +
            '<span class="dashicons dashicons-yes-alt"></span>' + $('<span>').text(msg).html() + '</div>');
        $('.fog-actions').after($flash);
        setTimeout(function () {
            $flash.fadeOut(400, function () {
                $(this).remove();
            });
        }, 5000);
    }

    /* ════════════════════════════════════════
       DELETE GENERATED ORDERS
    ════════════════════════════════════════ */

    /**
     * Bind the delete button for tracked generated orders.
     *
     * @author Hossein <hi@hossein.uk>
     * @returns {void}
     */
    function initDeleteBtn() {
        $('#fog-delete-btn').on('click', function () {
            if (!confirm(FOG_DATA.strings.confirm_del)) {
                return;
            }

            const $btn = $(this);
            $btn.prop('disabled', true)
                .html('<span class="fog-spinner fog-spinner-danger"></span>' +
                    FOG_DATA.strings.deleting);

            $.post(FOG_DATA.ajax_url, {
                action: 'fog_delete_generated',
                nonce: FOG_DATA.nonce,
            })
                .done(function (res) {
                    if (res.success) {
                        alert(res.data.message || FOG_DATA.strings.del_done);
                        $('#fog-gen-count').text('0');
                    } else {
                        alert('Delete failed: ' + (res.data ? res.data.message : 'Unknown error.'));
                    }
                })
                .fail(function () {
                    alert('Server error during deletion.');
                })
                .always(function () {
                    $btn.prop('disabled', false)
                        .html('<span class="dashicons dashicons-trash"></span>Delete Generated Orders');
                });
        });
    }

}(jQuery));
