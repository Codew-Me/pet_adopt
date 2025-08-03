<?php
require_once '../config/database.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Please log in to cancel adoption requests']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit();
}

try {
    $request_id = intval($_POST['request_id'] ?? 0);
    $user_id = $_SESSION['user_id'];
    
    if (!$request_id) {
        echo json_encode(['success' => false, 'message' => 'Request ID is required']);
        exit();
    }
    
    // Verify that this request belongs to the current user and is pending
    $stmt = $pdo->prepare("
        SELECT ar.*, p.id as pet_id 
        FROM adoption_requests ar 
        JOIN pets p ON ar.pet_id = p.id 
        WHERE ar.id = ? AND ar.user_id = ? AND ar.status = 'Pending'
    ");
    $stmt->execute([$request_id, $user_id]);
    $request = $stmt->fetch();
    
    if (!$request) {
        echo json_encode(['success' => false, 'message' => 'Adoption request not found or cannot be cancelled']);
        exit();
    }
    
    // Start transaction
    $pdo->beginTransaction();
    
    try {
        // Update adoption request status to cancelled
        $stmt = $pdo->prepare("UPDATE adoption_requests SET status = 'Rejected', notes = 'Cancelled by user' WHERE id = ?");
        $stmt->execute([$request_id]);
        
        // Check if there are other pending requests for this pet
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM adoption_requests WHERE pet_id = ? AND status = 'Pending'");
        $stmt->execute([$request['pet_id']]);
        $pending_count = $stmt->fetchColumn();
        
        // If no other pending requests, make pet available again
        if ($pending_count == 0) {
            $stmt = $pdo->prepare("UPDATE pets SET status = 'Available' WHERE id = ?");
            $stmt->execute([$request['pet_id']]);
        }
        
        $pdo->commit();
        
        echo json_encode([
            'success' => true, 
            'message' => 'Adoption request cancelled successfully'
        ]);
        
    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }
    
} catch (Exception $e) {
    error_log('Cancel adoption error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred. Please try again.']);
}
?>
