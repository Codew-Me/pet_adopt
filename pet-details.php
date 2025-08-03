<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Details - Pet Adoption Center</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php 
    require_once 'config/database.php';
    include 'includes/header.php';
    
    $pet_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if (!$pet_id) {
        header('Location: pets.php');
        exit();
    }
    
    // Get pet details
    $stmt = $pdo->prepare("SELECT p.*, u.full_name as added_by_name FROM pets p LEFT JOIN users u ON p.added_by = u.id WHERE p.id = ?");
    $stmt->execute([$pet_id]);
    $pet = $stmt->fetch();
    
    if (!$pet) {
        header('Location: pets.php');
        exit();
    }
    
    // Check if user has pending request for this pet
    $has_pending_request = false;
    if (isLoggedIn()) {
        $stmt = $pdo->prepare("SELECT id FROM adoption_requests WHERE user_id = ? AND pet_id = ? AND status = 'Pending'");
        $stmt->execute([$_SESSION['user_id'], $pet_id]);
        $has_pending_request = $stmt->fetch() !== false;
    }
    ?>

    <div class="pet-details-container">
        <div class="container">
            <!-- Breadcrumb -->
            <nav class="breadcrumb">
                <a href="index.php">Home</a>
                <i class="fas fa-chevron-right"></i>
                <a href="pets.php">Pets</a>
                <i class="fas fa-chevron-right"></i>
                <span><?php echo htmlspecialchars($pet['name']); ?></span>
            </nav>
            
            <div class="pet-details-content">
                <!-- Pet Image Section -->
                <div class="pet-image-section">
                    <div class="main-image">
                        <img src="<?php echo $pet['image_url']; ?>" alt="<?php echo htmlspecialchars($pet['name']); ?>">
                        <div class="status-badge status-<?php echo strtolower($pet['status']); ?>">
                            <?php echo $pet['status']; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Pet Information Section -->
                <div class="pet-info-section">
                    <div class="pet-header">
                        <h1><?php echo htmlspecialchars($pet['name']); ?></h1>
                        <p class="pet-breed"><?php echo htmlspecialchars($pet['breed']); ?></p>
                    </div>
                    
                    <div class="pet-quick-info">
                        <div class="info-item">
                            <i class="fas fa-paw"></i>
                            <span class="label">Species:</span>
                            <span class="value"><?php echo htmlspecialchars($pet['species']); ?></span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-birthday-cake"></i>
                            <span class="label">Age:</span>
                            <span class="value"><?php echo $pet['age']; ?> years old</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-venus-mars"></i>
                            <span class="label">Gender:</span>
                            <span class="value"><?php echo $pet['gender']; ?></span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-ruler"></i>
                            <span class="label">Size:</span>
                            <span class="value"><?php echo $pet['size']; ?></span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-palette"></i>
                            <span class="label">Color:</span>
                            <span class="value"><?php echo htmlspecialchars($pet['color']); ?></span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-syringe"></i>
                            <span class="label">Vaccination:</span>
                            <span class="value"><?php echo $pet['vaccination_status']; ?></span>
                        </div>
                    </div>
                    
                    <div class="pet-description">
                        <h3>About <?php echo htmlspecialchars($pet['name']); ?></h3>
                        <p><?php echo nl2br(htmlspecialchars($pet['description'])); ?></p>
                    </div>
                    
                    <?php if ($pet['medical_info']): ?>
                    <div class="medical-info">
                        <h3><i class="fas fa-stethoscope"></i> Medical Information</h3>
                        <p><?php echo nl2br(htmlspecialchars($pet['medical_info'])); ?></p>
                    </div>
                    <?php endif; ?>
                    
                    <div class="adoption-actions">
                        <?php if ($pet['status'] === 'Available'): ?>
                            <?php if (isLoggedIn()): ?>
                                <?php if ($has_pending_request): ?>
                                    <button class="btn btn-warning btn-large" disabled>
                                        <i class="fas fa-clock"></i> Request Pending
                                    </button>
                                    <p class="pending-message">You have a pending adoption request for this pet. We'll contact you soon!</p>
                                <?php else: ?>
                                    <button class="btn btn-primary btn-large adopt-btn" data-pet-id="<?php echo $pet['id']; ?>">
                                        <i class="fas fa-heart"></i> Adopt <?php echo htmlspecialchars($pet['name']); ?>
                                    </button>
                                <?php endif; ?>
                            <?php else: ?>
                                <a href="login.php?redirect=<?php echo urlencode($_SERVER['REQUEST_URI']); ?>" class="btn btn-primary btn-large">
                                    <i class="fas fa-sign-in-alt"></i> Login to Adopt
                                </a>
                            <?php endif; ?>
                        <?php elseif ($pet['status'] === 'Pending'): ?>
                            <button class="btn btn-warning btn-large" disabled>
                                <i class="fas fa-clock"></i> Adoption Pending
                            </button>
                        <?php else: ?>
                            <button class="btn btn-success btn-large" disabled>
                                <i class="fas fa-check"></i> Already Adopted
                            </button>
                        <?php endif; ?>
                        
                        <div class="secondary-actions">
                            <button class="btn btn-secondary" onclick="sharePet()">
                                <i class="fas fa-share-alt"></i> Share
                            </button>
                            <button class="btn btn-secondary" onclick="favorPet()">
                                <i class="fas fa-heart"></i> Favorite
                            </button>
                        </div>
                    </div>
                    
                    <div class="pet-meta">
                        <p><i class="fas fa-calendar"></i> Listed on <?php echo date('F j, Y', strtotime($pet['created_at'])); ?></p>
                        <?php if ($pet['added_by_name']): ?>
                            <p><i class="fas fa-user"></i> Added by <?php echo htmlspecialchars($pet['added_by_name']); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Related Pets Section -->
            <div class="related-pets">
                <h2>Other Pets You Might Like</h2>
                <div class="pets-grid">
                    <?php
                    $stmt = $pdo->prepare("SELECT * FROM pets WHERE id != ? AND species = ? AND status = 'Available' ORDER BY RAND() LIMIT 3");
                    $stmt->execute([$pet_id, $pet['species']]);
                    $related_pets = $stmt->fetchAll();
                    
                    foreach ($related_pets as $related_pet):
                    ?>
                    <div class="pet-card">
                        <div class="pet-image">
                            <img src="<?php echo $related_pet['image_url']; ?>" alt="<?php echo htmlspecialchars($related_pet['name']); ?>">
                        </div>
                        <div class="pet-info">
                            <h3><?php echo htmlspecialchars($related_pet['name']); ?></h3>
                            <p class="pet-breed"><?php echo htmlspecialchars($related_pet['breed']); ?></p>
                            <div class="pet-details">
                                <span><i class="fas fa-birthday-cake"></i> <?php echo $related_pet['age']; ?> years</span>
                                <span><i class="fas fa-venus-mars"></i> <?php echo $related_pet['gender']; ?></span>
                            </div>
                            <div class="pet-actions">
                                <a href="pet-details.php?id=<?php echo $related_pet['id']; ?>" class="btn btn-primary">View Details</a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Adoption Modal -->
    <div id="adoptionModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Adopt <?php echo htmlspecialchars($pet['name']); ?></h2>
            <form id="adoptionForm">
                <input type="hidden" id="petId" name="pet_id" value="<?php echo $pet['id']; ?>">
                <div class="form-group">
                    <label for="notes">Why do you want to adopt <?php echo htmlspecialchars($pet['name']); ?>? Tell us about your experience with pets and living situation:</label>
                    <textarea id="notes" name="notes" rows="5" required placeholder="Please share your motivation for adopting this pet, your experience with animals, living situation, and how you plan to care for them..."></textarea>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Submit Adoption Request</button>
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <style>
    .pet-details-container {
        padding: 2rem 0;
        background: #f8f9fa;
        min-height: 80vh;
    }

    .breadcrumb {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 2rem;
        font-size: 0.9rem;
    }

    .breadcrumb a {
        color: #667eea;
        text-decoration: none;
    }

    .breadcrumb a:hover {
        text-decoration: underline;
    }

    .breadcrumb i {
        color: #666;
        font-size: 0.8rem;
    }

    .pet-details-content {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 3rem;
        margin-bottom: 4rem;
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    .pet-image-section {
        position: relative;
    }

    .main-image {
        position: relative;
        height: 500px;
        overflow: hidden;
    }

    .main-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .status-badge {
        position: absolute;
        top: 20px;
        right: 20px;
        padding: 0.5rem 1rem;
        border-radius: 25px;
        font-weight: 600;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status-available {
        background: #28a745;
        color: white;
    }

    .status-pending {
        background: #ffc107;
        color: #212529;
    }

    .status-adopted {
        background: #6c757d;
        color: white;
    }

    .pet-info-section {
        padding: 2.5rem;
    }

    .pet-header h1 {
        font-size: 2.5rem;
        color: #333;
        margin-bottom: 0.5rem;
    }

    .pet-breed {
        font-size: 1.2rem;
        color: #667eea;
        font-weight: 600;
        margin-bottom: 2rem;
    }

    .pet-quick-info {
        margin-bottom: 2rem;
    }

    .info-item {
        display: flex;
        align-items: center;
        margin-bottom: 1rem;
        padding: 0.75rem;
        background: #f8f9fa;
        border-radius: 8px;
    }

    .info-item i {
        color: #667eea;
        width: 20px;
        margin-right: 1rem;
    }

    .info-item .label {
        font-weight: 600;
        margin-right: 0.5rem;
        min-width: 100px;
    }

    .info-item .value {
        color: #666;
    }

    .pet-description,
    .medical-info {
        margin-bottom: 2rem;
        padding: 1.5rem;
        background: #f8f9fa;
        border-radius: 10px;
    }

    .pet-description h3,
    .medical-info h3 {
        color: #333;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .pet-description p,
    .medical-info p {
        line-height: 1.6;
        color: #666;
    }

    .adoption-actions {
        text-align: center;
        margin: 2rem 0;
    }

    .btn-large {
        padding: 1rem 2rem;
        font-size: 1.2rem;
        margin-bottom: 1rem;
        width: 100%;
    }

    .secondary-actions {
        display: flex;
        gap: 1rem;
        justify-content: center;
        margin-top: 1rem;
    }

    .pending-message {
        color: #856404;
        background: #fff3cd;
        border: 1px solid #ffeaa7;
        padding: 0.75rem;
        border-radius: 5px;
        margin-top: 1rem;
    }

    .pet-meta {
        border-top: 1px solid #eee;
        padding-top: 1.5rem;
        margin-top: 2rem;
    }

    .pet-meta p {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: #666;
        margin-bottom: 0.5rem;
    }

    .pet-meta i {
        color: #667eea;
    }

    .related-pets {
        margin-top: 4rem;
    }

    .related-pets h2 {
        text-align: center;
        margin-bottom: 2rem;
        color: #333;
    }

    @media (max-width: 768px) {
        .pet-details-content {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .main-image {
            height: 300px;
        }

        .pet-info-section {
            padding: 2rem 1.5rem;
        }

        .pet-header h1 {
            font-size: 2rem;
        }

        .secondary-actions {
            flex-direction: column;
        }
    }
    </style>

    <script src="assets/js/main.js"></script>
    <script>
    function sharePet() {
        if (navigator.share) {
            navigator.share({
                title: '<?php echo htmlspecialchars($pet['name']); ?> - Available for Adoption',
                text: 'Check out this adorable <?php echo strtolower($pet['species']); ?> looking for a loving home!',
                url: window.location.href
            });
        } else {
            // Fallback - copy to clipboard
            navigator.clipboard.writeText(window.location.href).then(() => {
                PetAdoptionApp.showAlert('success', 'Link copied to clipboard!');
            });
        }
    }

    function favorPet() {
        // This would integrate with a favorites system
        PetAdoptionApp.showAlert('info', 'Favorites feature coming soon!');
    }
    </script>
</body>
</html>
