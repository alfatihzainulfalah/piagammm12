<?php
    require_once '../db.php';

try {
    // Get all boards
    $boardsQuery = "SELECT * FROM boards ORDER BY id ASC";
    $boardsResult = $conn->query($boardsQuery);
    
    if (!$boardsResult) {
        throw new Exception("Error fetching boards: " . $conn->error);
    }
    
    $boards = [];
    
    while ($board = $boardsResult->fetch_assoc()) {
        // Get cards for each board
        $cardsQuery = "SELECT * FROM cards WHERE board_id = ? ORDER BY position ASC";
        $stmt = $conn->prepare($cardsQuery);
        $stmt->bind_param("i", $board['id']);
        $stmt->execute();
        $cardsResult = $stmt->get_result();
        
        $cards = [];
        while ($card = $cardsResult->fetch_assoc()) {
            $cards[] = [
                'id' => (int)$card['id'],
                'board_id' => (int)$card['board_id'],
                'title' => $card['title'],
                'description' => $card['description'],
                'position' => (int)$card['position'],
                'Date' => (int)$card['Date'],
                'PROGRESS_BAR' => (int)$card['PROGRESS_BAR'],
                'LAMPIRAN' => (int)$card['LAMPIRAN'],
                'CHECKLIST' => (int)$card['CHECKLIST'] 
            ];
        }
        
        $boards[] = [
            'id' => (int)$board['id'],
            'name' => $board['name'],
            'cards' => $cards
        ];
        
        $stmt->close();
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