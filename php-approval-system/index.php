<?php
// index.php - simple human-readable dashboard (not called by n8n, just for you to check things)
$dataFile = __DIR__ . '/data/requests.json';
$requests = [];
if (file_exists($dataFile)) {
    $requests = json_decode(file_get_contents($dataFile), true) ?: [];
}
$requests = array_values($requests);
usort($requests, fn($a, $b) => strcmp($b['created_at'], $a['created_at']));
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Approval System</title>
<style>
  body { font-family: -apple-system, Arial, sans-serif; background:#111; color:#eee; padding:2rem; }
  h1 { font-size:1.4rem; }
  table { width:100%; border-collapse: collapse; margin-top:1rem; }
  th, td { text-align:left; padding:8px 10px; border-bottom:1px solid #333; font-size:0.9rem; }
  th { color:#aaa; text-transform:uppercase; font-size:0.75rem; }
  .status { padding:2px 8px; border-radius:10px; font-size:0.75rem; }
  .pending_manager { background:#443300; color:#ffcc44; }
  .pending_executive { background:#003344; color:#44ccff; }
  .approved { background:#003300; color:#44ff88; }
  .rejected { background:#440000; color:#ff6666; }
  code { background:#222; padding:2px 6px; border-radius:4px; }
</style>
</head>
<body>
<h1>PHP Approval System</h1>
<p>Endpoints for n8n: <code>/api/create_request.php</code>, <code>/api/approve.php</code>, <code>/api/status.php</code></p>
<table>
<tr><th>ID</th><th>Title</th><th>Status</th><th>Manager</th><th>Executive</th><th>Created</th></tr>
<?php foreach ($requests as $r): ?>
<tr>
  <td><?= htmlspecialchars($r['id']) ?></td>
  <td><?= htmlspecialchars($r['title']) ?></td>
  <td><span class="status <?= htmlspecialchars($r['status']) ?>"><?= htmlspecialchars($r['status']) ?></span></td>
  <td><?= htmlspecialchars($r['manager_decision'] ?? '-') ?></td>
  <td><?= htmlspecialchars($r['executive_decision'] ?? '-') ?></td>
  <td><?= htmlspecialchars($r['created_at']) ?></td>
</tr>
<?php endforeach; ?>
<?php if (!$requests): ?>
<tr><td colspan="6">No requests yet. POST to /api/create_request.php to create one.</td></tr>
<?php endif; ?>
</table>
</body>
</html>
