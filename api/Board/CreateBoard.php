<?php
require_once '../db.php';

header('Content-Type: application/json');

try {
    // Get JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Validate input
    if (!isset($input['name']) || trim($input['name']) === '') {
        throw new Exception("Nama board tidak boleh kosong");
    }
    
    $name = trim($input['name']);
    
    // Insert new board
    $query = "INSERT INTO boards (name) VALUES (?)";
    $stmt = $conn->prepare($query);
    
    if (!$stmt) {
        throw new Exception("Error preparing statement: " . $conn->error);
    }
    
    $stmt->bind_param("s", $name);
    
    if (!$stmt->execute()) {
        throw new Exception("Error creating board: " . $stmt->error);
    }
    
    $boardId = $conn->insert_id;
    
    echo json_encode([
        'success' => true,
        'message' => 'Board berhasil dibuat',
        'id' => $boardId
    ]);
    
    $stmt->close();
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
} finally {
    $conn->close();
}
?>