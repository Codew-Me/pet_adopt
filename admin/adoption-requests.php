<?php
require_once '../config/database.php';
requireAdmin();

// Handle adoption request actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $request_id = $_POST['request_id'] ?? '';
    
    if ($action === 'approve' && $request_id) {
        // Approve adoption request
        $stmt = $pdo->prepare("UPDATE adoption_requests SET status = 'Approved', approval_date = NOW() WHERE id = ?");
        if ($stmt->execute([$request_id])) {
            // Update pet status to adopted
            $stmt = $pdo->prepare("UPDATE pets SET status = 'Adopted' WHERE id = (SELECT pet_id FROM adoption_requests WHERE id = ?)");
            $stmt->execute([$request_id]);
            $success = "Adoption request approved successfully!";
        } else {
            $error = "Error approving request.";
        }
    } elseif ($action === 'reject' && $request_id) {
        // Reject adoption request
        $notes = $_POST['notes'] ?? '';
        $stmt = $pdo->prepare("UPDATE adoption_requests SET status = 'Rejected', notes = ? WHERE id = ?");
        if ($stmt->execute([$notes, $request_id])) {
            $success = "Adoption request rejected.";
        } else {
            $error = "Error rejecting request.";
        }
    }
}

// Get filters
$status_filter = $_GET['status'] ?? '';
$search = $_GET['search'] ?? '';

// Build query
$where_conditions = [];
$params = [];

if ($status_filter) {
    $where_conditions[] = "ar.status = ?";
    $params[] = $status_filter;
}

