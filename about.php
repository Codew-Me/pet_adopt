<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Pet Adoption Center</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php 
    require_once 'config/database.php';
    include 'includes/header.php'; 
    ?>

    <!-- Hero Section -->
    <section class="about-hero">
        <div class="container">
            <div class="hero-content">
                <h1><i class="fas fa-heart"></i> About PetAdopt</h1>
                <p>Connecting loving hearts with furry souls since 2020</p>
            </div>
        </div>
    </section>

    <!-- Mission Section -->
    <section class="mission-section">
        <div class="container">
            <div class="mission-content">
                <div class="mission-text">
                    <h2>Our Mission</h2>
                    <p>At PetAdopt, we believe every pet deserves a loving home and every family deserves the unconditional love of a pet companion. Our mission is to create meaningful connections between abandoned pets and caring families, reducing pet homelessness while bringing joy to countless lives.</p>
                    
                    <div class="mission-points">
                        <div class="point">
                            <i class="fas fa-heart"></i>
                            <h3>Compassionate Care</h3>
                            <p>We provide comprehensive care for all pets in our program, ensuring they're healthy, happy, and ready for their forever homes.</p>
                        </div>
                        
                        <div class="point">
                            <i class="fas fa-handshake"></i>
                            <h3>Perfect Matches</h3>
                            <p>Our thorough adoption process ensures that pets and families are perfectly matched for a lifetime of happiness together.</p>
                        </div>
                        
                        <div class="point">
                            <i class="fas fa-home"></i>
                            <h3>Forever Homes</h3>
                            <p>We're committed to finding permanent, loving homes where pets can thrive and families can experience the joy of pet companionship.</p>
                        </div>
                    </div>
                </div>
                
                <div class="mission-image">
                    <img src="https://images.unsplash.com/photo-1548199973-03cce0bbc87b?w=600" alt="Happy pets and families">
                </div>
            </div>
        </div>
    </section>

    <!-- Our Story Section -->
    <section class="story-section">
        <div class="container">
            <h2>Our Story</h2>
            <div class="story-content">
                <p>PetAdopt was founded in 2020 by a group of passionate animal lovers who saw the growing need for a modern, efficient pet adoption platform. What started as a small local initiative has grown into a comprehensive adoption center that has successfully placed over 1,000 pets in loving homes.</p>
                
                <p>Our founders, Sarah Johnson and Mike Chen, were inspired by their own rescue pets and wanted to make the adoption process easier and more accessible for everyone. They envisioned a place where technology meets compassion, creating seamless connections between pets and their future families.</p>
                
                <div class="achievements">
                    <div class="achievement">
                        <div class="number">1,200+</div>
                        <div class="label">Pets Adopted</div>
                    </div>
                    <div class="achievement">
                        <div class="number">850+</div>
                        <div class="label">Happy Families</div>
                    </div>
                    <div class="achievement">
                        <div class="number">5</div>
                        <div class="label">Years of Service</div>
                    </div>
                    <div class="achievement">
                        <div class="number">98%</div>
                        <div class="label">Success Rate</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="team-section">
        <div class="container">
            <h2>Meet Our Team</h2>
            <div class="team-grid">
                <div class="team-member">
                    <div class="member-image">
                        <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="Sarah Johnson" loading="lazy" onerror="this.src='https://via.placeholder.com/300x300/667eea/ffffff?text=SJ'">
                    </div>
                    <h3>Sarah Johnson</h3>
                    <p class="title">Founder & Director</p>
                    <p>Sarah has over 10 years of experience in animal welfare and is passionate about creating better lives for pets and their families.</p>
                </div>
                
                <div class="team-member">
                    <div class="member-image">
                        <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Mike Chen" loading="lazy" onerror="this.src='https://via.placeholder.com/300x300/667eea/ffffff?text=MC'">
                    </div>
                    <h3>Mike Chen</h3>
                    <p class="title">Co-Founder & Operations Manager</p>
                    <p>Mike brings his background in technology and business operations to streamline our adoption processes and improve user experience.</p>
                </div>
                
                <div class="team-member">
                    <div class="member-image">
                        <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Dr. Emily Rodriguez" loading="lazy" onerror="this.src='https://via.placeholder.com/300x300/667eea/ffffff?text=ER'">
                    </div>
                    <h3>Dr. Emily Rodriguez</h3>
                    <p class="title">Head Veterinarian</p>
                    <p>Dr. Rodriguez ensures all our pets receive the best medical care and are healthy before they go to their new homes.</p>
                </div>
                
                <div class="team-member">
                    <div class="member-image">
                        <img src="https://randomuser.me/api/portraits/men/46.jpg" alt="James Wilson" loading="lazy" onerror="this.src='https://via.placeholder.com/300x300/667eea/ffffff?text=JW'">
                    </div>
                    <h3>James Wilson</h3>
                    <p class="title">Adoption Coordinator</p>
                    <p>James works closely with families throughout the adoption process, ensuring perfect matches between pets and their new families.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="values-section">
        <div class="container">
            <h2>Our Values</h2>
            <div class="values-grid">
                <div class="value-item">
                    <i class="fas fa-heart"></i>
                    <h3>Compassion</h3>
                    <p>We treat every pet with love, respect, and dignity, ensuring their physical and emotional well-being.</p>
                </div>
                
                <div class="value-item">
                    <i class="fas fa-shield-alt"></i>
                    <h3>Integrity</h3>
                    <p>We maintain the highest standards of honesty and transparency in all our interactions.</p>
                </div>
                
                <div class="value-item">
                    <i class="fas fa-users"></i>
                    <h3>Community</h3>
                    <p>We build strong relationships within our community to create a network of support for pets and families.</p>
                </div>
                
                <div class="value-item">
                    <i class="fas fa-award"></i>
                    <h3>Excellence</h3>
                    <p>We strive for excellence in everything we do, from pet care to customer service.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2>Ready to Find Your Perfect Companion?</h2>
                <p>Browse our available pets and start your adoption journey today!</p>
                <div class="cta-buttons">
                    <a href="pets.php" class="btn btn-primary">
                        <i class="fas fa-search"></i> Browse Pets
                    </a>
                    <a href="contact.php" class="btn btn-secondary">
                        <i class="fas fa-phone"></i> Contact Us
                    </a>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <style>
    .about-hero {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.9), rgba(118, 75, 162, 0.9)), url('https://images.unsplash.com/photo-1450778869180-41d0601e046e?w=1200') center/cover;
        color: white;
        padding: 6rem 0;
        text-align: center;
    }

    .about-hero h1 {
        font-size: 3rem;
        margin-bottom: 1rem;
    }

    .about-hero p {
        font-size: 1.3rem;
        opacity: 0.9;
    }

    .mission-section {
        padding: 4rem 0;
        background: white;
    }

    .mission-content {
        display: grid;
        grid-template-columns: 1.5fr 1fr;
        gap: 3rem;
        align-items: center;
    }

    .mission-text h2 {
        font-size: 2.5rem;
        color: #333;
        margin-bottom: 1.5rem;
    }

    .mission-text > p {
        font-size: 1.1rem;
        line-height: 1.7;
        color: #666;
        margin-bottom: 2rem;
    }

    .mission-points {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .point {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
    }

    .point i {
        color: #667eea;
        font-size: 1.5rem;
        margin-top: 0.25rem;
        min-width: 24px;
    }

    .point h3 {
        color: #333;
        margin-bottom: 0.5rem;
        font-size: 1.2rem;
    }

    .point p {
        color: #666;
        line-height: 1.6;
    }

    .mission-image img {
        width: 100%;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }

    .story-section {
        padding: 4rem 0;
        background: #f8f9fa;
    }

    .story-section h2 {
        text-align: center;
        font-size: 2.5rem;
        color: #333;
        margin-bottom: 2rem;
    }

    .story-content p {
        font-size: 1.1rem;
        line-height: 1.7;
        color: #666;
        margin-bottom: 1.5rem;
    }

    .achievements {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 2rem;
        margin-top: 3rem;
    }

    .achievement {
        text-align: center;
        background: white;
        padding: 2rem;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .achievement .number {
        font-size: 2.5rem;
        font-weight: bold;
        color: #667eea;
        margin-bottom: 0.5rem;
    }

    .achievement .label {
        color: #666;
        font-weight: 600;
    }

    .team-section {
        padding: 4rem 0;
        background: white;
    }

    .team-section h2 {
        text-align: center;
        font-size: 2.5rem;
        color: #333;
        margin-bottom: 3rem;
    }

    .team-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
    }

    .team-member {
        text-align: center;
        background: #f8f9fa;
        padding: 2rem;
        border-radius: 15px;
        transition: transform 0.3s ease;
    }

    .team-member:hover {
        transform: translateY(-5px);
    }

    .member-image {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        overflow: hidden;
        margin: 0 auto 1.5rem;
        position: relative;
        background: linear-gradient(135deg, #667eea, #764ba2);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .member-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .member-image:hover img {
        transform: scale(1.1);
    }

    .member-image::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(102, 126, 234, 0.1);
        border-radius: 50%;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .member-image:hover::before {
        opacity: 1;
    }

    .team-member h3 {
        color: #333;
        margin-bottom: 0.5rem;
        font-size: 1.3rem;
    }

    .team-member .title {
        color: #667eea;
        font-weight: 600;
        margin-bottom: 1rem;
    }

    .team-member p:last-child {
        color: #666;
        line-height: 1.6;
        font-size: 0.95rem;
    }

    .values-section {
        padding: 4rem 0;
        background: #f8f9fa;
    }

    .values-section h2 {
        text-align: center;
        font-size: 2.5rem;
        color: #333;
        margin-bottom: 3rem;
    }

    .values-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
    }

    .value-item {
        background: white;
        padding: 2rem;
        border-radius: 15px;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
    }

    .value-item:hover {
        transform: translateY(-5px);
    }

    .value-item i {
        font-size: 3rem;
        color: #667eea;
        margin-bottom: 1rem;
    }

    .value-item h3 {
        color: #333;
        margin-bottom: 1rem;
        font-size: 1.3rem;
    }

    .value-item p {
        color: #666;
        line-height: 1.6;
    }

    .cta-section {
        padding: 4rem 0;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        text-align: center;
    }

    .cta-content h2 {
        font-size: 2.5rem;
        margin-bottom: 1rem;
    }

    .cta-content p {
        font-size: 1.2rem;
        margin-bottom: 2rem;
        opacity: 0.9;
    }

    .cta-buttons {
        display: flex;
        gap: 1rem;
        justify-content: center;
        flex-wrap: wrap;
    }

    .cta-buttons .btn {
        padding: 1rem 2rem;
        font-size: 1.1rem;
    }

    .cta-buttons .btn-secondary {
        background: transparent;
        border: 2px solid white;
        color: white;
    }

    .cta-buttons .btn-secondary:hover {
        background: white;
        color: #667eea;
    }

    @media (max-width: 768px) {
        .about-hero h1 {
            font-size: 2.5rem;
        }

        .mission-content {
            grid-template-columns: 1fr;
        }

        .achievements {
            grid-template-columns: repeat(2, 1fr);
        }

        .cta-buttons {
            flex-direction: column;
            align-items: center;
        }

        .cta-buttons .btn {
            width: 200px;
        }
    }

    @media (max-width: 480px) {
        .achievements {
            grid-template-columns: 1fr;
        }
    }
    </style>
</body>
</html>
