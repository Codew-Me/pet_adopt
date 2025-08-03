<?php
require_once '../config/database.php';
requireAdmin(); // Only admins can access this page

// Get comprehensive statistics
$stats = [];

try {
    // Total pets
    $stmt = $pdo->query("SELECT COUNT(*) FROM pets");
    $stats['total_pets'] = $stmt->fetchColumn();

    // Available pets
    $stmt = $pdo->query("SELECT COUNT(*) FROM pets WHERE status = 'Available'");
    $stats['available_pets'] = $stmt->fetchColumn();

    // Adopted pets
    $stmt = $pdo->query("SELECT COUNT(*) FROM pets WHERE status = 'Adopted'");
    $stats['adopted_pets'] = $stmt->fetchColumn();

    // Pending requests
    $stmt = $pdo->query("SELECT COUNT(*) FROM adoption_requests WHERE status = 'Pending'");
    $stats['pending_requests'] = $stmt->fetchColumn();

    // Total users
    $stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE user_type = 'user'");
    $stats['total_users'] = $stmt->fetchColumn();

    // Contact messages count (with error handling)
    try {
        $stmt = $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE status = 'unread'");
        $stats['unread_messages'] = $stmt->fetchColumn();
    } catch (Exception $e) {
        $stats['unread_messages'] = 0;
    }

    // Recent adoption requests
    $stmt = $pdo->query("
        SELECT ar.*, p.name as pet_name, p.image_url, u.full_name as user_name, u.email, u.phone
        FROM adoption_requests ar 
        JOIN pets p ON ar.pet_id = p.id 
        JOIN users u ON ar.user_id = u.id 
        WHERE ar.status = 'Pending' 
        ORDER BY ar.request_date DESC 
        LIMIT 5
    ");
    $recent_requests = $stmt->fetchAll();

    // Recent contact messages (with error handling)
    try {
        $stmt = $pdo->query("
            SELECT * FROM contact_messages 
            WHERE status = 'unread' 
            ORDER BY created_at DESC 
            LIMIT 5
        ");
        $recent_messages = $stmt->fetchAll();
    } catch (Exception $e) {
        $recent_messages = [];
    }
} catch (Exception $e) {
    // If there's a database error, set default values
    $stats = [
        'total_pets' => 0,
        'available_pets' => 0,
        'adopted_pets' => 0,
        'pending_requests' => 0,
        'total_users' => 0,
        'unread_messages' => 0
    ];
    $recent_requests = [];
    $recent_messages = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Pet Adoption Center</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        .admin-sidebar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            color: #2d3748;
            width: 280px;
            min-height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            padding: 0;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border-right: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .sidebar-header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 2rem;
            text-align: center;
            border-radius: 0 0 2rem 0;
            position: relative;
            overflow: hidden;
        }
        
        .sidebar-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            50% { transform: translate(-20px, -20px) rotate(180deg); }
        }
        
        .sidebar-header h2 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            position: relative;
            z-index: 2;
        }
        
        .sidebar-header p {
            opacity: 0.9;
            font-size: 0.9rem;
            position: relative;
            z-index: 2;
        }
        
        .admin-content {
            margin-left: 280px;
            padding: 2rem;
            background: transparent;
            min-height: 100vh;
        }
        
        .admin-nav {
            list-style: none;
            padding: 2rem 0;
            margin: 0;
        }
        
        .admin-nav li {
            margin-bottom: 0.5rem;
            padding: 0 1rem;
        }
        
        .admin-nav a {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem 1.5rem;
            color: #4a5568;
            text-decoration: none;
            border-radius: 1rem;
            transition: all 0.3s ease;
            font-weight: 500;
            position: relative;
            overflow: hidden;
        }
        
        .admin-nav a::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(102, 126, 234, 0.1), transparent);
            transition: left 0.5s;
        }
        
        .admin-nav a:hover::before {
            left: 100%;
        }
        
        .admin-nav a:hover,
        .admin-nav a.active {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            transform: translateX(5px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }
        
        .admin-nav a i {
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
        }
        
        .page-header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 2rem;
            border-radius: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .page-header h1 {
            color: #2d3748;
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .page-header p {
            color: #718096;
            margin-top: 0.5rem;
        }
        
        .stats-dashboard {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }
        
        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 2.5rem;
            border-radius: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.2);
            position: relative;
            overflow: hidden;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
        }
        
        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
        
        .stat-card i {
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: block;
        }
        
        .stat-card h3 {
            font-size: 3rem;
            margin-bottom: 0.5rem;
            color: #2d3748;
            font-weight: 700;
        }
        
        .stat-card p {
            color: #718096;
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 1.5rem;
        }
        
        .stat-card .btn {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border: none;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-block;
        }
        
        .stat-card .btn:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .admin-section {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 2.5rem;
            border-radius: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 2px solid #e2e8f0;
        }
        
        .section-header h2 {
            color: #2d3748;
            font-size: 1.8rem;
            font-weight: 700;
        }
        
        .section-header h2 i {
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-right: 0.5rem;
        }
        
        .table-responsive {
            overflow-x: auto;
            border-radius: 1rem;
        }
        
        .admin-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
            background: white;
            border-radius: 1rem;
            overflow: hidden;
        }
        
        .admin-table th,
        .admin-table td {
            padding: 1.25rem;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .admin-table th {
            background: linear-gradient(135deg, #f7fafc, #edf2f7);
            font-weight: 700;
            color: #2d3748;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .admin-table tbody tr {
            transition: all 0.3s ease;
        }
        
        .admin-table tbody tr:hover {
            background: #f7fafc;
            transform: scale(1.01);
        }
        
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .status-pending { 
            background: linear-gradient(135deg, #fed7d7, #feb2b2);
            color: #c53030;
        }
        .status-approved { 
            background: linear-gradient(135deg, #c6f6d5, #9ae6b4);
            color: #276749;
        }
        .status-rejected { 
            background: linear-gradient(135deg, #fed7d7, #fc8181);
            color: #742a2a;
        }
        .status-available { 
            background: linear-gradient(135deg, #bee3f8, #90cdf4);
            color: #2a69ac;
        }
        .status-adopted { 
            background: linear-gradient(135deg, #c6f6d5, #68d391);
            color: #22543d;
        }
        
        .action-buttons {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        
        .btn {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border: none;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            font-size: 0.9rem;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            color: white;
            text-decoration: none;
        }
        
        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.8rem;
        }
        
        .btn-success {
            background: linear-gradient(135deg, #48bb78, #38a169);
        }
        
        .btn-success:hover {
            box-shadow: 0 5px 15px rgba(72, 187, 120, 0.4);
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #f56565, #e53e3e);
        }
        
        .btn-danger:hover {
            box-shadow: 0 5px 15px rgba(245, 101, 101, 0.4);
        }
        
        .btn-warning {
            background: linear-gradient(135deg, #ed8936, #dd6b20);
        }
        
        .btn-warning:hover {
            box-shadow: 0 5px 15px rgba(237, 137, 54, 0.4);
        }
        
        .btn-info {
            background: linear-gradient(135deg, #4299e1, #3182ce);
        }
        
        .btn-info:hover {
            box-shadow: 0 5px 15px rgba(66, 153, 225, 0.4);
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #a0aec0, #718096);
        }
        
        .btn-secondary:hover {
            box-shadow: 0 5px 15px rgba(160, 174, 192, 0.4);
        }
        
        .quick-actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }
        
        .quick-action-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 2.5rem;
            border-radius: 2rem;
            text-align: center;
            color: #2d3748;
            text-decoration: none;
            transition: all 0.3s ease;
            border: 1px solid rgba(255,255,255,0.3);
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .quick-action-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
        }
        
        .quick-action-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(102, 126, 234, 0.1), transparent);
            transition: left 0.5s;
        }
        
        .quick-action-card:hover::after {
            left: 100%;
        }
        
        .quick-action-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            color: #2d3748;
            text-decoration: none;
        }
        
        .quick-action-card i {
            font-size: 3rem;
            margin-bottom: 1.5rem;
            display: block;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .quick-action-card h3 {
            color: #2d3748;
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 0.75rem;
        }
        
        .quick-action-card p {
            color: #718096;
            font-size: 0.95rem;
            line-height: 1.5;
        }
        
        .pet-image {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #e2e8f0;
            transition: all 0.3s ease;
        }
        
        .pet-image:hover {
            transform: scale(1.1);
            border-color: #667eea;
        }
        
        .no-data {
            text-align: center;
            padding: 3rem;
            color: #718096;
        }
        
        .no-data i {
            font-size: 4rem;
            margin-bottom: 1rem;
            color: #e2e8f0;
        }
        
        .loading-animation {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid #f3f3f3;
            border-top: 3px solid #667eea;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .notification-dot {
            position: absolute;
            top: -5px;
            right: -5px;
            background: linear-gradient(135deg, #f56565, #e53e3e);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        
        @media (max-width: 1024px) {
            .admin-sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
                z-index: 1000;
            }
            
            .admin-content {
                margin-left: 0;
            }
            
            .admin-sidebar.mobile-open {
                transform: translateX(0);
            }
            
            .mobile-menu-btn {
                position: fixed;
                top: 1rem;
                left: 1rem;
                z-index: 1001;
                background: rgba(255, 255, 255, 0.9);
                border: none;
                padding: 0.75rem;
                border-radius: 50%;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
                cursor: pointer;
            }
            
            .stats-dashboard {
                grid-template-columns: 1fr;
            }
            
            .page-header {
                flex-direction: column;
                text-align: center;
                gap: 1rem;
            }
        }
        
        @media (max-width: 768px) {
            .admin-content {
                padding: 1rem;
            }
            
            .quick-actions-grid {
                grid-template-columns: 1fr;
            }
            
            .action-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <!-- Mobile Menu Button -->
    <button class="mobile-menu-btn" onclick="toggleMobileMenu()" style="display: none;">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Admin Sidebar -->
    <nav class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-header">
            <h2><i class="fas fa-paw"></i> Pet Admin</h2>
            <p>Welcome, <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Admin'); ?></p>
        </div>
        <ul class="admin-nav">
            <li><a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="manage-pets.php"><i class="fas fa-paw"></i> Manage Pets</a></li>
            <li><a href="adoption-requests.php">
                <i class="fas fa-heart"></i> Adoption Requests
                <?php if($stats['pending_requests'] > 0): ?>
                    <span class="notification-dot"><?php echo $stats['pending_requests']; ?></span>
                <?php endif; ?>
            </a></li>
            <li><a href="contact-messages.php">
                <i class="fas fa-envelope"></i> Contact Messages
                <?php if($stats['unread_messages'] > 0): ?>
                    <span class="notification-dot"><?php echo $stats['unread_messages']; ?></span>
                <?php endif; ?>
            </a></li>
            <li><a href="manage-users.php"><i class="fas fa-users"></i> Manage Users</a></li>
            <li><a href="reports.php"><i class="fas fa-chart-bar"></i> Reports</a></li>
            <li style="margin-top: 2rem; border-top: 1px solid #e2e8f0; padding-top: 1rem;">
                <a href="../index.php"><i class="fas fa-home"></i> View Website</a>
            </li>
            <li><a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </nav>

    <!-- Admin Content -->
    <div class="admin-content">
        <!-- Header -->
        <div class="page-header">
            <div>
                <h1><i class="fas fa-tachometer-alt"></i> Dashboard</h1>
                <p>Manage your pet adoption center with style and efficiency</p>
            </div>
            <div style="text-align: right;">
                <div style="color: #718096; font-size: 0.9rem;">Last updated</div>
                <div style="color: #2d3748; font-weight: 600;"><?php echo date('M d, Y H:i'); ?></div>
            </div>
        </div>
        
        <!-- Stats Dashboard -->
        <div class="stats-dashboard">
            <div class="stat-card">
                <i class="fas fa-paw"></i>
                <h3><?php echo $stats['total_pets']; ?></h3>
                <p>Total Pets</p>
                <a href="manage-pets.php" class="btn">Manage Pets</a>
            </div>
            
            <div class="stat-card">
                <i class="fas fa-heart"></i>
                <h3><?php echo $stats['available_pets']; ?></h3>
                <p>Available for Adoption</p>
                <a href="manage-pets.php?status=available" class="btn">View Available</a>
            </div>
            
            <div class="stat-card">
                <i class="fas fa-home"></i>
                <h3><?php echo $stats['adopted_pets']; ?></h3>
                <p>Successfully Adopted</p>
                <a href="manage-pets.php?status=adopted" class="btn">View Adopted</a>
            </div>
            
            <div class="stat-card">
                <i class="fas fa-clock"></i>
                <h3><?php echo $stats['pending_requests']; ?></h3>
                <p>Pending Requests</p>
                <a href="adoption-requests.php" class="btn">Review Requests</a>
            </div>
            
            <div class="stat-card">
                <i class="fas fa-users"></i>
                <h3><?php echo $stats['total_users']; ?></h3>
                <p>Registered Users</p>
                <a href="manage-users.php" class="btn">Manage Users</a>
            </div>
            
            <div class="stat-card">
                <i class="fas fa-envelope"></i>
                <h3><?php echo $stats['unread_messages']; ?></h3>
                <p>Unread Messages</p>
                <a href="contact-messages.php" class="btn">Read Messages</a>
            </div>
        </div>

        <!-- Recent Adoption Requests -->
        <div class="admin-section">
            <div class="section-header">
                <h2><i class="fas fa-heart"></i> Recent Adoption Requests</h2>
                <a href="adoption-requests.php" class="btn">View All Requests</a>
            </div>
            
            <?php if (empty($recent_requests)): ?>
                <div class="no-data">
                    <i class="fas fa-heart"></i>
                    <h3>No Pending Requests</h3>
                    <p>All adoption requests have been processed!</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Pet</th>
                                <th>Applicant</th>
                                <th>Contact</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_requests as $request): ?>
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 1rem;">
                                        <img src="<?php echo htmlspecialchars($request['image_url']); ?>" 
                                             alt="<?php echo htmlspecialchars($request['pet_name']); ?>"
                                             class="pet-image">
                                        <strong><?php echo htmlspecialchars($request['pet_name']); ?></strong>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($request['user_name']); ?></td>
                                <td>
                                    <div style="font-size: 0.9rem;">
                                        <div><?php echo htmlspecialchars($request['email']); ?></div>
                                        <div style="color: #718096;"><?php echo htmlspecialchars($request['phone'] ?? 'N/A'); ?></div>
                                    </div>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($request['request_date'])); ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <button onclick="approveRequest(<?php echo $request['id']; ?>)" 
                                                class="btn btn-sm btn-success">
                                            <i class="fas fa-check"></i> Approve
                                        </button>
                                        <button onclick="rejectRequest(<?php echo $request['id']; ?>)" 
                                                class="btn btn-sm btn-danger">
                                            <i class="fas fa-times"></i> Reject
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <!-- Recent Contact Messages -->
        <div class="admin-section">
            <div class="section-header">
                <h2><i class="fas fa-envelope"></i> Recent Contact Messages</h2>
                <a href="contact-messages.php" class="btn">View All Messages</a>
            </div>
            
            <?php if (empty($recent_messages)): ?>
                <div class="no-data">
                    <i class="fas fa-envelope-open"></i>
                    <h3>No Unread Messages</h3>
                    <p>You're all caught up with customer inquiries!</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Subject</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_messages as $message): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($message['name']); ?></td>
                                <td><?php echo htmlspecialchars($message['email']); ?></td>
                                <td><?php echo htmlspecialchars(substr($message['subject'], 0, 50)) . (strlen($message['subject']) > 50 ? '...' : ''); ?></td>
                                <td><?php echo date('M d, Y', strtotime($message['created_at'])); ?></td>
                                <td>
                                    <a href="contact-messages.php?view=<?php echo $message['id']; ?>" 
                                       class="btn btn-sm">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <!-- Quick Actions -->
        <div class="admin-section" style="background: rgba(255, 255, 255, 0.98); border: 2px solid rgba(102, 126, 234, 0.1);">
            <div class="section-header">
                <h2><i class="fas fa-bolt"></i> Quick Actions</h2>
                <span style="color: #718096; font-size: 0.9rem;">Click to perform common tasks</span>
            </div>
            
            <div class="quick-actions-grid">
                <a href="manage-pets.php?action=add" class="quick-action-card">
                    <i class="fas fa-plus"></i>
                    <h3>Add New Pet</h3>
                    <p>Register a new pet for adoption</p>
                </a>
                <a href="adoption-requests.php" class="quick-action-card">
                    <i class="fas fa-heart"></i>
                    <h3>Review Requests</h3>
                    <p>Process pending adoptions</p>
                </a>
                <a href="contact-messages.php" class="quick-action-card">
                    <i class="fas fa-envelope"></i>
                    <h3>Check Messages</h3>
                    <p>Respond to customer inquiries</p>
                </a>
                <a href="reports.php" class="quick-action-card">
                    <i class="fas fa-chart-bar"></i>
                    <h3>View Reports</h3>
                    <p>Analyze adoption statistics</p>
                </a>
            </div>
        </div>
    </div>

    <script>
    function toggleMobileMenu() {
        const sidebar = document.getElementById('adminSidebar');
        sidebar.classList.toggle('mobile-open');
    }
    
    function approveRequest(requestId) {
        if (confirm('Are you sure you want to approve this adoption request?')) {
            const button = event.target;
            const originalText = button.innerHTML;
            button.innerHTML = '<div class="loading-animation"></div>';
            button.disabled = true;
            
            fetch('../api/manage-adoption.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=approve&request_id=${requestId}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                    button.innerHTML = originalText;
                    button.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
                button.innerHTML = originalText;
                button.disabled = false;
            });
        }
    }

    function rejectRequest(requestId) {
        const reason = prompt('Please provide a reason for rejection:');
        if (reason) {
            const button = event.target;
            const originalText = button.innerHTML;
            button.innerHTML = '<div class="loading-animation"></div>';
            button.disabled = true;
            
            fetch('../api/manage-adoption.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=reject&request_id=${requestId}&reason=${encodeURIComponent(reason)}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                    button.innerHTML = originalText;
                    button.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
                button.innerHTML = originalText;
                button.disabled = false;
            });
        }
    }
    
    // Mobile menu handling
    window.addEventListener('resize', function() {
        const sidebar = document.getElementById('adminSidebar');
        const mobileBtn = document.querySelector('.mobile-menu-btn');
        
        if (window.innerWidth <= 1024) {
            mobileBtn.style.display = 'block';
        } else {
            mobileBtn.style.display = 'none';
            sidebar.classList.remove('mobile-open');
        }
    });
    
    // Initial check
    if (window.innerWidth <= 1024) {
        document.querySelector('.mobile-menu-btn').style.display = 'block';
    }
    
    // Close mobile menu when clicking outside
    document.addEventListener('click', function(event) {
        const sidebar = document.getElementById('adminSidebar');
        const mobileBtn = document.querySelector('.mobile-menu-btn');
        
        if (!sidebar.contains(event.target) && !mobileBtn.contains(event.target)) {
            sidebar.classList.remove('mobile-open');
        }
    });
    </script>
