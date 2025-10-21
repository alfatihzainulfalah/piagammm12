<?php
require_once '../db.php';

try {
    // Get JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        throw new Exception("Invalid JSON input");
    }
    
    // Validate required fields
    if (!isset($input['board_id']) || !isset($input['title'])) {
        throw new Exception("Missing required fields: board_id and title");
    }
    
    $board_id = (int)$input['board_id'];
    $title = trim($input['title']);
    $description = isset($input['description']) ? trim($input['description']) : '';
    
    if (empty($title)) {
        throw new Exception("Title cannot be empty");
    }
    
    // Get the highest position for this board
    $posQuery = "SELECT MAX(position) as max_pos FROM cards WHERE board_id = ?";
    $stmt = $conn->prepare($posQuery);
    $stmt->bind_param("i", $board_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $position = ($row['max_pos'] !== null) ? (int)$row['max_pos'] + 1 : 0;
    $stmt->close();
    
    // Insert new card
    $insertQuery = "INSERT INTO cards (board_id, title, description, position) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($insertQuery);
    $stmt->bind_param("issi", $board_id, $title, $description, $position);
    
    if ($stmt->execute()) {
        $newCardId = $stmt->insert_id;
        echo json_encode([
            'success' => true,
            'message' => 'Card created successfully',
            'card_id' => $newCardId
        ]);
    } else {
        throw new Exception("Failed to insert card: " . $stmt->error);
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