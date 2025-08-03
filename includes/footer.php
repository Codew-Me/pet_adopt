<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="footer-content">
            <div class="footer-section">
                <h3><i class="fas fa-paw"></i> PetAdopt</h3>
                <p>Connecting loving pets with caring families. We believe every pet deserves a loving home and every family deserves the joy of a pet companion.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="pets.php">Browse Pets</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li><a href="faq.php">FAQ</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h3>Services</h3>
                <ul>
                    <li><a href="#">Pet Adoption</a></li>
                    <li><a href="#">Pet Care Tips</a></li>
                    <li><a href="#">Adoption Process</a></li>
                    <li><a href="#">Volunteer</a></li>
                    <li><a href="#">Donations</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h3>Contact Info</h3>
                <div class="contact-info">
                    <p><i class="fas fa-map-marker-alt"></i> 123 Pet Street, Animal City, AC 12345</p>
                    <p><i class="fas fa-phone"></i> (555) 123-4567</p>
                    <p><i class="fas fa-envelope"></i> info@petadoption.com</p>
                    <p><i class="fas fa-clock"></i> Mon-Sat: 9AM-6PM, Sun: 10AM-4PM</p>
                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> PetAdopt. All rights reserved. Made with <i class="fas fa-heart" style="color: #ff6b6b;"></i> for pets and their families.</p>
        </div>
    </div>
</footer>

<style>
.social-links {
    margin-top: 1rem;
}

.social-links a {
    display: inline-block;
    margin-right: 1rem;
    font-size: 1.5rem;
    color: #ccc;
    transition: color 0.3s ease;
}

.social-links a:hover {
    color: #ffd700;
}

.contact-info p {
    margin-bottom: 0.5rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.contact-info i {
    color: #ffd700;
    width: 20px;
}
</style>
