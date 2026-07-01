<?php
// api/create_request.php
// Called by the "Call PHP System" node at the start of the daily n8n workflow.
// It creates a new approval request and returns it so n8n can use the id/title
// in later steps (Send to Manager, Send to Executive, etc).
//
// Method: POST
// Body (optional JSON): { "title": "...", "description": "..." }
//
// Response: the created request object, including "id" which n8n should pass
// along in the URL of approve.php for the Manager/Executive Approved nodes.

require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(['error' => 'Use POST'], 405);
}

$body = get_json_body();

$requests = load_requests();

$id = uniqid('req_', true);

$newRequest = [
    'id' => $id,
    'title' => $body['title'] ?? 'Untitled request',
    'description' => $body['description'] ?? '',
    'status' => 'pending_manager', // pending_manager -> pending_executive -> approved / rejected
    'manager_decision' => null,
    'executive_decision' => null,
    'created_at' => date('c'),
    'updated_at' => date('c'),
];

$requests[$id] = $newRequest;
save_requests($requests);

respond($newRequest);
