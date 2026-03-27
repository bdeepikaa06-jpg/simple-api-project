<?php
include 'db.php';

// get token from URL
$token = $_GET['token'] ?? '';

if (!$token) {
    echo json_encode(["message" => "Token required"]);
    exit;
}

// decode token
$decoded = base64_decode($token);

list($id, $email) = explode("|", $decoded);

// fetch user
$result = $conn->query("SELECT * FROM users WHERE id=$id");
$user = $result->fetch_assoc();

echo json_encode($user);
?>