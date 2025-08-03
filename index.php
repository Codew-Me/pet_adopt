<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Adoption Center</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php 
    require_once 'config/database.php';
    include 'includes/header.php'; 
    ?>

    <!-- Hero Section -->
    <section class="hero">
        <!-- Animated Background -->
        <div class="hero-bg">
            <div class="bg-image bg-1"></div>
            <div class="bg-image bg-2"></div>
            <div class="bg-image bg-3"></div>
        </div>
        <div class="hero-overlay"></div>
        <div class="container">
            <div class="hero-content">
                <h1>Find Your Perfect Companion</h1>
                <p>Give a loving home to pets in need. Browse our available pets and find your new best friend today!</p>
                <div class="hero-buttons">
                    <a href="pets.php" class="btn btn-primary">
                        <i class="fas fa-paw"></i> View Pets
                    </a>
                    <a href="about.php" class="btn btn-secondary">
                        <i class="fas fa-info-circle"></i> Learn More
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <i class="fas fa-heart"></i>
                    <h3><?php 
                    $stmt = $pdo->query("SELECT COUNT(*) FROM pets WHERE status = 'Adopted'");
                    echo $stmt->fetchColumn();
                    ?></h3>
                    <p>Pets Adopted</p>
                </div>
                <div class="stat-item">
                    <i class="fas fa-paw"></i>
                    <h3><?php 
                    $stmt = $pdo->query("SELECT COUNT(*) FROM pets WHERE status = 'Available'");
                    echo $stmt->fetchColumn();
                    ?></h3>
                    <p>Available Pets</p>
                </div>
                <div class="stat-item">
                    <i class="fas fa-users"></i>
                    <h3><?php 
                    $stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE user_type = 'user'");
                    echo $stmt->fetchColumn();
                    ?></h3>
                    <p>Happy Families</p>
                </div>
                <div class="stat-item">
                    <i class="fas fa-calendar"></i>
                    <h3>5+</h3>
                    <p>Years of Service</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Pets Section -->
    <section id="pets" class="featured-pets">
        <div class="container">
            <h2>Available Pets</h2>
            <p>These loving animals are looking for their forever homes</p>
            
            <!-- Filter Controls -->
            <div class="filters">
                <select id="speciesFilter">
                    <option value="">All Species</option>
                    <option value="Dog">Dogs</option>
                    <option value="Cat">Cats</option>
                </select>
                <select id="sizeFilter">
                    <option value="">All Sizes</option>
                    <option value="Small">Small</option>
                    <option value="Medium">Medium</option>
                    <option value="Large">Large</option>
                </select>
                <select id="ageFilter">
                    <option value="">All Ages</option>
                    <option value="young">Young (0-2 years)</option>
                    <option value="adult">Adult (3-7 years)</option>
                    <option value="senior">Senior (8+ years)</option>
                </select>
            </div>

            <div class="pets-grid" id="petsGrid">
                <?php
                $stmt = $pdo->query("SELECT * FROM pets WHERE status = 'Available' ORDER BY created_at DESC");
                $pets = $stmt->fetchAll();
                
                foreach ($pets as $pet):
                ?>
                <div class="pet-card" data-species="<?php echo $pet['species']; ?>" data-size="<?php echo $pet['size']; ?>" data-age="<?php echo $pet['age']; ?>">
                    <div class="pet-image">
                        <img src="<?php echo $pet['image_url']; ?>" alt="<?php echo htmlspecialchars($pet['name']); ?>">
                        <div class="pet-status"><?php echo $pet['status']; ?></div>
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
                            <a href="pet-details.php?id=<?php echo $pet['id']; ?>" class="btn btn-primary">View Details</a>
                            <?php if (isLoggedIn()): ?>
                                <button class="btn btn-secondary adopt-btn" data-pet-id="<?php echo $pet['id']; ?>">
                                    <i class="fas fa-heart"></i> Adopt Me
                                </button>
                            <?php else: ?>
                                <a href="login.php" class="btn btn-secondary">Login to Adopt</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="text-center" style="margin-top: 2rem;">
                <a href="pets.php" class="btn btn-primary">View All Pets</a>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="how-it-works">
        <div class="container">
            <h2>How Pet Adoption Works</h2>
            <div class="steps-grid">
                <div class="step">
                    <div class="step-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <h3>1. Browse Pets</h3>
                    <p>Explore our available pets and find the one that matches your lifestyle and preferences.</p>
                </div>
                <div class="step">
                    <div class="step-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3>2. Submit Application</h3>
                    <p>Fill out an adoption application and tell us why you'd be a great pet parent.</p>
                </div>
                <div class="step">
                    <div class="step-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3>3. Meet & Adopt</h3>
                    <p>Meet your chosen pet, complete the adoption process, and welcome your new family member!</p>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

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

    <script src="assets/js/main.js"></script>
</body>
</html>
