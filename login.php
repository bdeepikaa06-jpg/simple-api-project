<?php
include 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

$email = $data['email'];
$password = $data['password'];

$result = $conn->query("SELECT * FROM users WHERE email='$email'");
$user = $result->fetch_assoc();

if (!$user) {
    echo json_encode(["message" => "User not found"]);
    exit;
}

if (!password_verify($password, $user['password'])) {
    echo json_encode(["message" => "Invalid password"]);
    exit;
}

$token = base64_encode($user['id'] . "|" . $user['email']);

echo json_encode([
    "message" => "Login successful",
    "token" => $token
]);