<?php
$conn = new mysqli("localhost", "root", "", "tvk_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
