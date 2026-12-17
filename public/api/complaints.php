
<?php
require "bootstrap.php";

$user = require_user();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    $stmt = $pdo->prepare(
        "SELECT * FROM complaints
         WHERE user_id = ?
         ORDER BY created_at DESC"
    );

    $stmt->execute([$user['id']]);

    respond(["complaints" => $stmt->fetchAll()]);
}

method("POST");

$data = json_input();

$category = $data['category'] ?? '';
$subject = trim($data['subject'] ?? '');
$description = trim($data['description'] ?? '');

$categories = [
    "Civic",
    "Utilities",
    "Education",
    "Healthcare",
    "Transport",
    "Other"
];

if (
    !in_array($category, $categories, true) ||
    strlen($subject) < 3 ||
    strlen($description) < 15
) {
    respond(["error" => "Please enter valid complaint details"], 422);
}

$code = "CMP-" . date("Y") . "-" . strtoupper(bin2hex(random_bytes(4)));

$stmt = $pdo->prepare(
    "INSERT INTO complaints
     (complaint_code, user_id, category, subject, description)
     VALUES (?, ?, ?, ?, ?)"
);

$stmt->execute([
    $code,
    $user['id'],
    $category,
    $subject,
    $description
]);

respond([
    "message" => "Complaint submitted successfully",
    "complaint_code" => $code,
    "status" => "Submitted"
], 201);
?>
