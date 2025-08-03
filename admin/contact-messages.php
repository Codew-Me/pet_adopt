<?php
require_once '../config/database.php';
requireAdmin();

// Handle message actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $message_id = $_POST['message_id'] ?? '';
    
    if ($action === 'mark_read' && $message_id) {
        $stmt = $pdo->prepare("UPDATE contact_messages SET status = 'read' WHERE id = ?");
        if ($stmt->execute([$message_id])) {
            $success = "Message marked as read.";
        }
    } elseif ($action === 'reply' && $message_id) {
        $reply = $_POST['reply'] ?? '';
        $stmt = $pdo->prepare("UPDATE contact_messages SET status = 'replied', replied_at = NOW(), admin_reply = ? WHERE id = ?");
        if ($stmt->execute([$reply, $message_id])) {
            $success = "Reply sent successfully!";
        } else {
            $error = "Error sending reply.";
        }
    } elseif ($action === 'delete' && $message_id) {
        $stmt = $pdo->prepare("DELETE FROM contact_messages WHERE id = ?");
        if ($stmt->execute([$message_id])) {
            $success = "Message deleted successfully.";
        } else {
            $error = "Error deleting message.";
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
    $where_conditions[] = "status = ?";
    $params[] = $status_filter;
}

if ($search) {
    $where_conditions[] = "(name LIKE ? OR email LIKE ? OR subject LIKE ? OR message LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$where_clause = '';
if (!empty($where_conditions)) {
    $where_clause = 'WHERE ' . implode(' AND ', $where_conditions);
}

// Get messages
$stmt = $pdo->prepare("
    SELECT * FROM contact_messages 
    $where_clause 
    ORDER BY created_at DESC
");
$stmt->execute($params);
$messages = $stmt->fetchAll();

// Get statistics
$stats = [];
$stmt = $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE status = 'unread'");
$stats['unread'] = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE status = 'read'");
$stats['read'] = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE status = 'replied'");
$stats['replied'] = $stmt->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Messages - Admin Dashboard</title>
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
        
        .stat-card.unread::before { background: linear-gradient(90deg, #ed8936, #dd6b20); }
        .stat-card.read::before { background: linear-gradient(90deg, #4299e1, #3182ce); }
        .stat-card.replied::before { background: linear-gradient(90deg, #48bb78, #38a169); }
        
        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
        
        .stat-card i {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        .stat-card.unread i { 
            background: linear-gradient(135deg, #ed8936, #dd6b20);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .stat-card.read i { 
            background: linear-gradient(135deg, #4299e1, #3182ce);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .stat-card.replied i { 
            background: linear-gradient(135deg, #48bb78, #38a169);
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
        
        .message-list {
            display: grid;
            gap: 1.5rem;
        }
        
        .message-card {
            background: white;
            border-radius: 1.5rem;
            padding: 2rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .message-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
        }
        
        .message-card.unread::before { background: linear-gradient(90deg, #ed8936, #dd6b20); }
        .message-card.read::before { background: linear-gradient(90deg, #4299e1, #3182ce); }
        .message-card.replied::before { background: linear-gradient(90deg, #48bb78, #38a169); }
        
        .message-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.12);
        }
        
        .message-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }
        
        .message-info h4 {
            color: #2d3748;
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }
        
        .message-meta {
            display: flex;
            gap: 1rem;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
            color: #718096;
        }
        
        .message-meta i {
            width: 14px;
            margin-right: 0.5rem;
        }
        
        .message-content {
            color: #4a5568;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }
        
        .message-actions {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }
        
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .status-unread { 
            background: linear-gradient(135deg, #fed7d7, #feb2b2);
            color: #c53030;
        }
        .status-read { 
            background: linear-gradient(135deg, #bee3f8, #90cdf4);
            color: #2b6cb0;
        }
        .status-replied { 
            background: linear-gradient(135deg, #c6f6d5, #68d391);
            color: #22543d;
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
        
        .btn-primary {
            background: linear-gradient(135deg, #4299e1, #3182ce);
        }
        
        .btn-primary:hover {
            box-shadow: 0 5px 15px rgba(66, 153, 225, 0.4);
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
            
            .message-actions {
                flex-direction: column;
            }
            
            .message-header {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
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
            <li><a href="adoption-requests.php"><i class="fas fa-heart"></i> Adoption Requests</a></li>
            <li><a href="contact-messages.php" class="active"><i class="fas fa-envelope"></i> Contact Messages</a></li>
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
            <h1><i class="fas fa-envelope"></i> Contact Messages</h1>
            <p>Manage and respond to customer inquiries and messages</p>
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
            <div class="stat-card unread">
                <i class="fas fa-envelope"></i>
                <h3><?php echo $stats['unread']; ?></h3>
                <p>Unread Messages</p>
            </div>
            <div class="stat-card read">
                <i class="fas fa-envelope-open"></i>
                <h3><?php echo $stats['read']; ?></h3>
                <p>Read Messages</p>
            </div>
            <div class="stat-card replied">
                <i class="fas fa-reply"></i>
                <h3><?php echo $stats['replied']; ?></h3>
                <p>Replied Messages</p>
            </div>
        </div>

        <!-- Filters -->
        <div class="filters-section">
            <form method="GET" class="filter-form">
                <div class="form-group">
                    <label for="search">Search Messages</label>
                    <input type="text" id="search" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                           placeholder="Search by name, email, subject, or message content...">
                </div>
                <div class="form-group">
                    <label for="status_filter">Status</label>
                    <select id="status_filter" name="status">
                        <option value="">All Statuses</option>
                        <option value="unread" <?php echo $status_filter === 'unread' ? 'selected' : ''; ?>>Unread</option>
                        <option value="read" <?php echo $status_filter === 'read' ? 'selected' : ''; ?>>Read</option>
                        <option value="replied" <?php echo $status_filter === 'replied' ? 'selected' : ''; ?>>Replied</option>
                    </select>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Filter
                    </button>
                </div>
                <div class="form-group">
                    <a href="contact-messages.php" class="btn btn-secondary">
                        <i class="fas fa-undo"></i> Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Messages Section -->
        <div class="admin-section">
            <div class="section-header">
                <h2><i class="fas fa-list"></i> All Messages (<?php echo count($messages); ?>)</h2>
                <span style="color: #718096; font-size: 0.9rem;">
                    Manage customer inquiries and support requests
                </span>
            </div>
            
            <?php if (empty($messages)): ?>
                <div class="no-data">
                    <i class="fas fa-inbox"></i>
                    <h3>No Messages Found</h3>
                    <p>No messages match your current filter criteria.</p>
                </div>
            <?php else: ?>
                <div class="message-list">
                    <?php foreach ($messages as $message): ?>
                    <div class="message-card <?php echo htmlspecialchars($message['status']); ?>">
                        <div class="message-header">
                            <div class="message-info">
                                <h4><?php echo htmlspecialchars($message['subject']); ?></h4>
                                <div class="message-meta">
                                    <span><i class="fas fa-user"></i> <?php echo htmlspecialchars($message['name']); ?></span>
                                    <span><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($message['email']); ?></span>
                                    <span><i class="fas fa-clock"></i> <?php echo date('M d, Y - g:i A', strtotime($message['created_at'])); ?></span>
                                </div>
                            </div>
                            <div>
                                <span class="status-badge status-<?php echo htmlspecialchars($message['status']); ?>">
                                    <?php echo ucfirst(htmlspecialchars($message['status'])); ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="message-content">
                            <?php 
                            $content = htmlspecialchars($message['message']);
                            echo strlen($content) > 200 ? substr($content, 0, 200) . '...' : $content;
                            ?>
                        </div>
                        
                        <?php if ($message['admin_reply']): ?>
                            <div style="background: #f0f8ff; border-left: 4px solid #4299e1; padding: 1rem; border-radius: 0.5rem; margin-top: 1rem;">
                                <div style="font-weight: 600; color: #2b6cb0; margin-bottom: 0.5rem;">
                                    <i class="fas fa-reply"></i> Admin Reply
                                </div>
                                <div style="color: #2d3748;">
                                    <?php echo nl2br(htmlspecialchars($message['admin_reply'])); ?>
                                </div>
                                <div style="font-size: 0.8rem; color: #718096; margin-top: 0.5rem;">
                                    Replied on: <?php echo date('M d, Y - g:i A', strtotime($message['replied_at'])); ?>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <div class="message-actions">
                            <?php if ($message['status'] !== 'replied'): ?>
                                <button onclick="showReplyModal(<?php echo $message['id']; ?>, '<?php echo htmlspecialchars($message['name']); ?>', '<?php echo htmlspecialchars($message['email']); ?>')" 
                                        class="btn btn-sm btn-success">
                                    <i class="fas fa-reply"></i> Reply
                                </button>
                            <?php endif; ?>
                            
                            <?php if ($message['status'] === 'unread'): ?>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="action" value="mark_read">
                                    <input type="hidden" name="message_id" value="<?php echo $message['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-primary">
                                        <i class="fas fa-check"></i> Mark Read
                                    </button>
                                </form>
                            <?php endif; ?>
                            
                            <button onclick="deleteMessage(<?php echo $message['id']; ?>)" class="btn btn-sm btn-danger" title="Delete this message">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Reply Modal -->
    <div id="replyModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-reply"></i> Reply to Message</h3>
                <button type="button" class="close-btn" onclick="closeModal('replyModal')">&times;</button>
            </div>
            <form id="replyForm" method="POST">
                <input type="hidden" id="reply_message_id" name="message_id">
                <input type="hidden" name="action" value="reply">
                
                <div class="form-group">
                    <label>Replying to:</label>
                    <div style="background: #f8f9fa; padding: 1rem; border-radius: 0.5rem; color: #2d3748;">
                        <strong id="reply_name"></strong> (<span id="reply_email"></span>)
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="reply_content">Your Reply</label>
                    <textarea id="reply_content" name="reply" rows="6" required 
                              placeholder="Type your response here..."></textarea>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('replyModal')">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-paper-plane"></i> Send Reply
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleMobileMenu() {
            const sidebar = document.getElementById('adminSidebar');
            sidebar.classList.toggle('mobile-open');
        }

        function showReplyModal(messageId, name, email) {
            document.getElementById('reply_message_id').value = messageId;
            document.getElementById('reply_name').textContent = name;
            document.getElementById('reply_email').textContent = email;
            document.getElementById('reply_content').value = '';
            document.getElementById('replyModal').style.display = 'block';
            document.getElementById('reply_content').focus();
        }

        function deleteMessage(messageId) {
            if (confirm('Are you sure you want to delete this message? This action cannot be undone.')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="message_id" value="${messageId}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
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

        // Enhanced interactions
        document.querySelectorAll('.message-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });

        // Form validation
        document.getElementById('replyForm').addEventListener('submit', function(e) {
            const content = document.getElementById('reply_content').value.trim();
            if (content.length < 10) {
                e.preventDefault();
                alert('Please provide a detailed reply (at least 10 characters).');
                document.getElementById('reply_content').focus();
                return false;
            }
        });

        // Statistics animation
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
                const replyModal = document.getElementById('replyModal');
                if (replyModal.style.display === 'block') {
                    closeModal('replyModal');
                }
            }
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
