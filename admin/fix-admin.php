<?php
// Script to check and fix admin user password
require_once '../config/database.php';

echo "<style>
body { font-family: Arial, sans-serif; margin: 20px; }
h2, h3 { color: #333; }
.success { color: #28a745; }
.error { color: #dc3545; }
.info { color: #007bff; }
.code { background: #f8f9fa; padding: 10px; border-radius: 5px; font-family: monospace; }
</style>";

echo "<h2>🔧 Admin User Debug & Fix Tool</h2>";

try {
    // First, let's check if the users table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'users'");
    if ($stmt->rowCount() == 0) {
        echo "<div class='error'>❌ Users table doesn't exist! Please import the database first.</div>";
        echo "<p>Go to phpMyAdmin and import: <code>database/pet_adoption.sql</code></p>";
        exit;
    }

    // Check current admin user
    echo "<h3>🔍 Checking Current Admin User...</h3>";
    $stmt = $pdo->prepare("SELECT id, username, email, password, full_name, user_type FROM users WHERE username = 'admin' OR email = 'admin@petadoption.com'");
    $stmt->execute();
    $admin = $stmt->fetch();
    
    if ($admin) {
        echo "<div class='info'>📋 Current Admin User Found:</div>";
        echo "<div class='code'>";
        echo "ID: " . $admin['id'] . "<br>";
        echo "Username: " . $admin['username'] . "<br>";
        echo "Email: " . $admin['email'] . "<br>";
        echo "Full Name: " . $admin['full_name'] . "<br>";
        echo "User Type: " . $admin['user_type'] . "<br>";
        echo "Password Hash: " . substr($admin['password'], 0, 30) . "...<br>";
        echo "</div>";
        
        // Test password verification
        echo "<h3>🔐 Testing Password Verification...</h3>";
        $test_password = 'admin123';
        if (password_verify($test_password, $admin['password'])) {
            echo "<div class='success'>✅ Password 'admin123' verification: SUCCESS</div>";
            echo "<div class='success'>🎉 Admin login should work perfectly!</div>";
        } else {
            echo "<div class='error'>❌ Password 'admin123' verification: FAILED</div>";
            echo "<div class='info'>🔧 Generating new password hash...</div>";
            
            // Generate new password hash
            $new_hash = password_hash($test_password, PASSWORD_DEFAULT);
            echo "<div class='code'>New hash: " . $new_hash . "</div>";
            
            // Update password
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            if ($stmt->execute([$new_hash, $admin['id']])) {
                echo "<div class='success'>✅ Password updated successfully!</div>";
                
                // Verify the update worked
                $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
                $stmt->execute([$admin['id']]);
                $updated_user = $stmt->fetch();
                
                if (password_verify($test_password, $updated_user['password'])) {
                    echo "<div class='success'>✅ Password verification after update: SUCCESS</div>";
                } else {
                    echo "<div class='error'>❌ Password verification after update: STILL FAILED</div>";
                }
            } else {
                echo "<div class='error'>❌ Failed to update password</div>";
            }
        }
    } else {
        echo "<div class='error'>❌ Admin User Not Found!</div>";
        echo "<div class='info'>🔧 Creating admin user...</div>";
        
        // Create admin user
        $password_hash = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("
            INSERT INTO users (username, email, password, full_name, user_type) 
            VALUES ('admin', 'admin@petadoption.com', ?, 'System Administrator', 'admin')
        ");
        
        if ($stmt->execute([$password_hash])) {
            echo "<div class='success'>✅ Admin user created successfully!</div>";
            echo "<div class='code'>";
            echo "Username: admin<br>";
            echo "Password: admin123<br>";
            echo "Email: admin@petadoption.com<br>";
            echo "</div>";
        } else {
            echo "<div class='error'>❌ Failed to create admin user</div>";
        }
    }
    
    echo "<h3>🧪 Final Test - Simulating Login Process...</h3>";
    
    // Simulate the exact login process
    $username = 'admin';
    $password = 'admin123';
    
    $stmt = $pdo->prepare("SELECT id, username, password, full_name, user_type FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $username]);
    $user = $stmt->fetch();
    
    if ($user) {
        echo "<div class='info'>👤 User found in database</div>";
        if (password_verify($password, $user['password'])) {
            echo "<div class='success'>✅ Login simulation: SUCCESS</div>";
            echo "<div class='success'>🎉 You can now login with admin/admin123</div>";
        } else {
            echo "<div class='error'>❌ Login simulation: FAILED</div>";
            echo "<div class='error'>🚨 There's still an issue with password verification</div>";
        }
    } else {
        echo "<div class='error'>❌ User not found in login simulation</div>";
    }
    
    echo "<hr>";
    echo "<h3>🚀 Next Steps:</h3>";
    echo "<div class='code'>";
    echo "1. Go to: <a href='../login.php'>Login Page</a><br>";
    echo "2. Use Username: <strong>admin</strong><br>";
    echo "3. Use Password: <strong>admin123</strong><br>";
    echo "4. After login: <a href='dashboard.php'>Admin Dashboard</a><br>";
    echo "</div>";
    
    echo "<p><strong>If login still fails:</strong> Clear your browser cache and try again.</p>";
    
} catch (Exception $e) {
    echo "<div class='error'>❌ Database Error: " . $e->getMessage() . "</div>";
    echo "<p>Make sure:</p>";
    echo "<ul>";
    echo "<li>XAMPP MySQL is running</li>";
    echo "<li>Database 'pet_adoption' exists</li>";
    echo "<li>Tables are properly imported</li>";
    echo "</ul>";
}
?>
