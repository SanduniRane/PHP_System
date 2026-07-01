<?php
// api/approve.php
// Called by the "Manager Approved" and "Executive Approved" HTTP Request nodes
// in n8n to record who approved/rejected the request.
//
// Method: POST
// Body (JSON): {
//   "id": "req_...",          // from create_request.php response
//   "approver": "manager",    // or "executive"
//   "decision": "approved"    // or "rejected"
// }
//
// Response: the updated request object.

require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(['error' => 'Use POST'], 405);
}

$body = get_json_body();
$id = $body['id'] ?? null;
$approver = $body['approver'] ?? null;   // 'manager' | 'executive'
$decision = $body['decision'] ?? null;   // 'approved' | 'rejected'

if (!$id || !in_array($approver, ['manager', 'executive'], true) || !in_array($decision, ['approved', 'rejected'], true)) {
    respond(['error' => 'Required fields: id, approver (manager|executive), decision (approved|rejected)'], 400);
}

$requests = load_requests();

if (!isset($requests[$id])) {
    respond(['error' => "No request found with id $id"], 404);
}

$req = $requests[$id];

if ($approver === 'manager') {
    $req['manager_decision'] = $decision;
    $req['status'] = $decision === 'approved' ? 'approved' : 'pending_executive';
} else {
    $req['executive_decision'] = $decision;
    $req['status'] = $decision === 'approved' ? 'approved' : 'rejected';
}

$req['updated_at'] = date('c');
$requests[$id] = $req;
save_requests($requests);

respond($req);
