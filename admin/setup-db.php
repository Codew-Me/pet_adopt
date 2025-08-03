<?php
// Script to create the contact_messages table if it doesn't exist
require_once '../config/database.php';

try {
    // Create contact_messages table if it doesn't exist
    $sql = "CREATE TABLE IF NOT EXISTS contact_messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        phone VARCHAR(20),
        subject VARCHAR(255) NOT NULL,
        message TEXT NOT NULL,
        status ENUM('unread', 'read', 'replied') DEFAULT 'unread',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        replied_at TIMESTAMP NULL,
        admin_reply TEXT
    )";
    
    $pdo->exec($sql);
    
    echo "✅ Contact messages table created successfully!<br>";
    echo "✅ Database setup complete!<br>";
    echo "<a href='dashboard.php'>Go to Admin Dashboard</a>";
    
} catch (Exception $e) {
    echo "❌ Error creating table: " . $e->getMessage();
}
?>
