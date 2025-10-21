<?php
require_once '../db.php';

try {
    // Get JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        throw new Exception("Invalid JSON input");
    }
    
    // Validate required field
    if (!isset($input['id'])) {
        throw new Exception("Missing required field: id");
    }
    
    $card_id = (int)$input['id'];
    
    // Check if card exists and get its board_id and position
    $checkQuery = "SELECT board_id, position FROM cards WHERE id = ?";
    $stmt = $conn->prepare($checkQuery);
    $stmt->bind_param("i", $card_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        throw new Exception("Card not found");
    }
    
    $cardData = $result->fetch_assoc();
    $board_id = $cardData['board_id'];
    $deleted_position = $cardData['position'];
    $stmt->close();
    
    // Delete the card
    $deleteQuery = "DELETE FROM cards WHERE id = ?";
    $stmt = $conn->prepare($deleteQuery);
    $stmt->bind_param("i", $card_id);
    
    if ($stmt->execute()) {
        $stmt->close();
        
        // Update positions of remaining cards in the same board
        // Decrease position by 1 for all cards after the deleted card
        $updateQuery = "UPDATE cards SET position = position - 1 WHERE board_id = ? AND position > ?";
        $stmt = $conn->prepare($updateQuery);
        $stmt->bind_param("ii", $board_id, $deleted_position);
        $stmt->execute();
        $stmt->close();
        
        echo json_encode([
            'success' => true,
            'message' => 'Card deleted successfully'
        ]);
    } else {
        throw new Exception("Failed to delete card: " . $stmt->error);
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