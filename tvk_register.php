<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $flag = $_POST['flag'];

    // Strict Anonymous check as requested
    if ($username !== 'anonymous' || $password !== 'anonymous') {
        die("Invalid credentials! Only 'anonymous' is allowed. <a href='tvk_register.html'>Try again</a>");
    }

    // Strict Flag Validation as requested
    if ($flag !== 'cat10flag07txt06htb') {
        die("Error: Invalid Flag. Access Denied. <a href='tvk_register.html'>Try again</a>");
    }

    $check_sql = "SELECT * FROM user WHERE username='$username' AND password='$password'";
    $check_result = $conn->query($check_sql);

    if ($check_result->num_rows > 0) {
        echo "User already exists! <a href='tvk_login.html'>Login here</a>";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO user (name, username, password, flag) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $username, $hashed_password, $flag);

        if ($stmt->execute()) {
            echo "<!DOCTYPE html>
            <html lang='en'>
            <head>
                <link rel='stylesheet' href='style.css'>
                <title>Registered</title>
            </head>
            <body>
                <div class='container'>
                    <h2>Success!</h2>
                    <p class='subtitle'>Your account has been created.</p>
                    <button onclick=\"window.location.href='tvk_login.html'\">Go to Login</button>
                </div>
            </body>
            </html>";
        } else {
            echo "Error: " . $conn->error;
        }
    }
}
?>