if ($search) {
    $where_conditions[] = "(p.name LIKE ? OR u.full_name LIKE ? OR u.email LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$where_clause = '';
if (!empty($where_conditions)) {
    $where_clause = 'WHERE ' . implode(' AND ', $where_conditions);
}

// Get adoption requests
$stmt = $pdo->prepare("
    SELECT ar.*, p.name as pet_name, p.image_url, p.breed, p.species,
           u.full_name as user_name, u.email, u.phone, u.address
    FROM adoption_requests ar 
    JOIN pets p ON ar.pet_id = p.id 
    JOIN users u ON ar.user_id = u.id 
    $where_clause 
    ORDER BY ar.request_date DESC
");
$stmt->execute($params);
$requests = $stmt->fetchAll();

// Get statistics
$stats = [];
$stmt = $pdo->query("SELECT COUNT(*) FROM adoption_requests WHERE status = 'Pending'");
$stats['pending'] = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM adoption_requests WHERE status = 'Approved'");
$stats['approved'] = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM adoption_requests WHERE status = 'Rejected'");
$stats['rejected'] = $stmt->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adoption Requests - Admin Dashboard</title>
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
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .page-header h1 {
            color: #2d3748;
            font-size: 2.2rem;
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
        
        .alert {
            padding: 1rem 1.5rem;
            border-radius: 1rem;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-weight: 500;
            backdrop-filter: blur(10px);
        }
        
        .alert-success {
            background: rgba(72, 187, 120, 0.15);
            color: #22543d;
            border: 1px solid rgba(72, 187, 120, 0.3);
        }
        
        .alert-error {
            background: rgba(245, 101, 101, 0.15);
            color: #742a2a;
            border: 1px solid rgba(245, 101, 101, 0.3);
        }
        
        .stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 2rem;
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
        }
        
        .stat-card.pending::before { background: linear-gradient(90deg, #ed8936, #dd6b20); }
        .stat-card.approved::before { background: linear-gradient(90deg, #48bb78, #38a169); }
        .stat-card.rejected::before { background: linear-gradient(90deg, #f56565, #e53e3e); }
        
        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
        
        .stat-card i {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        .stat-card.pending i { 
            background: linear-gradient(135deg, #ed8936, #dd6b20);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .stat-card.approved i { 
            background: linear-gradient(135deg, #48bb78, #38a169);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .stat-card.rejected i { 
            background: linear-gradient(135deg, #f56565, #e53e3e);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .stat-card h3 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            color: #2d3748;
            font-weight: 700;
        }
        
        .stat-card p {
            color: #718096;
            font-weight: 600;
        }
        
        .filters-section {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 2rem;
            border-radius: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .filter-form {
            display: grid;
            grid-template-columns: 2fr 1fr auto auto;
            gap: 1rem;
            align-items: end;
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
        
        .table-container {
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .admin-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        
        .admin-table th,
        .admin-table td {
            padding: 1.25rem;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: top;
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
            transform: scale(1.005);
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
            background: linear-gradient(135deg, #c6f6d5, #68d391);
            color: #22543d;
        }
        .status-rejected { 
            background: linear-gradient(135deg, #fed7d7, #fc8181);
            color: #742a2a;
        }
        
        .pet-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .pet-image-small {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #e2e8f0;
            transition: all 0.3s ease;
        }
        
        .pet-image-small:hover {
            transform: scale(1.1);
            border-color: #667eea;
        }
        
        .user-info {
            font-size: 0.9rem;
            line-height: 1.6;
        }
        
        .user-info i {
            width: 14px;
            margin-right: 0.5rem;
            color: #718096;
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
        
        .btn-primary {
            background: linear-gradient(135deg, #4299e1, #3182ce);
        }
        
        .btn-primary:hover {
            box-shadow: 0 5px 15px rgba(66, 153, 225, 0.4);
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #f56565, #e53e3e);
        }
        
        .btn-danger:hover {
            box-shadow: 0 5px 15px rgba(245, 101, 101, 0.4);
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #a0aec0, #718096);
        }
        
        .btn-secondary:hover {
            box-shadow: 0 5px 15px rgba(160, 174, 192, 0.4);
        }
        
        .btn-info {
            background: linear-gradient(135deg, #4299e1, #3182ce);
        }
        
        .btn-info:hover {
            box-shadow: 0 5px 15px rgba(66, 153, 225, 0.4);
        }
        
        .action-buttons {
            display: flex;
            gap: 0.5rem;
            flex-direction: column;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #2d3748;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 0.75rem;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: white;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 2px solid #e2e8f0;
        }
        
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.7);
            backdrop-filter: blur(5px);
        }
        
        .modal-content {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            margin: 5% auto;
            padding: 2.5rem;
            border-radius: 2rem;
            width: 90%;
            max-width: 600px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #e2e8f0;
        }
        
        .modal-header h3 {
            color: #2d3748;
            font-size: 1.5rem;
            font-weight: 700;
        }
        
        .close-btn {
            background: none;
            border: none;
            font-size: 2rem;
            cursor: pointer;
            color: #718096;
            transition: all 0.3s ease;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .close-btn:hover {
            background: #e2e8f0;
            color: #2d3748;
        }
        
        .no-data {
            text-align: center;
            padding: 4rem 2rem;
            color: #718096;
        }
        
        .no-data i {
            font-size: 4rem;
            margin-bottom: 1rem;
            color: #e2e8f0;
        }
        
        .no-data h3 {
            color: #2d3748;
            margin-bottom: 0.5rem;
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
            
            .filter-form {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            
            .stats-row {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 768px) {
            .admin-content {
                padding: 1rem;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .table-container {
                overflow-x: auto;
            }
            
            .admin-table {
                min-width: 900px;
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
            <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="manage-pets.php"><i class="fas fa-paw"></i> Manage Pets</a></li>
            <li><a href="adoption-requests.php" class="active"><i class="fas fa-heart"></i> Adoption Requests</a></li>
            <li><a href="contact-messages.php"><i class="fas fa-envelope"></i> Contact Messages</a></li>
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
            <h1><i class="fas fa-heart"></i> Adoption Requests</h1>
            <p>Review and manage all pet adoption requests from potential adopters</p>
        </div>

        <?php if (isset($success)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <?php if (isset($error)): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <!-- Statistics -->
        <div class="stats-row">
            <div class="stat-card pending">
                <i class="fas fa-clock"></i>
                <h3><?php echo $stats['pending']; ?></h3>
                <p>Pending Review</p>
            </div>
            <div class="stat-card approved">
                <i class="fas fa-check-circle"></i>
                <h3><?php echo $stats['approved']; ?></h3>
                <p>Approved Adoptions</p>
            </div>
            <div class="stat-card rejected">
                <i class="fas fa-times-circle"></i>
                <h3><?php echo $stats['rejected']; ?></h3>
                <p>Rejected Requests</p>
            </div>
        </div>

        <!-- Filters -->
        <div class="filters-section">
            <form method="GET" class="filter-form">
                <div class="form-group">
                    <label for="search">Search Requests</label>
                    <input type="text" id="search" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                           placeholder="Search by pet name, user name, or email...">
                </div>
                <div class="form-group">
                    <label for="status_filter">Status</label>
                    <select id="status_filter" name="status">
                        <option value="">All Statuses</option>
                        <option value="Pending" <?php echo $status_filter === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="Approved" <?php echo $status_filter === 'Approved' ? 'selected' : ''; ?>>Approved</option>
                        <option value="Rejected" <?php echo $status_filter === 'Rejected' ? 'selected' : ''; ?>>Rejected</option>
                    </select>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Filter
                    </button>
                </div>
                <div class="form-group">
                    <a href="adoption-requests.php" class="btn btn-secondary">
                        <i class="fas fa-undo"></i> Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Requests Table -->
        <div class="admin-section">
            <div class="section-header">
                <h2><i class="fas fa-list"></i> All Requests (<?php echo count($requests); ?>)</h2>
                <span style="color: #718096; font-size: 0.9rem;">
                    Review adoption applications
                </span>
            </div>
            
            <?php if (empty($requests)): ?>
                <div class="no-data">
                    <i class="fas fa-heart-broken"></i>
                    <h3>No Adoption Requests</h3>
                    <p>No adoption requests match your current filter criteria.</p>
                </div>
            <?php else: ?>
                <div class="table-container">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Pet Information</th>
                                <th>Applicant Details</th>
                                <th>Contact Information</th>
                                <th>Request Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($requests as $request): ?>
                            <tr>
                                <td>
                                    <div class="pet-info">
                                        <img src="<?php echo htmlspecialchars($request['image_url']); ?>" 
                                             alt="<?php echo htmlspecialchars($request['pet_name']); ?>"
                                             class="pet-image-small">
                                        <div>
                                            <div style="font-weight: 700; font-size: 1.1rem; color: #2d3748;">
                                                <?php echo htmlspecialchars($request['pet_name']); ?>
                                            </div>
                                            <div style="color: #718096; font-size: 0.9rem;">
                                                <?php echo htmlspecialchars($request['species']); ?> • <?php echo htmlspecialchars($request['breed']); ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div style="font-weight: 600; color: #2d3748; font-size: 1rem;">
                                        <?php echo htmlspecialchars($request['user_name']); ?>
                                    </div>
                                    <div style="color: #718096; font-size: 0.85rem; margin-top: 0.25rem;">
                                        User ID: #<?php echo $request['user_id']; ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="user-info">
                                        <div style="margin-bottom: 0.25rem;">
                                            <i class="fas fa-envelope"></i> <?php echo htmlspecialchars($request['email']); ?>
                                        </div>
                                        <?php if ($request['phone']): ?>
                                            <div style="margin-bottom: 0.25rem;">
                                                <i class="fas fa-phone"></i> <?php echo htmlspecialchars($request['phone']); ?>
                                            </div>
                                        <?php endif; ?>
                                        <?php if ($request['address']): ?>
                                            <div style="font-size: 0.8rem; color: #a0aec0;">
                                                <i class="fas fa-map-marker-alt"></i> 
                                                <?php echo htmlspecialchars(substr($request['address'], 0, 40)) . (strlen($request['address']) > 40 ? '...' : ''); ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <div style="font-weight: 600; color: #2d3748;">
                                        <?php echo date('M d, Y', strtotime($request['request_date'])); ?>
                                    </div>
                                    <div style="color: #718096; font-size: 0.85rem;">
                                        <?php echo date('g:i A', strtotime($request['request_date'])); ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="status-badge status-<?php echo strtolower($request['status']); ?>">
                                        <?php echo htmlspecialchars($request['status']); ?>
                                    </span>
                                    <?php if ($request['approval_date']): ?>
                                        <div style="font-size: 0.8rem; color: #718096; margin-top: 0.5rem;">
                                            Processed: <?php echo date('M d, Y', strtotime($request['approval_date'])); ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($request['status'] === 'Pending'): ?>
                                        <div class="action-buttons">
                                            <button onclick="approveRequest(<?php echo $request['id']; ?>)" 
                                                    class="btn btn-sm btn-success" title="Approve this adoption request">
                                                <i class="fas fa-check"></i> Approve
                                            </button>
                                            <button onclick="showRejectModal(<?php echo $request['id']; ?>)" 
                                                    class="btn btn-sm btn-danger" title="Reject this adoption request">
                                                <i class="fas fa-times"></i> Reject
                                            </button>
                                        </div>
                                    <?php else: ?>
                                        <div style="color: #718096; font-size: 0.9rem; text-align: center;">
                                            <i class="fas fa-check-circle"></i> Processed
                                            <?php if ($request['notes']): ?>
                                                <div style="margin-top: 0.5rem;">
                                                    <button onclick="showNotes('<?php echo htmlspecialchars($request['notes']); ?>')" 
                                                            class="btn btn-sm btn-info" title="View rejection notes">
                                                        <i class="fas fa-sticky-note"></i> Notes
                                                    </button>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Reject Modal -->
    <div id="rejectModal" class="modal">
        <div class="modal-content">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                <h3><i class="fas fa-times-circle"></i> Reject Adoption Request</h3>
                <button onclick="closeRejectModal()" style="background: none; border: none; font-size: 1.5rem; cursor: pointer;">&times;</button>
            </div>

            <form id="rejectForm" method="POST">
                <input type="hidden" name="action" value="reject">
                <input type="hidden" name="request_id" id="rejectRequestId">

                <div class="form-group">
                    <label for="notes">Reason for Rejection *</label>
                    <textarea name="notes" id="rejectNotes" rows="4" required 
                              placeholder="Please provide a reason for rejecting this adoption request..."></textarea>
                </div>

                <div class="form-actions">
                    <button type="button" onclick="closeRejectModal()" class="btn btn-secondary">Cancel</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-times"></i> Reject Request
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Notes Modal -->
    <div id="notesModal" class="modal">
        <div class="modal-content">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                <h3><i class="fas fa-sticky-note"></i> Notes</h3>
                <button onclick="closeNotesModal()" style="background: none; border: none; font-size: 1.5rem; cursor: pointer;">&times;</button>
            </div>
            <div id="notesContent" style="padding: 1rem; background: var(--background-light); border-radius: var(--border-radius-lg);"></div>
        </div>
    </div>

    <script>
        function toggleMobileMenu() {
            const sidebar = document.getElementById('adminSidebar');
            sidebar.classList.toggle('mobile-open');
        }

        function approveRequest(requestId) {
            if (confirm('Are you sure you want to approve this adoption request? This will mark the pet as adopted.')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="action" value="approve">
                    <input type="hidden" name="request_id" value="${requestId}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }

        function showRejectModal(requestId) {
            document.getElementById('rejectRequestId').value = requestId;
            document.getElementById('rejectNotes').value = '';
            document.getElementById('rejectModal').style.display = 'block';
            document.getElementById('rejectNotes').focus();
        }

        function closeRejectModal() {
            document.getElementById('rejectModal').style.display = 'none';
        }

        function showNotes(notes) {
            document.getElementById('notesContent').textContent = notes;
            document.getElementById('notesModal').style.display = 'block';
        }

        function closeNotesModal() {
            document.getElementById('notesModal').style.display = 'none';
        }

        // Close modals when clicking outside
        window.onclick = function(event) {
            const rejectModal = document.getElementById('rejectModal');
            const notesModal = document.getElementById('notesModal');
            
            if (event.target === rejectModal) {
                rejectModal.style.display = 'none';
            }
            if (event.target === notesModal) {
                notesModal.style.display = 'none';
            }
        }

        // Handle mobile responsiveness
        function checkScreenSize() {
            const mobileBtn = document.querySelector('.mobile-menu-btn');
            if (window.innerWidth <= 1024) {
                mobileBtn.style.display = 'block';
            } else {
                mobileBtn.style.display = 'none';
                document.getElementById('adminSidebar').classList.remove('mobile-open');
            }
        }

        window.addEventListener('resize', checkScreenSize);
        checkScreenSize();

        // Auto-resize textareas
        document.querySelectorAll('textarea').forEach(textarea => {
            textarea.addEventListener('input', function() {
                this.style.height = 'auto';
                this.style.height = this.scrollHeight + 'px';
            });
        });

        // Add loading state to buttons
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function() {
                const submitBtn = this.querySelector('button[type="submit"]');
                if (submitBtn && !submitBtn.disabled) {
                    submitBtn.disabled = true;
                    const originalContent = submitBtn.innerHTML;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
                    
                    // Re-enable button after 5 seconds as fallback
                    setTimeout(() => {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalContent;
                    }, 5000);
                }
            });
        });

        // Enhanced table interactions
        document.querySelectorAll('.admin-table tbody tr').forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.backgroundColor = '#f8f9fa';
            });
            
            row.addEventListener('mouseleave', function() {
                this.style.backgroundColor = '';
            });
        });

        // Form validation
        document.getElementById('rejectForm').addEventListener('submit', function(e) {
            const notes = document.getElementById('rejectNotes').value.trim();
            if (notes.length < 10) {
                e.preventDefault();
                alert('Please provide a detailed reason for rejection (at least 10 characters).');
                document.getElementById('rejectNotes').focus();
                return false;
            }
        });

        // Search functionality enhancement
        const searchInput = document.querySelector('input[name="search"]');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                // Add visual feedback for search
                if (this.value.length > 0) {
                    this.style.borderColor = '#667eea';
                    this.style.boxShadow = '0 0 0 3px rgba(102, 126, 234, 0.1)';
                } else {
                    this.style.borderColor = '#e2e8f0';
                    this.style.boxShadow = 'none';
                }
            });
        }

        // Statistics animation on page load
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.stat-card h3').forEach(stat => {
                const finalValue = parseInt(stat.textContent);
                let currentValue = 0;
                const increment = Math.max(1, Math.ceil(finalValue / 20));
                
                const counter = setInterval(() => {
                    currentValue += increment;
                    if (currentValue >= finalValue) {
                        currentValue = finalValue;
                        clearInterval(counter);
                    }
                    stat.textContent = currentValue;
                }, 50);
            });
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Close modals with Escape key
            if (e.key === 'Escape') {
                const rejectModal = document.getElementById('rejectModal');
                const notesModal = document.getElementById('notesModal');
                if (rejectModal.style.display === 'block') {
                    closeRejectModal();
                }
                if (notesModal.style.display === 'block') {
                    closeNotesModal();
                }
            }
        });

        // Add smooth scrolling for better UX
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Status badge animations
        document.querySelectorAll('.status-badge').forEach(badge => {
            badge.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.05)';
            });
            
            badge.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1)';
            });
        });
    </script>
</body>
</html>
