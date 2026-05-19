<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Strict Anonymous check as requested
    if ($username !== 'anonymous' || $password !== 'anonymous') {
        die("Invalid credentials! Only 'anonymous' is allowed. <a href='tvk_login.html'>Try again</a>");
    }

    // User requested query pattern
    $sql = "SELECT * FROM user WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if ($user = $result->fetch_assoc()) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['flag'] = $user['flag'];
        
        header("Location: tvk.php");
        exit;
    } else {
        echo "User not found. <a href='tvk_login.html'>Try again</a>";
    }
}
?>
