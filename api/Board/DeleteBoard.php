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
    
    $id = (int)$input['id'];
    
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
    
    // Start transaction
    $conn->begin_transaction();
    
    try {
        // Delete all cards in this board first
        $deleteCardsQuery = "DELETE FROM cards WHERE board_id = ?";
        $deleteCardsStmt = $conn->prepare($deleteCardsQuery);
        $deleteCardsStmt->bind_param("i", $id);
        $deleteCardsStmt->execute();
        $deleteCardsStmt->close();
        
        // Delete the board
        $deleteBoardQuery = "DELETE FROM boards WHERE id = ?";
        $deleteBoardStmt = $conn->prepare($deleteBoardQuery);
        $deleteBoardStmt->bind_param("i", $id);
        $deleteBoardStmt->execute();
        $deleteBoardStmt->close();
        
        // Commit transaction
        $conn->commit();
        
        echo json_encode([
            'success' => true,
            'message' => 'Board berhasil dihapus'
        ]);
        
    } catch (Exception $e) {
        // Rollback on error
        $conn->rollback();
        throw $e;
    }
    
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