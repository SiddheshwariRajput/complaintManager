
<?php
require "bootstrap.php";
method("POST");

$data = json_input();

$name = trim($data['name'] ?? '');
$email = strtolower(trim($data['email'] ?? ''));
$password = $data['password'] ?? '';

if (
    strlen($name) < 2 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    strlen($password) < 8
) {
    respond(["error" => "Enter valid details and an 8-character password"], 422);
}

try {
    $stmt = $pdo->prepare(
        "INSERT INTO users (name, email, password_hash)
         VALUES (?, ?, ?)"
    );

    $stmt->execute([
        $name,
        $email,
        password_hash($password, PASSWORD_DEFAULT)
    ]);

} catch (PDOException $e) {
    respond(["error" => "Email already registered"], 409);
}

session_regenerate_id(true);

$_SESSION['user'] = [
    "id" => (int)$pdo->lastInsertId(),
    "name" => $name,
    "email" => $email,
    "role" => "user"
];

respond([
    "message" => "Registration successful",
    "user" => $_SESSION['user']
], 201);
?>
