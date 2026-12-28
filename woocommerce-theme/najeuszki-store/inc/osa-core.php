<?php
/**
 * Privacy-minimised, optional OSA Core integration for the WooCommerce theme.
 *
 * The adapter queues a small internal event after an order is completed.
 * It never sends customer data, product names/IDs, addresses, prices or payment data.
 */
if (!defined('ABSPATH')) { exit; }

function najeuszki_osa_core_enabled() {
    return getenv('OSA_CORE_EVENTS_ENABLED') === 'true';
}

/**
 * Queue delivery through WP-Cron so the checkout/order-status request does not
 * wait for the OSA Core network call.
 */
function najeuszki_queue_osa_order_summary($order_id) {
    if (!najeuszki_osa_core_enabled() || !function_exists('wp_schedule_single_event')) {
        return;
    }
    $args = array(absint($order_id));
    if (!wp_next_scheduled('najeuszki_osa_core_publish_order_event', $args)) {
        wp_schedule_single_event(time() + 15, 'najeuszki_osa_core_publish_order_event', $args);
    }
}

/**
 * Publish a hashed order reference and aggregate unit count only.
 * A Core engine token must explicitly allow the "internal" classification.
 */
function najeuszki_publish_osa_order_summary($order_id) {
    if (!najeuszki_osa_core_enabled() || !function_exists('wc_get_order')) {
        return;
    }

    $base_url = getenv('OSA_CORE_URL');
    $token = getenv('OSA_CORE_ENGINE_TOKEN');
    if (!is_string($base_url) || $base_url === '' ||
        !is_string($token) || strlen($token) < 32) {
        return;
    }

    $parts = wp_parse_url($base_url);
    $allowed_url = is_array($parts) && (
        (($parts['scheme'] ?? '') === 'https' && !empty($parts['host'])) ||
        (($parts['scheme'] ?? '') === 'http' && in_array($parts['host'] ?? '', array('localhost', '127.0.0.1', '::1'), true))
    );
    if (!$allowed_url) {
        return;
    }

    $secret = wp_salt('auth');
    if (!is_string($secret) || $secret === '') {
        return;
    }

    $order = wc_get_order(absint($order_id));
    if (!$order || !method_exists($order, 'get_id') || !method_exists($order, 'get_items')) {
        return;
    }

    $completed = method_exists($order, 'get_date_completed') ? $order->get_date_completed() : null;
    $occurred_at = ($completed && method_exists($completed, 'date'))
        ? $completed->date(DATE_ATOM)
        : current_time('c');

    $item_quantity = 0;
    foreach ($order->get_items() as $item) {
        if (is_object($item) && method_exists($item, 'get_quantity')) {
            $quantity = absint($item->get_quantity());
            $item_quantity += min($quantity, 1000);
        }
    }

    $order_ref_hash = hash_hmac('sha256', (string) $order->get_id(), $secret);
    $event_seed = $order_ref_hash . ':' . $occurred_at;
    $event_hash = hash('sha256', $event_seed);
    $envelope = array(
        'eventId' => 'naj-' . substr($event_hash, 0, 40),
        'eventType' => 'commerce.order.completed',
        'sourceEngine' => 'naj-uszki',
        'occurredAt' => $occurred_at,
        'schemaVersion' => 1,
        'traceId' => 'trace_' . substr(hash('sha256', 'trace:' . $event_hash), 0, 32),
        'dataClassification' => 'internal',
        'payload' => array(
            'orderRefHash' => $order_ref_hash,
            'itemQuantity' => min($item_quantity, 1000)
        )
    );

    $body = wp_json_encode($envelope);
    if (!is_string($body)) {
        return;
    }

    // Best-effort background delivery; do not log response bodies or order data.
    try {
        wp_safe_remote_post(
            rtrim($base_url, '/') . '/v1/events',
            array(
                'timeout' => 2.5,
                'redirection' => 0,
                'blocking' => true,
                'sslverify' => true,
                'headers' => array(
                    'Authorization' => 'Bearer ' . $token,
                    'Content-Type' => 'application/json'
                ),
                'body' => $body
            )
        );
    } catch (Throwable $error) {
        // A telemetry failure must never change WooCommerce order processing.
        return;
    }
}

add_action('woocommerce_order_status_completed', 'najeuszki_queue_osa_order_summary', 10, 1);
add_action('najeuszki_osa_core_publish_order_event', 'najeuszki_publish_osa_order_summary', 10, 1);
