<?php
// api/status.php
// Optional helper endpoint. Lets n8n (e.g. in the "Manager Approved?" IF node,
// or a polling setup) check the current status of a request.
//
// Method: GET
// Query params:
//   ?id=req_...   -> returns that single request
//   (no id)       -> returns all requests, most recent first

require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    respond(['error' => 'Use GET'], 405);
}

$requests = load_requests();

$id = $_GET['id'] ?? null;

if ($id) {
    if (!isset($requests[$id])) {
        respond(['error' => "No request found with id $id"], 404);
    }
    respond($requests[$id]);
}

$all = array_values($requests);
usort($all, fn($a, $b) => strcmp($b['created_at'], $a['created_at']));
respond(['requests' => $all]);
