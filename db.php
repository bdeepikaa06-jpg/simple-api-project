<?php
$conn = new mysqli("localhost", "root", "", "simple_api_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>