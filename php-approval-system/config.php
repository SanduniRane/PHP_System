<?php
// config.php - shared helpers for the approval system
// Uses a simple JSON file as storage (no database setup required).

define('DATA_FILE', __DIR__ . '/data/requests.json');

header('Content-Type: application/json');
// Allow n8n (or anything) to call this from any origin
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

function load_requests(): array {
    if (!file_exists(DATA_FILE)) {
        return [];
    }
    $fh = fopen(DATA_FILE, 'r');
    flock($fh, LOCK_SH);
    $contents = stream_get_contents($fh);
    flock($fh, LOCK_UN);
    fclose($fh);
    $data = json_decode($contents, true);
    return is_array($data) ? $data : [];
}

function save_requests(array $requests): void {
    $fh = fopen(DATA_FILE, 'c');
    flock($fh, LOCK_EX);
    ftruncate($fh, 0);
    rewind($fh);
    fwrite($fh, json_encode($requests, JSON_PRETTY_PRINT));
    flock($fh, LOCK_UN);
    fclose($fh);
}

function get_json_body(): array {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

function respond(array $data, int $status = 200): void {
    http_response_code($status);
    echo json_encode($data, JSON_PRETTY_PRINT);
    exit;
}
