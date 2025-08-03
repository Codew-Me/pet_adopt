<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Pet Adoption Center</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php 
    require_once 'config/database.php';
    
    $success = '';
    $error = '';
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone'] ?? '');
        $subject = trim($_POST['subject']);
        $message = trim($_POST['message']);
        
        if (empty($name) || empty($email) || empty($subject) || empty($message)) {
            $error = 'Please fill in all required fields.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } else {
            try {
                // Save message to database
                $stmt = $pdo->prepare("
                    INSERT INTO contact_messages (name, email, phone, subject, message) 
                    VALUES (?, ?, ?, ?, ?)
                ");
                
                if ($stmt->execute([$name, $email, $phone, $subject, $message])) {
                    $success = 'Thank you for your message! We will get back to you within 24 hours.';
                    // Clear form data
                    $_POST = [];
                } else {
                    $error = 'Sorry, there was an error sending your message. Please try again.';
                }
            } catch (Exception $e) {
                $error = 'Sorry, there was an error sending your message. Please try again.';
            }
            
            // Optional: Save to database
            try {
                $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, subject, message, created_at) VALUES (?, ?, ?, ?, NOW())");
                // Note: You would need to create this table in your database
                // $stmt->execute([$name, $email, $subject, $message]);
            } catch (Exception $e) {
                // If table doesn't exist, that's okay - just show success message
            }
        }
    }
    
    include 'includes/header.php'; 
    ?>

    <!-- Hero Section -->
    <section class="contact-hero">
        <div class="container">
            <div class="hero-content">
                <h1><i class="fas fa-phone-alt"></i> Contact Us</h1>
                <p>We're here to help you find your perfect pet companion</p>
            </div>
        </div>
    </section>

    <!-- Contact Content -->
    <section class="contact-content">
        <div class="container">
            <div class="contact-grid">
                <!-- Contact Information -->
                <div class="contact-info">
                    <h2>Get in Touch</h2>
                    <p>Have questions about our pets or the adoption process? We're here to help! Reach out to us using any of the methods below.</p>
                    
                    <div class="contact-methods">
                        <div class="contact-method">
                            <div class="method-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="method-info">
                                <h3>Visit Us</h3>
                                <p>123 Pet Street<br>Animal City, AC 12345<br>United States</p>
                            </div>
                        </div>
                        
                        <div class="contact-method">
                            <div class="method-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div class="method-info">
                                <h3>Call Us</h3>
                                <p><strong>Main:</strong> (555) 123-4567<br>
                                <strong>Emergency:</strong> (555) 123-4568</p>
                            </div>
                        </div>
                        
                        <div class="contact-method">
                            <div class="method-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="method-info">
                                <h3>Email Us</h3>
                                <p><strong>General:</strong> info@petadoption.com<br>
                                <strong>Adoptions:</strong> adopt@petadoption.com</p>
                            </div>
                        </div>
                        
                        <div class="contact-method">
                            <div class="method-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="method-info">
                                <h3>Hours</h3>
                                <p><strong>Mon-Fri:</strong> 9:00 AM - 6:00 PM<br>
                                <strong>Sat:</strong> 9:00 AM - 5:00 PM<br>
                                <strong>Sun:</strong> 10:00 AM - 4:00 PM</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Social Media -->
                    <div class="social-section">
                        <h3>Follow Us</h3>
                        <div class="social-links">
                            <a href="#" class="social-link">
                                <i class="fab fa-facebook"></i>
                                <span>Facebook</span>
                            </a>
                            <a href="#" class="social-link">
                                <i class="fab fa-instagram"></i>
                                <span>Instagram</span>
                            </a>
                            <a href="#" class="social-link">
                                <i class="fab fa-twitter"></i>
                                <span>Twitter</span>
                            </a>
                            <a href="#" class="social-link">
                                <i class="fab fa-youtube"></i>
                                <span>YouTube</span>
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Contact Form -->
                <div class="contact-form-section">
                    <h2>Send Us a Message</h2>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i>
                            <?php echo $success; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-error">
                            <i class="fas fa-exclamation-circle"></i>
                            <?php echo $error; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" class="contact-form" id="contactForm">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="name">Full Name *</label>
                                <input type="text" id="name" name="name" required 
                                    value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="email">Email Address *</label>
                                <input type="email" id="email" name="email" required 
                                    value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <input type="tel" id="phone" name="phone" 
                                    value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>"
                                    placeholder="(optional)">
                            </div>
                            
                            <div class="form-group">
                                <label for="subject">Subject *</label>
                                <select id="subject" name="subject" required>
                                    <option value="">Select a subject</option>
                                    <option value="General Inquiry" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'General Inquiry') ? 'selected' : ''; ?>>General Inquiry</option>
                                    <option value="Adoption Questions" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Adoption Questions') ? 'selected' : ''; ?>>Adoption Questions</option>
                                    <option value="Pet Care Tips" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Pet Care Tips') ? 'selected' : ''; ?>>Pet Care Tips</option>
                                    <option value="Volunteer Opportunities" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Volunteer Opportunities') ? 'selected' : ''; ?>>Volunteer Opportunities</option>
                                    <option value="Donation Information" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Donation Information') ? 'selected' : ''; ?>>Donation Information</option>
                                    <option value="Website Issues" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Website Issues') ? 'selected' : ''; ?>>Website Issues</option>
                                    <option value="Other" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="message">Message *</label>
                            <textarea id="message" name="message" rows="6" required 
                                placeholder="Please provide details about your inquiry..."><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label class="checkbox-container">
                                <input type="checkbox" name="newsletter">
                                <span class="checkmark"></span>
                                Subscribe to our newsletter for pet care tips and adoption updates
                            </label>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-large">
                            <i class="fas fa-paper-plane"></i> Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section">
        <div class="container">
            <h2>Frequently Asked Questions</h2>
            <div class="faq-grid">
                <div class="faq-item">
                    <h3><i class="fas fa-question-circle"></i> What is the adoption process?</h3>
                    <p>Our adoption process includes browsing available pets, submitting an application, meeting the pet, and completing the adoption paperwork. We ensure every match is perfect for both pet and family.</p>
                </div>
                
                <div class="faq-item">
                    <h3><i class="fas fa-question-circle"></i> Are there adoption fees?</h3>
                    <p>Yes, adoption fees help cover veterinary care, vaccinations, and other care costs. Fees vary by pet type and age. Contact us for specific information about adoption fees.</p>
                </div>
                
                <div class="faq-item">
                    <h3><i class="fas fa-question-circle"></i> What if my new pet doesn't fit in?</h3>
                    <p>We offer a 30-day trial period for all adoptions. If there are any issues, we'll work with you to find solutions or help you find a better match if needed.</p>
                </div>
                
                <div class="faq-item">
                    <h3><i class="fas fa-question-circle"></i> Do you provide ongoing support?</h3>
                    <p>Absolutely! We provide ongoing support including training resources, behavioral guidance, and veterinary recommendations to ensure successful adoptions.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="map-section">
        <div class="container">
            <h2>Find Us</h2>
            <div class="map-container">
                <div class="map-embed">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3024.5273748570896!2d-74.00599908459418!3d40.71278997932847!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25a22a3bda30d%3A0xb89d1fe6bc499443!2sDowntown%20Conference%20Center!5e0!3m2!1sen!2sus!4v1609459728645!5m2!1sen!2sus"
                        width="100%" 
                        height="400" 
                        style="border:0; border-radius: 10px;" 
                        allowfullscreen="" 
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
                <div class="map-info">
                    <div class="address-card">
                        <h3><i class="fas fa-map-marker-alt"></i> Visit Our Shelter</h3>
                        <p class="address">123 Pet Street, Animal City, AC 12345</p>
                        <div class="contact-details">
                            <p><i class="fas fa-phone"></i> (555) 123-4567</p>
                            <p><i class="fas fa-envelope"></i> info@petadoption.com</p>
                            <p><i class="fas fa-clock"></i> Mon-Sat: 9AM-6PM, Sun: 10AM-4PM</p>
                        </div>
                        <div class="directions-btn">
                            <a href="https://maps.google.com/?q=123+Pet+Street,+Animal+City,+AC+12345" target="_blank" class="btn btn-primary">
                                <i class="fas fa-directions"></i> Get Directions
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <style>
    .contact-hero {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.9), rgba(118, 75, 162, 0.9)), url('https://images.unsplash.com/photo-1415369629372-26f2fe60c467?w=1200') center/cover;
        color: white;
        padding: 6rem 0;
        text-align: center;
    }

    .contact-hero h1 {
        font-size: 3rem;
        margin-bottom: 1rem;
    }

    .contact-hero p {
        font-size: 1.3rem;
        opacity: 0.9;
    }

    .contact-content {
        padding: 4rem 0;
        background: white;
    }

    .contact-grid {
        display: grid;
        grid-template-columns: 1fr 1.2fr;
        gap: 4rem;
    }

    .contact-info h2 {
        color: #333;
        margin-bottom: 1rem;
        font-size: 2rem;
    }

    .contact-info > p {
        color: #666;
        line-height: 1.6;
        margin-bottom: 2rem;
        font-size: 1.1rem;
    }

    .contact-methods {
        margin-bottom: 3rem;
    }

    .contact-method {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        margin-bottom: 2rem;
        padding: 1.5rem;
        background: #f8f9fa;
        border-radius: 10px;
    }

    .method-icon {
        width: 50px;
        height: 50px;
        background: #667eea;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.2rem;
        flex-shrink: 0;
    }

    .method-info h3 {
        color: #333;
        margin-bottom: 0.5rem;
        font-size: 1.2rem;
    }

    .method-info p {
        color: #666;
        line-height: 1.5;
        margin: 0;
    }

    .social-section {
        margin-top: 2rem;
    }

    .social-section h3 {
        color: #333;
        margin-bottom: 1rem;
    }

    .social-links {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .social-link {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1rem;
        background: #667eea;
        color: white;
        text-decoration: none;
        border-radius: 25px;
        transition: all 0.3s ease;
        font-size: 0.9rem;
    }

    .social-link:hover {
        background: #5a6fd8;
        transform: translateY(-2px);
        text-decoration: none;
        color: white;
    }

    .contact-form-section {
        background: #f8f9fa;
        padding: 2.5rem;
        border-radius: 15px;
    }

    .contact-form-section h2 {
        color: #333;
        margin-bottom: 2rem;
        font-size: 2rem;
    }

    .contact-form .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }

    .contact-form .form-group {
        margin-bottom: 1.5rem;
    }

    .contact-form label {
        display: block;
        margin-bottom: 0.5rem;
        color: #333;
        font-weight: 600;
    }

    .contact-form input,
    .contact-form select,
    .contact-form textarea {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 1rem;
        transition: border-color 0.3s ease;
    }

    .contact-form input:focus,
    .contact-form select:focus,
    .contact-form textarea:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .contact-form textarea {
        resize: vertical;
        min-height: 120px;
    }

    .checkbox-container {
        display: flex;
        align-items: flex-start;
        cursor: pointer;
        font-size: 0.9rem;
        line-height: 1.4;
    }

    .checkbox-container input {
        margin-right: 0.5rem;
        margin-top: 0.2rem;
        width: auto;
    }

    .btn-large {
        width: 100%;
        padding: 1rem 2rem;
        font-size: 1.1rem;
    }

    .faq-section {
        padding: 4rem 0;
        background: #f8f9fa;
    }

    .faq-section h2 {
        text-align: center;
        color: #333;
        margin-bottom: 3rem;
        font-size: 2.5rem;
    }

    .faq-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
    }

    .faq-item {
        background: white;
        padding: 2rem;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .faq-item h3 {
        color: #333;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 1.2rem;
    }

    .faq-item h3 i {
        color: #667eea;
    }

    .faq-item p {
        color: #666;
        line-height: 1.6;
    }

    .map-section {
        padding: 4rem 0;
        background: white;
    }

    .map-section h2 {
        text-align: center;
        color: #333;
        margin-bottom: 2rem;
        font-size: 2.5rem;
    }

    .map-section {
        padding: 4rem 0;
        background: #f8f9fa;
    }

    .map-section h2 {
        text-align: center;
        margin-bottom: 2rem;
        font-size: 2.5rem;
    }

    .map-container {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 2rem;
        align-items: start;
    }

    .map-embed {
        position: relative;
        overflow: hidden;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    .map-embed iframe {
        width: 100%;
        height: 400px;
        border: none;
    }

    .map-info {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .address-card {
        background: white;
        padding: 2rem;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        border: 1px solid #eee;
    }

    .address-card h3 {
        color: #667eea;
        margin-bottom: 1rem;
        font-size: 1.3rem;
    }

    .address-card h3 i {
        margin-right: 0.5rem;
    }

    .address {
        font-size: 1.1rem;
        font-weight: 600;
        color: #333;
        margin-bottom: 1.5rem;
        line-height: 1.5;
    }

    .contact-details {
        margin-bottom: 1.5rem;
    }

    .contact-details p {
        margin: 0.5rem 0;
        color: #666;
        display: flex;
        align-items: center;
    }

    .contact-details i {
        margin-right: 0.8rem;
        color: #667eea;
        width: 20px;
        text-align: center;
    }

    .directions-btn {
        text-align: center;
    }

    .directions-btn .btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.8rem 1.5rem;
        text-decoration: none;
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    @media (max-width: 768px) {
        .contact-hero h1 {
            font-size: 2.5rem;
        }

        .contact-grid {
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        .contact-form .form-row {
            grid-template-columns: 1fr;
        }

        .social-links {
            justify-content: center;
        }

        .faq-grid {
            grid-template-columns: 1fr;
        }

        .map-container {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }

        .map-embed iframe {
            height: 300px;
        }

        .address-card {
            padding: 1.5rem;
        }
    }
    </style>

    <script>
    // Form validation
    document.getElementById('contactForm').addEventListener('submit', function(e) {
        const name = document.getElementById('name').value.trim();
        const email = document.getElementById('email').value.trim();
        const subject = document.getElementById('subject').value;
        const message = document.getElementById('message').value.trim();
        
        if (!name || !email || !subject || !message) {
            e.preventDefault();
            alert('Please fill in all required fields.');
            return false;
        }
        
        // Email validation
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            e.preventDefault();
            alert('Please enter a valid email address.');
            return false;
        }
    });

    // Auto-resize textarea
    document.getElementById('message').addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = this.scrollHeight + 'px';
    });
    </script>
</body>
</html>
