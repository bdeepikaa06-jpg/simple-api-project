<?php
include 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

$email = $data['email'];
$password = password_hash($data['password'], PASSWORD_DEFAULT);
$name = $data['name'];

$sql = "INSERT INTO users (email, password, name) VALUES ('$email', '$password', '$name')";

if ($conn->query($sql)) {
    echo json_encode(["message" => "Registered successfully"]);
} else {
    echo json_encode(["message" => "Error"]);
}
?>