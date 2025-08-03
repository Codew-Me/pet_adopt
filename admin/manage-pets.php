<?php
require_once '../config/database.php';
requireAdmin();

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add') {
        // Add new pet
        $name = $_POST['name'];
        $species = $_POST['species'];
        $breed = $_POST['breed'];
        $age = $_POST['age'];
        $gender = $_POST['gender'];
        $size = $_POST['size'];
        $color = $_POST['color'];
        $description = $_POST['description'];
        $medical_info = $_POST['medical_info'];
        $vaccination_status = $_POST['vaccination_status'];
        $image_url = $_POST['image_url'];
        
        $stmt = $pdo->prepare("
            INSERT INTO pets (name, species, breed, age, gender, size, color, description, medical_info, vaccination_status, image_url, added_by) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        if ($stmt->execute([$name, $species, $breed, $age, $gender, $size, $color, $description, $medical_info, $vaccination_status, $image_url, $_SESSION['user_id']])) {
            $success = "Pet added successfully!";
        } else {
            $error = "Error adding pet. Please try again.";
        }
    } elseif ($action === 'edit') {
        // Edit existing pet
        $pet_id = $_POST['pet_id'];
        $name = $_POST['name'];
        $species = $_POST['species'];
        $breed = $_POST['breed'];
        $age = $_POST['age'];
        $gender = $_POST['gender'];
        $size = $_POST['size'];
        $color = $_POST['color'];
        $description = $_POST['description'];
        $medical_info = $_POST['medical_info'];
        $vaccination_status = $_POST['vaccination_status'];
        $image_url = $_POST['image_url'];
        $status = $_POST['status'];
        
        $stmt = $pdo->prepare("
            UPDATE pets SET 
            name = ?, species = ?, breed = ?, age = ?, gender = ?, size = ?, color = ?, 
            description = ?, medical_info = ?, vaccination_status = ?, image_url = ?, status = ?
            WHERE id = ?
        ");
        
        if ($stmt->execute([$name, $species, $breed, $age, $gender, $size, $color, $description, $medical_info, $vaccination_status, $image_url, $status, $pet_id])) {
            $success = "Pet updated successfully!";
        } else {
            $error = "Error updating pet. Please try again.";
        }
    } elseif ($action === 'delete') {
        // Delete pet
        $pet_id = $_POST['pet_id'];
        
        $stmt = $pdo->prepare("DELETE FROM pets WHERE id = ?");
        if ($stmt->execute([$pet_id])) {
            $success = "Pet deleted successfully!";
        } else {
            $error = "Error deleting pet. Please try again.";
        }
    }
}

// Get filters
$status_filter = $_GET['status'] ?? '';
$species_filter = $_GET['species'] ?? '';
$search = $_GET['search'] ?? '';

// Build query
$where_conditions = [];
$params = [];

if ($status_filter) {
    $where_conditions[] = "status = ?";
    $params[] = $status_filter;
}

if ($species_filter) {
    $where_conditions[] = "species = ?";
    $params[] = $species_filter;
}

