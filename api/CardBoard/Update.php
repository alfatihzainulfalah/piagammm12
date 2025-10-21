<?php
require_once '../db.php';

try {
    // Get JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        throw new Exception("Invalid JSON input");
    }
    
    // Required field
    if (!isset($input['id'])) {
        throw new Exception("Missing required field: id");
    }
    
    $card_id = (int)$input['id'];
    
    // Check 
    $checkQuery = "SELECT * FROM cards WHERE id = ?";
    $stmt = $conn->prepare($checkQuery);
    $stmt->bind_param("i", $card_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        throw new Exception("Card not found");
    }
    
    $currentCard = $result->fetch_assoc();
    $stmt->close();
    
    // Build update query 
    $updateFields = [];
    $types = "";
    $values = [];
    
    if (isset($input['title'])) {
        $title = trim($input['title']);
        if (empty($title)) {
            throw new Exception("Title cannot be empty");
        }
        $updateFields[] = "title = ?";
        $types .= "s";
        $values[] = $title;
    }
    
    if (isset($input['description'])) {
        $updateFields[] = "description = ?";
        $types .= "s";
        $values[] = trim($input['description']);
    }
    
    if (isset($input['board_id'])) {
        $updateFields[] = "board_id = ?";
        $types .= "i";
        $values[] = (int)$input['board_id'];
    }
    
    if (isset($input['position'])) {
        $updateFields[] = "position = ?";
        $types .= "i";
        $values[] = (int)$input['position'];
    }
    
    if (empty($updateFields)) {
        throw new Exception("No fields to update");
    }
    
    // Add card_id 
    $types .= "i";
    $values[] = $card_id;
    
    $updateQuery = "UPDATE cards SET " . implode(", ", $updateFields) . " WHERE id = ?";
    $stmt = $conn->prepare($updateQuery);
    $stmt->bind_param($types, ...$values);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Card updated successfully',
            'affected_rows' => $stmt->affected_rows
        ]);
    } else {
        throw new Exception("Failed to update card: " . $stmt->error);
    }
    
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