<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Adoption App - Setup Complete!</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 2rem;
            background: #f5f5f5;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 2rem;
        }
        .status {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 1rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .success { border-left: 5px solid #28a745; }
        .info { border-left: 5px solid #17a2b8; }
        .nav-links {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 2rem;
        }
        .nav-link {
            background: white;
            padding: 1rem;
            text-align: center;
            text-decoration: none;
            color: #333;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        .nav-link:hover {
            transform: translateY(-2px);
            text-decoration: none;
            color: #667eea;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🐾 Pet Adoption App</h1>
        <p>Setup Complete - All Pages Created Successfully!</p>
    </div>

    <div class="status success">
        <h3>✅ Application Status: Ready</h3>
        <p>All pages and functionality have been successfully created and are ready to use.</p>
    </div>

    <div class="status info">
        <h3>📋 What's Included:</h3>
        <ul>
            <li><strong>Homepage</strong> - Beautiful landing page with featured pets</li>
            <li><strong>Browse Pets</strong> - Complete pet listing with search and filters</li>
            <li><strong>Pet Details</strong> - Individual pet information pages</li>
            <li><strong>About Us</strong> - Company information and team</li>
            <li><strong>Contact Us</strong> - Contact form and information</li>
            <li><strong>User System</strong> - Login, registration, and dashboard</li>
            <li><strong>Admin Panel</strong> - Complete admin dashboard</li>
            <li><strong>Database</strong> - MySQL schema with sample data</li>
        </ul>
    </div>

    <div class="status info">
        <h3>🔧 Setup Instructions:</h3>
        <ol>
            <li>Make sure XAMPP is running (Apache + MySQL)</li>
            <li>Import <code>database/pet_adoption.sql</code> into phpMyAdmin</li>
            <li>Visit the homepage to start using the application</li>
        </ol>
    </div>

    <div class="status success">
        <h3>🔑 Default Login Credentials:</h3>
        <p><strong>Admin Account:</strong><br>
        Username: <code>admin</code><br>
        Password: <code>admin123</code></p>
    </div>

    <div class="nav-links">
        <a href="index.php" class="nav-link">
            <strong>🏠 Homepage</strong><br>
            Main landing page
        </a>
        
        <a href="pets.php" class="nav-link">
            <strong>🔍 Browse Pets</strong><br>
            View all available pets
        </a>
        
        <a href="about.php" class="nav-link">
            <strong>ℹ️ About Us</strong><br>
            Learn about our mission
        </a>
        
        <a href="contact.php" class="nav-link">
            <strong>📞 Contact</strong><br>
            Get in touch with us
        </a>
        
        <a href="login.php" class="nav-link">
            <strong>🔐 Login</strong><br>
            User authentication
        </a>
        
        <a href="register.php" class="nav-link">
            <strong>📝 Register</strong><br>
            Create new account
        </a>
        
        <a href="admin/dashboard.php" class="nav-link">
            <strong>⚙️ Admin Panel</strong><br>
            Management dashboard
        </a>
        
        <a href="dashboard.php" class="nav-link">
            <strong>👤 User Dashboard</strong><br>
            User profile and requests
        </a>
    </div>

    <div class="status info" style="margin-top: 2rem;">
        <h3>📱 Features Included:</h3>
        <ul>
            <li>Responsive design (mobile-friendly)</li>
            <li>Advanced pet filtering and search</li>
            <li>Secure user authentication</li>
            <li>Adoption request system</li>
            <li>Admin management tools</li>
            <li>Beautiful UI with animations</li>
            <li>Contact form with validation</li>
            <li>Pagination for large datasets</li>
        </ul>
    </div>

    <?php
    // Test database connection
    try {
        require_once 'config/database.php';
        echo '<div class="status success"><h3>✅ Database Connection: Successful</h3><p>Database is connected and ready to use.</p></div>';
    } catch (Exception $e) {
        echo '<div class="status" style="border-left: 5px solid #dc3545;"><h3>❌ Database Connection: Failed</h3><p>Please check your database configuration and ensure the database is imported.</p></div>';
    }
    ?>
</body>
</html>
