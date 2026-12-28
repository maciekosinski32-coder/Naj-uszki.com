<?php
define('ABSPATH', __DIR__ . '/');
$GLOBALS['osa_test_actions'] = array();
$GLOBALS['osa_test_scheduled'] = array();
$GLOBALS['osa_test_request'] = null;
$GLOBALS['osa_test_order'] = null;

function add_action($name, $callback, $priority = 10, $accepted_args = 1) {
    $GLOBALS['osa_test_actions'][$name] = $callback;
}
function wp_next_scheduled($hook, $args = array()) { return false; }
function wp_schedule_single_event($timestamp, $hook, $args = array()) {
    $GLOBALS['osa_test_scheduled'][] = array($timestamp, $hook, $args);
}
function absint($value) { return abs((int) $value); }
function wp_parse_url($url) { return parse_url($url); }
function wp_salt($scheme = 'auth') { return 'test-site-secret-salt'; }
function wc_get_order($order_id) { return $GLOBALS['osa_test_order']; }
function wp_json_encode($value) { return json_encode($value); }
function current_time($type) { return '2026-12-28T20:00:00+00:00'; }
function wp_safe_remote_post($url, $args) {
    $GLOBALS['osa_test_request'] = array($url, $args);
    return array('response' => array('code' => 201));
}

class OsaTestDate {
    public function date($format) { return '2026-12-28T19:00:00+00:00'; }
}
class OsaTestItem {
    private $quantity;
    public function __construct($quantity) { $this->quantity = $quantity; }
    public function get_quantity() { return $this->quantity; }
}
class OsaTestOrder {
    public function get_id() { return 12345; }
    public function get_items() { return array(new OsaTestItem(2), new OsaTestItem(1)); }
    public function get_date_completed() { return new OsaTestDate(); }
}

require __DIR__ . '/../woocommerce-theme/najeuszki-store/inc/osa-core.php';

function osa_assert($condition, $message) {
    if (!$condition) {
        fwrite(STDERR, "FAIL: " . $message . PHP_EOL);
        exit(1);
    }
}

putenv('OSA_CORE_EVENTS_ENABLED=false');
najeuszki_queue_osa_order_summary(12345);
osa_assert(count($GLOBALS['osa_test_scheduled']) === 0, 'disabled adapter must not queue work');

putenv('OSA_CORE_EVENTS_ENABLED=true');
putenv('OSA_CORE_URL=https://osa-ecosystem-core-production.up.railway.app');
putenv('OSA_CORE_ENGINE_TOKEN=unit-test-token-with-at-least-thirty-two-characters');
$GLOBALS['osa_test_order'] = new OsaTestOrder();

najeuszki_queue_osa_order_summary(12345);
osa_assert(count($GLOBALS['osa_test_scheduled']) === 1, 'completed order should be queued');
osa_assert($GLOBALS['osa_test_scheduled'][0][1] === 'najeuszki_osa_core_publish_order_event', 'expected cron hook');

najeuszki_publish_osa_order_summary(12345);
osa_assert(is_array($GLOBALS['osa_test_request']), 'scheduled task should make one server-side request');
list($url, $args) = $GLOBALS['osa_test_request'];
osa_assert($url === 'https://osa-ecosystem-core-production.up.railway.app/v1/events', 'expected OSA Core endpoint');

$event = json_decode($args['body'], true);
osa_assert($event['sourceEngine'] === 'naj-uszki', 'source engine must be the store');
osa_assert($event['eventType'] === 'commerce.order.completed', 'event type must be stable');
osa_assert($event['dataClassification'] === 'internal', 'commerce metadata must be internal');
osa_assert($event['payload']['itemQuantity'] === 3, 'only aggregate item quantity should be sent');
osa_assert(strlen($event['payload']['orderRefHash']) === 64, 'order reference must be hashed');
osa_assert(strpos($args['body'], '12345') === false, 'raw order ID must never be sent');
osa_assert(strpos($args['body'], 'customer') === false, 'customer fields must never be sent');
osa_assert(strpos($args['body'], 'address') === false, 'address fields must never be sent');
osa_assert(strpos($args['body'], 'price') === false, 'price fields must never be sent');
osa_assert($args['sslverify'] === true && $args['redirection'] === 0, 'remote call must enforce TLS and disable redirects');

echo "PASS: Naj-uszki OSA Core metadata adapter checks" . PHP_EOL;
