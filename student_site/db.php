<?php
// database-ə qoşuluruq
$conn = new mysqli("localhost", "root", "", "users_db");

// qoşulma alınmasa xəta ver
if ($conn->connect_error) {
    die("Xəta: " . $conn->connect_error);
}
?>