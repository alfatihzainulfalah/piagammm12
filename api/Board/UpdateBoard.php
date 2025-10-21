<?php
require_once '../db.php';

header('Content-Type: application/json');

try {
    // Get JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Validate input
    if (!isset($input['id']) || !is_numeric($input['id'])) {
        throw new Exception("ID board tidak valid");
    }
    
    if (!isset($input['name']) || trim($input['name']) === '') {
        throw new Exception("Nama board tidak boleh kosong");
    }
    
    $id = (int)$input['id'];
    $name = trim($input['name']);
    
    // Check if board exists
    $checkQuery = "SELECT id FROM boards WHERE id = ?";
    $checkStmt = $conn->prepare($checkQuery);
    $checkStmt->bind_param("i", $id);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();
    
    if ($checkResult->num_rows === 0) {
        throw new Exception("Board tidak ditemukan");
    }
    $checkStmt->close();
    
    // Update board
    $query = "UPDATE boards SET name = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    
    if (!$stmt) {
        throw new Exception("Error preparing statement: " . $conn->error);
    }
    
    $stmt->bind_param("si", $name, $id);
    
    if (!$stmt->execute()) {
        throw new Exception("Error updating board: " . $stmt->error);
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Board berhasil diupdate'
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