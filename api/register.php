<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
header("Content-Type: application/json");

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}
include '../db.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["error" => "Method not allowed"]);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$name = $input['name'] ?? $_POST['name'] ?? '';
$username = $input['username'] ?? $_POST['username'] ?? '';
$password = $input['password'] ?? $_POST['password'] ?? '';
$flag = $input['flag'] ?? $_POST['flag'] ?? '';

if ($username !== 'anonymous' || $password !== 'anonymous') {
    http_response_code(401);
    echo json_encode(["error" => "Invalid credentials! Only 'anonymous' is allowed."]);
    exit;
}

if ($flag !== 'cat10flag07txt06htb') {
    http_response_code(403);
    echo json_encode(["error" => "Invalid Flag. Access Denied."]);
    exit;
}

// Clear existing user with same username to prevent 409 conflict
$delete_sql = "DELETE FROM user WHERE username='$username'";
$conn->query($delete_sql);

$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO user (name, username, password, flag) VALUES (?, ?, ?, ?)");
if ($stmt) {
    $stmt->bind_param("ssss", $name, $username, $hashed_password, $flag);

    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode(["message" => "Account created successfully"]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => "Database error: " . $stmt->error]);
    }
    $stmt->close();
} else {
    http_response_code(500);
    echo json_encode(["error" => "Database prepare error: " . $conn->error]);
}
?>
