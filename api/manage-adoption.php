<?php
require_once '../config/database.php';

header('Content-Type: application/json');

if (!isLoggedIn() || !isAdmin()) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Access denied']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit();
}

try {
    $action = $_POST['action'] ?? '';
    $request_id = intval($_POST['request_id'] ?? 0);
    
    if (!$action || !$request_id) {
        echo json_encode(['success' => false, 'message' => 'Missing required parameters']);
        exit();
    }
    
    // Get the adoption request details
    $stmt = $pdo->prepare("
        SELECT ar.*, p.name as pet_name, p.id as pet_id, u.email as user_email, u.full_name as user_name
        FROM adoption_requests ar 
        JOIN pets p ON ar.pet_id = p.id 
        JOIN users u ON ar.user_id = u.id 
        WHERE ar.id = ? AND ar.status = 'Pending'
    ");
    $stmt->execute([$request_id]);
    $request = $stmt->fetch();
    
    if (!$request) {
        echo json_encode(['success' => false, 'message' => 'Adoption request not found or already processed']);
        exit();
    }
    
    if ($action === 'approve') {
        // Start transaction
        $pdo->beginTransaction();
        
        try {
            // Update adoption request status
            $stmt = $pdo->prepare("UPDATE adoption_requests SET status = 'Approved', approval_date = NOW() WHERE id = ?");
            $stmt->execute([$request_id]);
            
            // Update pet status to adopted
            $stmt = $pdo->prepare("UPDATE pets SET status = 'Adopted' WHERE id = ?");
            $stmt->execute([$request['pet_id']]);
            
            // Reject all other pending requests for this pet
            $stmt = $pdo->prepare("UPDATE adoption_requests SET status = 'Rejected', notes = 'Pet has been adopted by another family' WHERE pet_id = ? AND id != ? AND status = 'Pending'");
            $stmt->execute([$request['pet_id'], $request_id]);
            
            $pdo->commit();
            
            echo json_encode([
                'success' => true, 
                'message' => 'Adoption request approved successfully!'
            ]);
            
        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
        
    } elseif ($action === 'reject') {
        $reason = $_POST['reason'] ?? '';
        
        // Update adoption request status
        $stmt = $pdo->prepare("UPDATE adoption_requests SET status = 'Rejected', notes = ? WHERE id = ?");
        $stmt->execute([$reason, $request_id]);
        
        // Check if there are other pending requests for this pet
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM adoption_requests WHERE pet_id = ? AND status = 'Pending'");
        $stmt->execute([$request['pet_id']]);
        $pending_count = $stmt->fetchColumn();
        
        // If no other pending requests, make pet available again
        if ($pending_count == 0) {
            $stmt = $pdo->prepare("UPDATE pets SET status = 'Available' WHERE id = ?");
            $stmt->execute([$request['pet_id']]);
        }
        
        echo json_encode([
            'success' => true, 
            'message' => 'Adoption request rejected'
        ]);
        
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
    
} catch (Exception $e) {
    error_log('Adoption management error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred. Please try again.']);
}
?>
