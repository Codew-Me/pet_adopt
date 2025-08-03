<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Pets - Pet Adoption Center</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php 
    require_once 'config/database.php';
    include 'includes/header.php';
    
    // Get filter parameters
    $species_filter = $_GET['species'] ?? '';
    $size_filter = $_GET['size'] ?? '';
    $age_filter = $_GET['age'] ?? '';
    $search = $_GET['search'] ?? '';
    
    // Build query with filters
    $where_conditions = ["status = 'Available'"];
    $params = [];
    
    if ($species_filter) {
        $where_conditions[] = "species = ?";
        $params[] = $species_filter;
    }
    
    if ($size_filter) {
        $where_conditions[] = "size = ?";
        $params[] = $size_filter;
    }
    
    if ($search) {
        $where_conditions[] = "(name LIKE ? OR breed LIKE ? OR description LIKE ?)";
        $search_param = "%{$search}%";
        $params[] = $search_param;
        $params[] = $search_param;
        $params[] = $search_param;
    }
    
    $where_clause = implode(' AND ', $where_conditions);
    
    // Get total count for pagination
    $count_query = "SELECT COUNT(*) FROM pets WHERE {$where_clause}";
    $stmt = $pdo->prepare($count_query);
    $stmt->execute($params);
    $total_pets = $stmt->fetchColumn();
    
    // Pagination
    $per_page = 12;
    $page = max(1, intval($_GET['page'] ?? 1));
    $offset = ($page - 1) * $per_page;
    $total_pages = ceil($total_pets / $per_page);
    
    // Get pets with pagination
    $query = "SELECT * FROM pets WHERE {$where_clause} ORDER BY created_at DESC LIMIT {$per_page} OFFSET {$offset}";
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $pets = $stmt->fetchAll();
    
    // Get statistics for the hero section
    $stats_query = "SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN species = 'Dog' THEN 1 ELSE 0 END) as dogs,
        SUM(CASE WHEN species = 'Cat' THEN 1 ELSE 0 END) as cats
        FROM pets WHERE status = 'Available'";
    $stats = $pdo->query($stats_query)->fetch();
    ?>

    <!-- Hero Section -->
    <section class="pets-hero">
        <div class="container">
            <div class="hero-content">
                <h1><i class="fas fa-search"></i> Find Your Perfect Companion</h1>
                <p>Browse our <?php echo $stats['total']; ?> available pets and find your new best friend!</p>
                
                <div class="hero-stats">
                    <div class="stat">
                        <i class="fas fa-paw"></i>
                        <span><?php echo $stats['total']; ?> Pets Available</span>
                    </div>
                    <div class="stat">
                        <i class="fas fa-dog"></i>
                        <span><?php echo $stats['dogs']; ?> Dogs</span>
                    </div>
                    <div class="stat">
                        <i class="fas fa-cat"></i>
                        <span><?php echo $stats['cats']; ?> Cats</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Search and Filters -->
    <section class="search-filters">
        <div class="container">
            <form method="GET" class="filter-form" id="filterForm">
                <div class="search-row">
                    <div class="search-group">
                        <i class="fas fa-search"></i>
                        <input type="text" name="search" placeholder="Search by name, breed, or description..." 
                               value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Search
                    </button>
                </div>
                
                <div class="filters-row">
                    <select name="species" onchange="this.form.submit()">
                        <option value="">All Species</option>
                        <option value="Dog" <?php echo $species_filter === 'Dog' ? 'selected' : ''; ?>>Dogs</option>
                        <option value="Cat" <?php echo $species_filter === 'Cat' ? 'selected' : ''; ?>>Cats</option>
                    </select>
                    
                    <select name="size" onchange="this.form.submit()">
                        <option value="">All Sizes</option>
                        <option value="Small" <?php echo $size_filter === 'Small' ? 'selected' : ''; ?>>Small</option>
                        <option value="Medium" <?php echo $size_filter === 'Medium' ? 'selected' : ''; ?>>Medium</option>
                        <option value="Large" <?php echo $size_filter === 'Large' ? 'selected' : ''; ?>>Large</option>
                    </select>
                    
                    <select name="age" onchange="this.form.submit()">
                        <option value="">All Ages</option>
                        <option value="young" <?php echo $age_filter === 'young' ? 'selected' : ''; ?>>Young (0-2 years)</option>
                        <option value="adult" <?php echo $age_filter === 'adult' ? 'selected' : ''; ?>>Adult (3-7 years)</option>
                        <option value="senior" <?php echo $age_filter === 'senior' ? 'selected' : ''; ?>>Senior (8+ years)</option>
                    </select>
                    
                    <?php if ($species_filter || $size_filter || $age_filter || $search): ?>
                        <a href="pets.php" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Clear Filters
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </section>

    <!-- Results Header -->
    <section class="results-header">
        <div class="container">
            <div class="results-info">
                <h2>
                    <?php if ($search || $species_filter || $size_filter || $age_filter): ?>
                        Search Results
                    <?php else: ?>
                        All Available Pets
                    <?php endif ?>
                </h2>
                <p>
                    Showing <?php echo count($pets); ?> of <?php echo $total_pets; ?> pets
                    <?php if ($search): ?>
                        for "<?php echo htmlspecialchars($search); ?>"
                    <?php endif; ?>
                </p>
            </div>
            
            <div class="sort-options">
                <label for="sort">Sort by:</label>
                <select id="sort" onchange="sortPets(this.value)">
                    <option value="newest">Newest First</option>
                    <option value="oldest">Oldest First</option>
                    <option value="name_asc">Name (A-Z)</option>
                    <option value="name_desc">Name (Z-A)</option>
                    <option value="age_young">Age (Young First)</option>
                    <option value="age_old">Age (Old First)</option>
                </select>
            </div>
        </div>
    </section>

    <!-- Pets Grid -->
    <section class="pets-grid-section">
        <div class="container">
            <?php if (empty($pets)): ?>
                <div class="no-results">
                    <i class="fas fa-search"></i>
                    <h3>No pets found</h3>
                    <p>Try adjusting your search or filter criteria to see more pets.</p>
                    <a href="pets.php" class="btn btn-primary">
                        <i class="fas fa-eye"></i> View All Pets
                    </a>
                </div>
            <?php else: ?>
                <div class="pets-grid" id="petsGrid">
                    <?php foreach ($pets as $pet): ?>
                    <div class="pet-card" data-species="<?php echo $pet['species']; ?>" 
                         data-size="<?php echo $pet['size']; ?>" data-age="<?php echo $pet['age']; ?>"
                         data-name="<?php echo htmlspecialchars($pet['name']); ?>" 
                         data-created="<?php echo $pet['created_at']; ?>">
                        <div class="pet-image">
                            <img src="<?php echo $pet['image_url']; ?>" alt="<?php echo htmlspecialchars($pet['name']); ?>">
                            <div class="pet-status"><?php echo $pet['status']; ?></div>
                            <div class="pet-overlay">
                                <a href="pet-details.php?id=<?php echo $pet['id']; ?>" class="overlay-btn">
                                    <i class="fas fa-eye"></i> View Details
                                </a>
                            </div>
                        </div>
                        <div class="pet-info">
                            <h3><?php echo htmlspecialchars($pet['name']); ?></h3>
                            <p class="pet-breed"><?php echo htmlspecialchars($pet['breed']); ?></p>
                            <div class="pet-details">
                                <span><i class="fas fa-birthday-cake"></i> <?php echo $pet['age']; ?> years</span>
                                <span><i class="fas fa-venus-mars"></i> <?php echo $pet['gender']; ?></span>
                                <span><i class="fas fa-ruler"></i> <?php echo $pet['size']; ?></span>
                            </div>
                            <p class="pet-description"><?php echo htmlspecialchars(substr($pet['description'], 0, 100)) . '...'; ?></p>
                            <div class="pet-actions">
                                <a href="pet-details.php?id=<?php echo $pet['id']; ?>" class="btn btn-primary">
                                    <i class="fas fa-info-circle"></i> Learn More
                                </a>
                                <?php if (isLoggedIn()): ?>
                                    <button class="btn btn-secondary adopt-btn" data-pet-id="<?php echo $pet['id']; ?>">
                                        <i class="fas fa-heart"></i> Adopt Me
                                    </button>
                                <?php else: ?>
                                    <a href="login.php" class="btn btn-secondary">
                                        <i class="fas fa-sign-in-alt"></i> Login to Adopt
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                <div class="pagination">
                    <?php if ($page > 1): ?>
                        <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page - 1])); ?>" class="pagination-btn">
                            <i class="fas fa-chevron-left"></i> Previous
                        </a>
                    <?php endif; ?>
                    
                    <div class="pagination-numbers">
                        <?php
                        $start = max(1, $page - 2);
                        $end = min($total_pages, $page + 2);
                        
                        for ($i = $start; $i <= $end; $i++):
                        ?>
                            <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>" 
                               class="pagination-number <?php echo $i === $page ? 'active' : ''; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>
                    </div>
                    
                    <?php if ($page < $total_pages): ?>
                        <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page + 1])); ?>" class="pagination-btn">
                            Next <i class="fas fa-chevron-right"></i>
                        </a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </section>

    <!-- Adoption Modal -->
    <div id="adoptionModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Adoption Request</h2>
            <form id="adoptionForm">
                <input type="hidden" id="petId" name="pet_id">
                <div class="form-group">
                    <label for="notes">Why do you want to adopt this pet? Tell us about your experience with pets:</label>
                    <textarea id="notes" name="notes" rows="4" required></textarea>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Submit Request</button>
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <style>
    .pets-hero {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.9), rgba(118, 75, 162, 0.9)), url('https://images.unsplash.com/photo-1601758228041-f3b2795255f1?w=1200') center/cover;
        color: white;
        padding: 4rem 0;
        text-align: center;
    }

    .pets-hero h1 {
        font-size: 3rem;
        margin-bottom: 1rem;
    }

    .pets-hero p {
        font-size: 1.3rem;
        margin-bottom: 2rem;
        opacity: 0.9;
    }

    .hero-stats {
        display: flex;
        justify-content: center;
        gap: 2rem;
        flex-wrap: wrap;
    }

    .hero-stats .stat {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        background: rgba(255,255,255,0.2);
        padding: 0.75rem 1.5rem;
        border-radius: 25px;
        backdrop-filter: blur(10px);
    }

    .hero-stats .stat i {
        font-size: 1.2rem;
    }

    .search-filters {
        background: white;
        padding: 2rem 0;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .filter-form {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .search-row {
        display: flex;
        gap: 1rem;
        align-items: center;
    }

    .search-group {
        flex: 1;
        position: relative;
        display: flex;
        align-items: center;
    }

    .search-group i {
        position: absolute;
        left: 15px;
        color: #666;
        z-index: 1;
    }

    .search-group input {
        width: 100%;
        padding: 0.75rem 0.75rem 0.75rem 45px;
        border: 1px solid #ddd;
        border-radius: 25px;
        font-size: 1rem;
    }

    .filters-row {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .filters-row select {
        padding: 0.75rem;
        border: 1px solid #ddd;
        border-radius: 5px;
        background: white;
        font-size: 1rem;
        min-width: 150px;
    }

    .results-header {
        background: #f8f9fa;
        padding: 2rem 0;
    }

    .results-header .container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .results-info h2 {
        color: #333;
        margin-bottom: 0.5rem;
        font-size: 2rem;
    }

    .results-info p {
        color: #666;
        font-size: 1rem;
    }

    .sort-options {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .sort-options label {
        color: #666;
        font-weight: 600;
    }

    .sort-options select {
        padding: 0.5rem;
        border: 1px solid #ddd;
        border-radius: 5px;
        background: white;
    }

    .pets-grid-section {
        padding: 2rem 0 4rem;
        background: #f8f9fa;
    }

    .pets-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 2rem;
        margin-bottom: 3rem;
    }

    .pet-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .pet-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }

    .pet-image {
        position: relative;
        height: 250px;
        overflow: hidden;
    }

    .pet-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .pet-card:hover .pet-image img {
        transform: scale(1.05);
    }

    .pet-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.7);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .pet-card:hover .pet-overlay {
        opacity: 1;
    }

    .overlay-btn {
        color: white;
        text-decoration: none;
        padding: 0.75rem 1.5rem;
        border: 2px solid white;
        border-radius: 25px;
        transition: all 0.3s ease;
    }

    .overlay-btn:hover {
        background: white;
        color: #333;
        text-decoration: none;
    }

    .no-results {
        text-align: center;
        padding: 4rem 2rem;
        color: #666;
    }

    .no-results i {
        font-size: 4rem;
        color: #ddd;
        margin-bottom: 1rem;
    }

    .no-results h3 {
        margin-bottom: 1rem;
        color: #333;
        font-size: 1.8rem;
    }

    .no-results p {
        margin-bottom: 2rem;
        font-size: 1.1rem;
    }

    .pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 0.5rem;
        margin-top: 2rem;
    }

    .pagination-btn,
    .pagination-number {
        padding: 0.75rem 1rem;
        border: 1px solid #ddd;
        background: white;
        color: #333;
        text-decoration: none;
        border-radius: 5px;
        transition: all 0.3s ease;
    }

    .pagination-btn:hover,
    .pagination-number:hover {
        background: #667eea;
        color: white;
        text-decoration: none;
    }

    .pagination-number.active {
        background: #667eea;
        color: white;
        border-color: #667eea;
    }

    @media (max-width: 768px) {
        .pets-hero h1 {
            font-size: 2.5rem;
        }

        .hero-stats {
            flex-direction: column;
            align-items: center;
        }

        .search-row {
            flex-direction: column;
        }

        .filters-row {
            justify-content: center;
        }

        .results-header .container {
            flex-direction: column;
            text-align: center;
        }

        .pets-grid {
            grid-template-columns: 1fr;
        }
    }
    </style>

    <script src="assets/js/main.js"></script>
    <script>
    function sortPets(sortBy) {
        const grid = document.getElementById('petsGrid');
        const cards = Array.from(grid.children);
        
        cards.sort((a, b) => {
            switch(sortBy) {
                case 'newest':
                    return new Date(b.dataset.created) - new Date(a.dataset.created);
                case 'oldest':
                    return new Date(a.dataset.created) - new Date(b.dataset.created);
                case 'name_asc':
                    return a.dataset.name.localeCompare(b.dataset.name);
                case 'name_desc':
                    return b.dataset.name.localeCompare(a.dataset.name);
                case 'age_young':
                    return parseInt(a.dataset.age) - parseInt(b.dataset.age);
                case 'age_old':
                    return parseInt(b.dataset.age) - parseInt(a.dataset.age);
                default:
                    return 0;
            }
        });
        
        cards.forEach(card => grid.appendChild(card));
    }
    </script>
</body>
</html>
