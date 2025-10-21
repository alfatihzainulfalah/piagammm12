<?php
header('Content-Type: application/json');

$host = 'localhost';
$db   = 'trello_db';
$user = 'root';
$pass = '';
$port = 8111;

$conn = new mysqli($host, $user, $pass, $db, $port);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database connection failed: ' . $conn->connect_error,
        'details' => [
            'host' => $host,
            'port' => $port,
            'database' => $db,
            'user' => $user
        ]
    ]);
    exit;
}

$conn->set_charset("utf8mb4");
?>