
<?php
require "bootstrap.php";

require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    $stmt = $pdo->query(
        "SELECT c.*, u.name, u.email
         FROM complaints c
         JOIN users u ON c.user_id = u.id
         ORDER BY c.created_at DESC"
    );

    respond(["complaints" => $stmt->fetchAll()]);
}

method("PATCH");

$data = json_input();

$id = (int)($data['id'] ?? 0);
$status = $data['status'] ?? '';
$note = trim($data['admin_note'] ?? '');

$statuses = [
    "Submitted",
    "In Review",
    "In Progress",
    "Resolved",
    "Rejected"
];

if ($id < 1 || !in_array($status, $statuses, true)) {
    respond(["error" => "Invalid complaint details"], 422);
}

$stmt = $pdo->prepare(
    "UPDATE complaints
     SET status = ?, admin_note = ?
     WHERE id = ?"
);

$stmt->execute([
    $status,
    $note ?: null,
    $id
]);

respond(["message" => "Complaint updated successfully"]);
?>
