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
include 'jwt_helper.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["error" => "Method not allowed"]);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$username = $input['username'] ?? $_POST['username'] ?? '';
$password = $input['password'] ?? $_POST['password'] ?? '';

if ($username !== 'anonymous' || $password !== 'anonymous') {
    http_response_code(401);
    echo json_encode(["error" => "Invalid credentials! Only 'anonymous' is allowed."]);
    exit;
}

$sql = "SELECT * FROM user WHERE username='$username' AND password='$password'";
$result = $conn->query($sql);

if ($result && $user = $result->fetch_assoc()) {
    // Generate stateless JWT Token
    $payload = [
        "id" => $user['id'],
        "name" => $user['name'],
        "flag" => $user['flag'],
        "exp" => time() + 3600 // token valid for 1 hour
    ];
    $token = JWT::encode($payload);
    
    http_response_code(200);
    echo json_encode([
        "message" => "Login successful",
        "token" => $token,
        "user" => [
            "id" => $user['id'],
            "name" => $user['name'],
            "flag" => $user['flag']
        ]
    ]);
} else {
    http_response_code(404);
    echo json_encode(["error" => "User not found"]);
}
?>
