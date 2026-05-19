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

// Get Authorization Header in a highly compatible way
$authHeader = '';
if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
    $authHeader = $_SERVER['HTTP_AUTHORIZATION'];
} elseif (isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
    $authHeader = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
} else {
    $headers = function_exists('getallheaders') ? getallheaders() : [];
    if (isset($headers['Authorization'])) {
        $authHeader = $headers['Authorization'];
    } elseif (isset($headers['authorization'])) {
        $authHeader = $headers['authorization'];
    }
}

if (!$authHeader || strpos($authHeader, 'Bearer ') !== 0) {
    http_response_code(401);
    echo json_encode(["error" => "Access denied. Bearer token missing."]);
    exit;
}

$token = substr($authHeader, 7); // Extract token from "Bearer <token>"
$decoded = JWT::decode($token);

if (!$decoded) {
    http_response_code(403);
    echo json_encode(["error" => "Access denied. Invalid or expired token."]);
    exit;
}

// Token is verified! Return the protected data from the database or payload
http_response_code(200);
echo json_encode([
    "message" => "Access granted",
    "user" => [
        "id" => $decoded['id'],
        "name" => $decoded['name']
    ],
    "flag" => $decoded['flag']
]);
?>
