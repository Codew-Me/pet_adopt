<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Pet Adoption Center</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php 
    require_once 'config/database.php';
    requireLogin(); // Only logged-in users can access this page
    
    $user_id = $_SESSION['user_id'];
    
    // Get user's adoption requests
    $stmt = $pdo->prepare("
        SELECT ar.*, p.name as pet_name, p.image_url, p.species, p.breed 
        FROM adoption_requests ar 
        JOIN pets p ON ar.pet_id = p.id 
        WHERE ar.user_id = ? 
        ORDER BY ar.request_date DESC
    ");
    $stmt->execute([$user_id]);
    $adoption_requests = $stmt->fetchAll();
    
    // Get user info
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
    
    include 'includes/header.php'; 
    ?>

    <div class="dashboard-container">
        <div class="container">
            <div class="dashboard-header">
                <h1><i class="fas fa-user"></i> Welcome, <?php echo htmlspecialchars($user['full_name']); ?>!</h1>
                <p>Manage your pet adoption journey</p>
            </div>
            
            <div class="dashboard-content">
                <!-- User Profile Summary -->
                <div class="profile-summary">
                    <h2><i class="fas fa-user-circle"></i> Profile Information</h2>
                    <div class="profile-info">
                        <div class="info-item">
                            <strong>Name:</strong> <?php echo htmlspecialchars($user['full_name']); ?>
                        </div>
                        <div class="info-item">
                            <strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?>
                        </div>
                        <div class="info-item">
                            <strong>Phone:</strong> <?php echo $user['phone'] ? htmlspecialchars($user['phone']) : 'Not provided'; ?>
                        </div>
                        <div class="info-item">
                            <strong>Member since:</strong> <?php echo date('F j, Y', strtotime($user['created_at'])); ?>
                        </div>
                    </div>
                    <a href="edit-profile.php" class="btn btn-secondary">
                        <i class="fas fa-edit"></i> Edit Profile
                    </a>
                </div>
                
                <!-- Quick Actions -->
                <div class="quick-actions">
                    <h2><i class="fas fa-bolt"></i> Quick Actions</h2>
                    <div class="actions-grid">
                        <a href="pets.php" class="action-card">
                            <i class="fas fa-search"></i>
                            <h3>Browse Pets</h3>
                            <p>Find your perfect companion</p>
                        </a>
                        
                        <a href="#favorites" class="action-card">
                            <i class="fas fa-heart"></i>
                            <h3>Favorites</h3>
                            <p>View saved pets</p>
                        </a>
                        
                        <a href="adoption-tips.php" class="action-card">
                            <i class="fas fa-lightbulb"></i>
                            <h3>Adoption Tips</h3>
                            <p>Learn about pet care</p>
                        </a>
                        
                        <a href="contact.php" class="action-card">
                            <i class="fas fa-phone"></i>
                            <h3>Contact Us</h3>
                            <p>Get help and support</p>
                        </a>
                    </div>
                </div>
                
                <!-- Adoption Requests -->
                <div class="adoption-requests">
                    <h2><i class="fas fa-file-alt"></i> Your Adoption Requests</h2>
                    
                    <?php if (empty($adoption_requests)): ?>
                        <div class="no-requests">
                            <i class="fas fa-paw"></i>
                            <h3>No adoption requests yet</h3>
                            <p>When you find a pet you'd like to adopt, your requests will appear here.</p>
                            <a href="pets.php" class="btn btn-primary">
                                <i class="fas fa-search"></i> Browse Available Pets
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="requests-list">
                            <?php foreach ($adoption_requests as $request): ?>
                            <div class="request-card">
                                <div class="pet-image">
                                    <img src="<?php echo $request['image_url']; ?>" alt="<?php echo htmlspecialchars($request['pet_name']); ?>">
                                </div>
                                
                                <div class="request-info">
                                    <h3><?php echo htmlspecialchars($request['pet_name']); ?></h3>
                                    <p class="pet-breed"><?php echo htmlspecialchars($request['breed']); ?></p>
                                    <p class="request-date">
                                        <i class="fas fa-calendar"></i> 
                                        Requested on <?php echo date('F j, Y', strtotime($request['request_date'])); ?>
                                    </p>
                                    
                                    <div class="request-notes">
                                        <strong>Your message:</strong>
                                        <p><?php echo nl2br(htmlspecialchars(substr($request['notes'], 0, 200))); ?><?php echo strlen($request['notes']) > 200 ? '...' : ''; ?></p>
                                    </div>
                                </div>
                                
                                <div class="request-status">
                                    <span class="status-badge status-<?php echo strtolower($request['status']); ?>">
                                        <?php echo $request['status']; ?>
                                    </span>
                                    
                                    <?php if ($request['status'] === 'Pending'): ?>
                                        <p class="status-text">We're reviewing your request and will contact you soon!</p>
                                    <?php elseif ($request['status'] === 'Approved'): ?>
                                        <p class="status-text">
                                            <i class="fas fa-check-circle"></i> 
                                            Congratulations! Your adoption was approved on <?php echo date('F j, Y', strtotime($request['approval_date'])); ?>
                                        </p>
                                    <?php else: ?>
                                        <p class="status-text">
                                            <i class="fas fa-times-circle"></i> 
                                            Unfortunately, this request was not approved. Don't give up - there are many other pets looking for homes!
                                        </p>
                                    <?php endif; ?>
                                    
                                    <div class="request-actions">
                                        <a href="pet-details.php?id=<?php echo $request['pet_id']; ?>" class="btn btn-secondary btn-small">
                                            <i class="fas fa-eye"></i> View Pet
                                        </a>
                                        
                                        <?php if ($request['status'] === 'Pending'): ?>
                                            <button class="btn btn-danger btn-small" onclick="cancelRequest(<?php echo $request['id']; ?>)">
                                                <i class="fas fa-times"></i> Cancel Request
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <style>
    .dashboard-container {
        background: #f8f9fa;
        min-height: 80vh;
        padding: 2rem 0;
    }

    .dashboard-header {
        text-align: center;
        margin-bottom: 3rem;
    }

    .dashboard-header h1 {
        color: #333;
        font-size: 2.5rem;
        margin-bottom: 0.5rem;
    }

    .dashboard-header p {
        color: #666;
        font-size: 1.1rem;
    }

    .dashboard-content {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 2rem;
        margin-bottom: 3rem;
    }

    .profile-summary {
        background: white;
        border-radius: 10px;
        padding: 2rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        height: fit-content;
    }

    .profile-summary h2 {
        color: #333;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .profile-info {
        margin-bottom: 2rem;
    }

    .info-item {
        margin-bottom: 1rem;
        padding: 0.75rem;
        background: #f8f9fa;
        border-radius: 5px;
    }

    .info-item strong {
        color: #333;
        margin-right: 0.5rem;
    }

    .quick-actions {
        grid-column: 1 / -1;
        background: white;
        border-radius: 10px;
        padding: 2rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        margin-bottom: 2rem;
    }

    .quick-actions h2 {
        color: #333;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .actions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
    }

    .action-card {
        text-align: center;
        padding: 1.5rem;
        background: #f8f9fa;
        border-radius: 10px;
        text-decoration: none;
        color: inherit;
        transition: all 0.3s ease;
    }

    .action-card:hover {
        background: #667eea;
        color: white;
        text-decoration: none;
        transform: translateY(-2px);
    }

    .action-card i {
        font-size: 2rem;
        color: #667eea;
        margin-bottom: 1rem;
        display: block;
        transition: color 0.3s ease;
    }

    .action-card:hover i {
        color: white;
    }

    .action-card h3 {
        margin-bottom: 0.5rem;
        font-size: 1.1rem;
    }

    .action-card p {
        font-size: 0.9rem;
        color: #666;
        margin: 0;
    }

    .action-card:hover p {
        color: #f0f0f0;
    }

    .adoption-requests {
        grid-column: 1 / -1;
        background: white;
        border-radius: 10px;
        padding: 2rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .adoption-requests h2 {
        color: #333;
        margin-bottom: 2rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .no-requests {
        text-align: center;
        padding: 3rem;
        color: #666;
    }

    .no-requests i {
        font-size: 4rem;
        color: #ddd;
        margin-bottom: 1rem;
    }

    .no-requests h3 {
        margin-bottom: 1rem;
        color: #333;
    }

    .requests-list {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .request-card {
        display: grid;
        grid-template-columns: 120px 1fr auto;
        gap: 1.5rem;
        padding: 1.5rem;
        background: #f8f9fa;
        border-radius: 10px;
        align-items: start;
    }

    .pet-image {
        width: 120px;
        height: 120px;
        border-radius: 10px;
        overflow: hidden;
    }

    .pet-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .request-info h3 {
        color: #333;
        margin-bottom: 0.25rem;
        font-size: 1.3rem;
    }

    .pet-breed {
        color: #667eea;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .request-date {
        color: #666;
        font-size: 0.9rem;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .request-notes {
        margin-top: 1rem;
    }

    .request-notes strong {
        color: #333;
        display: block;
        margin-bottom: 0.5rem;
    }

    .request-notes p {
        color: #666;
        line-height: 1.5;
        font-size: 0.9rem;
    }

    .request-status {
        text-align: center;
        min-width: 200px;
    }

    .status-badge {
        display: inline-block;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 1rem;
    }

    .status-pending {
        background: #fff3cd;
        color: #856404;
    }

    .status-approved {
        background: #d4edda;
        color: #155724;
    }

    .status-rejected {
        background: #f8d7da;
        color: #721c24;
    }

    .status-text {
        font-size: 0.9rem;
        color: #666;
        margin-bottom: 1rem;
        line-height: 1.4;
    }

    .request-actions {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .btn-small {
        padding: 0.5rem 1rem;
        font-size: 0.8rem;
    }

    @media (max-width: 768px) {
        .dashboard-content {
            grid-template-columns: 1fr;
        }

        .request-card {
            grid-template-columns: 80px 1fr;
            grid-template-rows: auto auto;
        }

        .pet-image {
            width: 80px;
            height: 80px;
        }

        .request-status {
            grid-column: 1 / -1;
            margin-top: 1rem;
            text-align: left;
        }

        .request-actions {
            flex-direction: row;
            flex-wrap: wrap;
        }
    }
    </style>

    <script>
    function cancelRequest(requestId) {
        if (confirm('Are you sure you want to cancel this adoption request?')) {
            fetch('api/cancel-adoption.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `request_id=${requestId}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
            });
        }
    }
    </script>
</body>
</html>
