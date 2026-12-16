<?php
if (!defined('ABSPATH')) {
    define('ABSPATH', dirname(__DIR__, 4) . '/');
}
require_once(ABSPATH . 'wp-load.php');

$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    echo json_encode(['status' => 'error', 'message' => 'No data received']);
    exit;
}

error_log('Agent request received: ' . print_r($input, true));

echo json_encode(['status' => 'success', 'message' => 'Processed by Blackmoon Agent']);
