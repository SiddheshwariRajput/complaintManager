
<?php

// Start PHP session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// JSON response header
header("Content-Type: application/json; charset=UTF-8");
header("Cache-Control: no-store");

// Database connection
require_once __DIR__ . "/../../config/database.php";

// Send JSON response
function respond($data, $status = 200) {
    http_response_code($status);
    echo json_encode($data);
    exit;
}

// Read JSON input
function json_input() {
    $input = file_get_contents("php://input");
    $data = json_decode($input, true);

    if (!is_array($data)) {
        respond([
            "success" => false,
            "error" => "Invalid JSON input"
        ], 400);
    }

    return $data;
}

// Check HTTP request method
function method($expected) {
    if ($_SERVER["REQUEST_METHOD"] !== $expected) {
        respond([
            "success" => false,
            "error" => "Method not allowed"
        ], 405);
    }
}

// Check user login
function require_user() {
    if (!isset($_SESSION["user"])) {
        respond([
            "success" => false,
            "error" => "Please login first"
        ], 401);
    }

    return $_SESSION["user"];
}

// Check admin login
function require_admin() {
    $user = require_user();

    if ($user["role"] !== "admin") {
        respond([
            "success" => false,
            "error" => "Admin access denied"
        ], 403);
    }

    return $user;
}

?>