if ($search) {
    $where_conditions[] = "(name LIKE ? OR breed LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$where_clause = '';
if (!empty($where_conditions)) {
    $where_clause = 'WHERE ' . implode(' AND ', $where_conditions);
}

// Get pets
$stmt = $pdo->prepare("
    SELECT p.*, u.full_name as added_by_name 
    FROM pets p 
    LEFT JOIN users u ON p.added_by = u.id 
    $where_clause 
    ORDER BY p.created_at DESC
");
$stmt->execute($params);
$pets = $stmt->fetchAll();

// Get edit pet data if editing
$edit_pet = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM pets WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_pet = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Pets - Admin Dashboard</title>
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
            grid-template-columns: 2fr 1fr 1fr auto auto;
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
        
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .status-available { 
            background: linear-gradient(135deg, #bee3f8, #90cdf4);
            color: #2a69ac;
        }
        .status-adopted { 
            background: linear-gradient(135deg, #c6f6d5, #68d391);
            color: #22543d;
        }
        .status-pending { 
            background: linear-gradient(135deg, #fed7d7, #feb2b2);
            color: #c53030;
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
        
        .action-buttons {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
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
        
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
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
            margin: 2% auto;
            padding: 2.5rem;
            border-radius: 2rem;
            width: 90%;
            max-width: 900px;
            max-height: 90vh;
            overflow-y: auto;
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
        
        .modal-header h2 {
            color: #2d3748;
            font-size: 1.8rem;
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
            
            .page-header {
                flex-direction: column;
                text-align: center;
                gap: 1rem;
            }
            
            .filter-form {
                grid-template-columns: 1fr;
                gap: 1rem;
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
                min-width: 800px;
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
            <li><a href="manage-pets.php" class="active"><i class="fas fa-paw"></i> Manage Pets</a></li>
            <li><a href="adoption-requests.php"><i class="fas fa-heart"></i> Adoption Requests</a></li>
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
            <div>
                <h1><i class="fas fa-paw"></i> Manage Pets</h1>
                <p>Add, edit, and manage all pets in the adoption system</p>
            </div>
            <button onclick="showAddModal()" class="btn btn-success">
                <i class="fas fa-plus"></i> Add New Pet
            </button>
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

        <!-- Filters -->
        <div class="filters-section">
            <form method="GET" class="filter-form">
                <div class="form-group">
                    <label for="search">Search Pets</label>
                    <input type="text" id="search" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                           placeholder="Search by name, breed, or description...">
                </div>
                <div class="form-group">
                    <label for="status_filter">Status</label>
                    <select id="status_filter" name="status">
                        <option value="">All Statuses</option>
                        <option value="Available" <?php echo $status_filter === 'Available' ? 'selected' : ''; ?>>Available</option>
                        <option value="Adopted" <?php echo $status_filter === 'Adopted' ? 'selected' : ''; ?>>Adopted</option>
                        <option value="Pending" <?php echo $status_filter === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="species_filter">Species</label>
                    <select id="species_filter" name="species">
                        <option value="">All Species</option>
                        <option value="Dog" <?php echo $species_filter === 'Dog' ? 'selected' : ''; ?>>Dog</option>
                        <option value="Cat" <?php echo $species_filter === 'Cat' ? 'selected' : ''; ?>>Cat</option>
                        <option value="Bird" <?php echo $species_filter === 'Bird' ? 'selected' : ''; ?>>Bird</option>
                        <option value="Other" <?php echo $species_filter === 'Other' ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Filter
                    </button>
                </div>
                <div class="form-group">
                    <a href="manage-pets.php" class="btn btn-secondary">
                        <i class="fas fa-undo"></i> Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Pets Table -->
        <div class="admin-section">
            <div class="section-header">
                <h2><i class="fas fa-list"></i> All Pets (<?php echo count($pets); ?>)</h2>
                <span style="color: #718096; font-size: 0.9rem;">
                    Total pets in the system
                </span>
            </div>
            
            <?php if (empty($pets)): ?>
                <div class="no-data">
                    <i class="fas fa-paw"></i>
                    <h3>No Pets Found</h3>
                    <p>No pets match your current filter criteria. Try adjusting your search or add a new pet.</p>
                    <button onclick="showAddModal()" class="btn btn-success" style="margin-top: 1rem;">
                        <i class="fas fa-plus"></i> Add First Pet
                    </button>
                </div>
            <?php else: ?>
                <div class="table-container">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Pet Information</th>
                                <th>Species & Breed</th>
                                <th>Age & Size</th>
                                <th>Status</th>
                                <th>Added By</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pets as $pet): ?>
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 1rem;">
                                        <img src="<?php echo htmlspecialchars($pet['image_url']); ?>" 
                                             alt="<?php echo htmlspecialchars($pet['name']); ?>"
                                             class="pet-image-small">
                                        <div>
                                            <div style="font-weight: 700; font-size: 1.1rem; color: #2d3748;">
                                                <?php echo htmlspecialchars($pet['name']); ?>
                                            </div>
                                            <div style="color: #718096; font-size: 0.9rem;">
                                                <?php echo htmlspecialchars($pet['color']); ?> • <?php echo htmlspecialchars($pet['gender']); ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div style="font-weight: 600; color: #2d3748;">
                                        <?php echo htmlspecialchars($pet['species']); ?>
                                    </div>
                                    <div style="color: #718096; font-size: 0.9rem;">
                                        <?php echo htmlspecialchars($pet['breed']); ?>
                                    </div>
                                </td>
                                <td>
                                    <div style="font-weight: 600; color: #2d3748;">
                                        <?php echo $pet['age']; ?> years old
                                    </div>
                                    <div style="color: #718096; font-size: 0.9rem;">
                                        <?php echo htmlspecialchars($pet['size']); ?> size
                                    </div>
                                </td>
                                <td>
                                    <span class="status-badge status-<?php echo strtolower($pet['status']); ?>">
                                        <?php echo htmlspecialchars($pet['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div style="color: #718096; font-size: 0.9rem;">
                                        <?php echo htmlspecialchars($pet['added_by_name']); ?>
                                    </div>
                                    <div style="color: #a0aec0; font-size: 0.8rem;">
                                        <?php echo date('M d, Y', strtotime($pet['created_at'])); ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <button onclick="editPet(<?php echo $pet['id']; ?>)" class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <button onclick="deletePet(<?php echo $pet['id']; ?>, '<?php echo htmlspecialchars($pet['name']); ?>')" 
                                                class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i> Delete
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
    </div>

    <!-- Add/Edit Pet Modal -->
    <div id="petModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle"><i class="fas fa-paw"></i> Add New Pet</h2>
                <button onclick="closePetModal()" class="close-btn">&times;</button>
            </div>

            <form id="petForm" method="POST">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="pet_id" id="petId">

                <div class="form-grid">
                    <div class="form-group">
                        <label for="name">Pet Name *</label>
                        <input type="text" id="name" name="name" required placeholder="Enter pet's name">
                    </div>

                    <div class="form-group">
                        <label for="species">Species *</label>
                        <select id="species" name="species" required>
                            <option value="">Select Species</option>
                            <option value="Dog">Dog</option>
                            <option value="Cat">Cat</option>
                            <option value="Bird">Bird</option>
                            <option value="Rabbit">Rabbit</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="breed">Breed</label>
                        <input type="text" id="breed" name="breed" placeholder="Enter breed">
                    </div>

                    <div class="form-group">
                        <label for="age">Age (years) *</label>
                        <input type="number" id="age" name="age" min="0" max="30" required placeholder="0">
                    </div>

                    <div class="form-group">
                        <label for="gender">Gender *</label>
                        <select id="gender" name="gender" required>
                            <option value="">Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="size">Size *</label>
                        <select id="size" name="size" required>
                            <option value="">Select Size</option>
                            <option value="Small">Small (Under 25 lbs)</option>
                            <option value="Medium">Medium (25-60 lbs)</option>
                            <option value="Large">Large (Over 60 lbs)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="color">Color</label>
                        <input type="text" id="color" name="color" placeholder="Enter color/markings">
                    </div>

                    <div class="form-group">
                        <label for="vaccination_status">Vaccination Status *</label>
                        <select id="vaccination_status" name="vaccination_status" required>
                            <option value="">Select Status</option>
                            <option value="Complete">Complete</option>
                            <option value="Partial">Partial</option>
                            <option value="None">None</option>
                        </select>
                    </div>

                    <div class="form-group" id="statusGroup" style="display: none;">
                        <label for="status">Adoption Status *</label>
                        <select id="status" name="status">
                            <option value="Available">Available</option>
                            <option value="Adopted">Adopted</option>
                            <option value="Pending">Pending</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="image_url">Pet Photo URL *</label>
                    <input type="url" id="image_url" name="image_url" required 
                           placeholder="https://images.unsplash.com/photo-...">
                    <small style="color: #718096; font-size: 0.85rem; margin-top: 0.5rem; display: block;">
                        💡 Pro tip: Use high-quality images from Unsplash or other pet photo websites
                    </small>
                </div>

                <div class="form-group">
                    <label for="description">Pet Description *</label>
                    <textarea id="description" name="description" rows="4" required 
                              placeholder="Describe the pet's personality, behavior, likes/dislikes, and ideal home environment..."></textarea>
                    <small style="color: #718096; font-size: 0.85rem; margin-top: 0.5rem; display: block;">
                        This helps potential adopters understand the pet's personality
                    </small>
                </div>

                <div class="form-group">
                    <label for="medical_info">Medical Information</label>
                    <textarea id="medical_info" name="medical_info" rows="3" 
                              placeholder="Any medical conditions, medications, special dietary needs, or care instructions..."></textarea>
                    <small style="color: #718096; font-size: 0.85rem; margin-top: 0.5rem; display: block;">
                        Include any health considerations for potential adopters
                    </small>
                </div>

                <div class="form-actions">
                    <button type="button" onclick="closePetModal()" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Save Pet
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
        
        function showAddModal() {
            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-paw"></i> Add New Pet';
            document.getElementById('formAction').value = 'add';
            document.getElementById('petForm').reset();
            document.getElementById('statusGroup').style.display = 'none';
            document.getElementById('petModal').style.display = 'block';
            document.body.style.overflow = 'hidden'; // Prevent background scrolling
        }

        function editPet(petId) {
            // This would typically fetch pet data via AJAX, but for simplicity we'll redirect
            window.location.href = `manage-pets.php?edit=${petId}`;
        }

        function closePetModal() {
            document.getElementById('petModal').style.display = 'none';
            document.body.style.overflow = 'auto'; // Restore scrolling
        }

        function deletePet(petId, petName) {
            if (confirm(`⚠️ Are you sure you want to delete "${petName}"?\n\nThis action cannot be undone and will remove all associated data.`)) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="pet_id" value="${petId}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('petModal');
            if (event.target === modal) {
                closePetModal();
            }
        }

        // Close modal with Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closePetModal();
            }
        });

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

        // If editing, populate form
        <?php if ($edit_pet): ?>
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit"></i> Edit Pet';
            document.getElementById('formAction').value = 'edit';
            document.getElementById('petId').value = '<?php echo $edit_pet['id']; ?>';
            document.getElementById('name').value = '<?php echo htmlspecialchars($edit_pet['name']); ?>';
            document.getElementById('species').value = '<?php echo htmlspecialchars($edit_pet['species']); ?>';
            document.getElementById('breed').value = '<?php echo htmlspecialchars($edit_pet['breed']); ?>';
            document.getElementById('age').value = '<?php echo $edit_pet['age']; ?>';
            document.getElementById('gender').value = '<?php echo htmlspecialchars($edit_pet['gender']); ?>';
            document.getElementById('size').value = '<?php echo htmlspecialchars($edit_pet['size']); ?>';
            document.getElementById('color').value = '<?php echo htmlspecialchars($edit_pet['color']); ?>';
            document.getElementById('vaccination_status').value = '<?php echo htmlspecialchars($edit_pet['vaccination_status']); ?>';
            document.getElementById('status').value = '<?php echo htmlspecialchars($edit_pet['status']); ?>';
            document.getElementById('image_url').value = '<?php echo htmlspecialchars($edit_pet['image_url']); ?>';
            document.getElementById('description').value = '<?php echo htmlspecialchars($edit_pet['description']); ?>';
            document.getElementById('medical_info').value = '<?php echo htmlspecialchars($edit_pet['medical_info']); ?>';
            document.getElementById('statusGroup').style.display = 'block';
            document.getElementById('petModal').style.display = 'block';
            document.body.style.overflow = 'hidden';
        });
        <?php endif; ?>

        // Form validation
        document.getElementById('petForm').addEventListener('submit', function(event) {
            const requiredFields = ['name', 'species', 'age', 'gender', 'size', 'vaccination_status', 'image_url', 'description'];
            let isValid = true;
            
            requiredFields.forEach(function(fieldName) {
                const field = document.getElementById(fieldName);
                if (!field.value.trim()) {
                    field.style.borderColor = '#f56565';
                    isValid = false;
                } else {
                    field.style.borderColor = '#e2e8f0';
                }
            });
            
            if (!isValid) {
                event.preventDefault();
                alert('Please fill in all required fields marked with *');
            }
        });

        // Auto-save form data to localStorage
        const formFields = ['name', 'species', 'breed', 'age', 'gender', 'size', 'color', 'vaccination_status', 'image_url', 'description', 'medical_info'];
        
        formFields.forEach(function(fieldName) {
            const field = document.getElementById(fieldName);
            if (field) {
                field.addEventListener('input', function() {
                    localStorage.setItem('petForm_' + fieldName, this.value);
                });
            }
        });

        // Load saved form data
        function loadSavedFormData() {
            formFields.forEach(function(fieldName) {
                const field = document.getElementById(fieldName);
                const savedValue = localStorage.getItem('petForm_' + fieldName);
                if (field && savedValue && !<?php echo $edit_pet ? 'true' : 'false'; ?>) {
                    field.value = savedValue;
                }
            });
        }

        // Clear saved form data on successful submit
        document.getElementById('petForm').addEventListener('submit', function() {
            formFields.forEach(function(fieldName) {
                localStorage.removeItem('petForm_' + fieldName);
            });
        });
    </script>
</body>
</html>
