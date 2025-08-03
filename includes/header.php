<!-- Header Navigation -->
<header class="header">
    <div class="container">
        <div class="header-content">
            <div class="logo">
                <h1><i class="fas fa-paw"></i> Pet<span>Adopt</span></h1>
            </div>
            
            <nav class="nav">
                <ul>
                    <li><a href="<?php echo ($_SERVER['PHP_SELF'] === '/pet/index.php' || basename($_SERVER['PHP_SELF']) === 'index.php') ? '#' : 'index.php'; ?>">Home</a></li>
                    <li><a href="pets.php">Browse Pets</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <?php if (isLoggedIn() && isAdmin()): ?>
                        <li><a href="admin/dashboard.php">Admin Panel</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
            
            <div class="user-menu">
                <?php if (isLoggedIn()): ?>
                    <div class="user-info">
                        <i class="fas fa-user"></i>
                        <span>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    </div>
                    <a href="dashboard.php" class="btn btn-secondary">Dashboard</a>
                    <a href="logout.php" class="btn btn-primary">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-secondary">Login</a>
                    <a href="register.php" class="btn btn-primary">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>
