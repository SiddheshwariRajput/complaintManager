
<?php
require "bootstrap.php";
method("POST");

$data = json_input();

$email = strtolower(trim($data['email'] ?? ''));
$password = $data['password'] ?? '';

$stmt = $pdo->prepare(
    "SELECT id, name, email, password_hash, role
     FROM users WHERE email = ?"
);

$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password_hash'])) {
    respond(["error" => "Invalid email or password"], 401);
}

unset($user['password_hash']);

$user['id'] = (int)$user['id'];

session_regenerate_id(true);
$_SESSION['user'] = $user;

respond([
    "message" => "Login successful",
    "user" => $user
]);
?>
