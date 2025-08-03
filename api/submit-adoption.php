<?php
require_once '../config/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit();
}

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Please log in to submit an adoption request']);
    exit();
}

try {
    $pet_id = intval($_POST['pet_id']);
    $notes = trim($_POST['notes']);
    $user_id = $_SESSION['user_id'];
    
    if (empty($pet_id) || empty($notes)) {
        echo json_encode(['success' => false, 'message' => 'Pet ID and notes are required']);
        exit();
    }
    
    // Check if pet exists and is available
    $stmt = $pdo->prepare("SELECT id, name, status FROM pets WHERE id = ?");
    $stmt->execute([$pet_id]);
    $pet = $stmt->fetch();
    
    if (!$pet) {
        echo json_encode(['success' => false, 'message' => 'Pet not found']);
        exit();
    }
    
    if ($pet['status'] !== 'Available') {
        echo json_encode(['success' => false, 'message' => 'This pet is no longer available for adoption']);
        exit();
    }
    
    // Check if user already has a pending request for this pet
    $stmt = $pdo->prepare("SELECT id FROM adoption_requests WHERE user_id = ? AND pet_id = ? AND status = 'Pending'");
    $stmt->execute([$user_id, $pet_id]);
    
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'You already have a pending request for this pet']);
        exit();
    }
    
    // Create adoption request
    $stmt = $pdo->prepare("INSERT INTO adoption_requests (user_id, pet_id, notes) VALUES (?, ?, ?)");
    $result = $stmt->execute([$user_id, $pet_id, $notes]);
    
    if ($result) {
        // Update pet status to pending
        $stmt = $pdo->prepare("UPDATE pets SET status = 'Pending' WHERE id = ?");
        $stmt->execute([$pet_id]);
        
        echo json_encode([
            'success' => true, 
            'message' => 'Adoption request submitted successfully! We will contact you soon.'
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to submit adoption request']);
    }
    
} catch (Exception $e) {
    error_log('Adoption request error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred. Please try again.']);
}
?>
