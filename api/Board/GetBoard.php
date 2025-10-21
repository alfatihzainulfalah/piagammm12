<?php
require_once '../db.php';

header('Content-Type: application/json');

try {
    // Get all boards
    $boardsQuery = "SELECT * FROM boards ORDER BY id ASC";
    $boardsResult = $conn->query($boardsQuery);
    
    if (!$boardsResult) {
        throw new Exception("Error fetching boards: " . $conn->error);
    }
    
    $boards = [];
    
    while ($board = $boardsResult->fetch_assoc()) {
        $boards[] = [
            'id' => (int)$board['id'],
            'name' => $board['name']
        ];
    }
    
    echo json_encode($boards);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
} finally {
    $conn->close();
}
?>