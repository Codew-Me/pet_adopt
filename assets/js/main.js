// Main JavaScript functionality for Pet Adoption App

document.addEventListener('DOMContentLoaded', function() {
    // Initialize all functionality
    initializeFilters();
    initializeModal();
    initializeAdoptionForm();
    initializeMobileMenu();
});

// Pet filtering functionality
function initializeFilters() {
    const speciesFilter = document.getElementById('speciesFilter');
    const sizeFilter = document.getElementById('sizeFilter');
    const ageFilter = document.getElementById('ageFilter');
    const petsGrid = document.getElementById('petsGrid');

    if (!petsGrid) return;

    const petCards = petsGrid.querySelectorAll('.pet-card');

    function filterPets() {
        const selectedSpecies = speciesFilter ? speciesFilter.value : '';
        const selectedSize = sizeFilter ? sizeFilter.value : '';
        const selectedAge = ageFilter ? ageFilter.value : '';

        petCards.forEach(card => {
            const petSpecies = card.dataset.species;
            const petSize = card.dataset.size;
            const petAge = parseInt(card.dataset.age);

            let showCard = true;

            // Species filter
            if (selectedSpecies && petSpecies !== selectedSpecies) {
                showCard = false;
            }

            // Size filter
            if (selectedSize && petSize !== selectedSize) {
                showCard = false;
            }

            // Age filter
            if (selectedAge) {
                switch (selectedAge) {
                    case 'young':
                        if (petAge > 2) showCard = false;
                        break;
                    case 'adult':
                        if (petAge < 3 || petAge > 7) showCard = false;
                        break;
                    case 'senior':
                        if (petAge < 8) showCard = false;
                        break;
                }
            }

            card.style.display = showCard ? 'block' : 'none';
        });

        // Show "no pets found" message if all pets are hidden
        const visiblePets = Array.from(petCards).filter(card => 
            card.style.display !== 'none'
        );

        let noResultsMsg = document.getElementById('noResultsMessage');
        if (visiblePets.length === 0) {
            if (!noResultsMsg) {
                noResultsMsg = document.createElement('div');
                noResultsMsg.id = 'noResultsMessage';
                noResultsMsg.className = 'text-center';
                noResultsMsg.innerHTML = `
                    <div style="padding: 2rem; color: #666;">
                        <i class="fas fa-search" style="font-size: 3rem; margin-bottom: 1rem; display: block;"></i>
                        <h3>No pets found</h3>
                        <p>Try adjusting your filters to see more pets.</p>
                    </div>
                `;
                petsGrid.parentNode.insertBefore(noResultsMsg, petsGrid.nextSibling);
            }
            noResultsMsg.style.display = 'block';
        } else if (noResultsMsg) {
            noResultsMsg.style.display = 'none';
        }
    }

    // Add event listeners to filters
    if (speciesFilter) speciesFilter.addEventListener('change', filterPets);
    if (sizeFilter) sizeFilter.addEventListener('change', filterPets);
    if (ageFilter) ageFilter.addEventListener('change', filterPets);
}

// Modal functionality
function initializeModal() {
    const modal = document.getElementById('adoptionModal');
    const adoptBtns = document.querySelectorAll('.adopt-btn');
    const closeBtn = document.querySelector('.close');

    if (!modal) return;

    // Open modal when adopt button is clicked
    adoptBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const petId = this.dataset.petId;
            let petName = '';
            
            // Try to get pet name from different page structures
            const petCard = this.closest('.pet-card');
            if (petCard) {
                // Main pet listing page structure
                petName = petCard.querySelector('h3').textContent;
            } else {
                // Pet details page structure - look for h1 in pet-header
                const petHeader = document.querySelector('.pet-header h1');
                if (petHeader) {
                    petName = petHeader.textContent;
                } else {
                    // Fallback: extract from button text if it contains "Adopt [Name]"
                    const btnText = this.textContent;
                    const adoptMatch = btnText.match(/Adopt (.+)/);
                    petName = adoptMatch ? adoptMatch[1] : 'this pet';
                }
            }
            
            document.getElementById('petId').value = petId;
            document.querySelector('#adoptionModal h2').textContent = `Adopt ${petName}`;
            
            modal.style.display = 'block';
            document.body.style.overflow = 'hidden'; // Prevent scrolling
        });
    });

    // Close modal
    if (closeBtn) {
        closeBtn.addEventListener('click', closeModal);
    }

    // Close modal when clicking outside
    window.addEventListener('click', function(event) {
        if (event.target === modal) {
            closeModal();
        }
    });

    // Close modal on escape key
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape' && modal.style.display === 'block') {
            closeModal();
        }
    });
}

function closeModal() {
    const modal = document.getElementById('adoptionModal');
    if (modal) {
        modal.style.display = 'none';
        document.body.style.overflow = ''; // Restore scrolling
        
        // Reset form
        const form = document.getElementById('adoptionForm');
        if (form) form.reset();
    }
}

// Adoption form submission
function initializeAdoptionForm() {
    const form = document.getElementById('adoptionForm');
    if (!form) return;

    form.addEventListener('submit', async function(e) {
        e.preventDefault();

        const formData = new FormData(form);
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.textContent;

        // Show loading state
        submitBtn.textContent = 'Submitting...';
        submitBtn.disabled = true;

        try {
            const response = await fetch('api/submit-adoption.php', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                showAlert('success', 'Adoption request submitted successfully! We will contact you soon.');
                closeModal();
                
                // Update the adopt button to show pending status
                const petId = formData.get('pet_id');
                const adoptBtn = document.querySelector(`[data-pet-id="${petId}"]`);
                if (adoptBtn) {
                    adoptBtn.textContent = 'Request Pending';
                    adoptBtn.disabled = true;
                    adoptBtn.classList.remove('btn-secondary');
                    adoptBtn.classList.add('btn-warning');
                }
            } else {
                showAlert('error', result.message || 'Failed to submit adoption request. Please try again.');
            }
        } catch (error) {
            console.error('Error:', error);
            showAlert('error', 'An error occurred. Please try again.');
        } finally {
            // Restore button state
            submitBtn.textContent = originalText;
            submitBtn.disabled = false;
        }
    });
}

// Mobile menu functionality
function initializeMobileMenu() {
    // Add mobile menu toggle if needed
    const nav = document.querySelector('.nav');
    if (!nav) return;

    // Create mobile menu button
    const mobileMenuBtn = document.createElement('button');
    mobileMenuBtn.className = 'mobile-menu-btn';
    mobileMenuBtn.innerHTML = '<i class="fas fa-bars"></i>';
    mobileMenuBtn.style.display = 'none';

    // Add to header
    const headerContent = document.querySelector('.header-content');
    if (headerContent) {
        headerContent.appendChild(mobileMenuBtn);
    }

    // Toggle mobile menu
    mobileMenuBtn.addEventListener('click', function() {
        nav.classList.toggle('mobile-open');
    });

    // Show/hide mobile menu button based on screen size
    function checkScreenSize() {
        if (window.innerWidth <= 768) {
            mobileMenuBtn.style.display = 'block';
        } else {
            mobileMenuBtn.style.display = 'none';
            nav.classList.remove('mobile-open');
        }
    }

    window.addEventListener('resize', checkScreenSize);
    checkScreenSize();
}

// Alert notification system
function showAlert(type, message) {
    // Remove existing alerts
    const existingAlerts = document.querySelectorAll('.alert');
    existingAlerts.forEach(alert => alert.remove());

    // Create new alert
    const alert = document.createElement('div');
    alert.className = `alert alert-${type}`;
    alert.innerHTML = `
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <span>${message}</span>
            <button onclick="this.parentElement.parentElement.remove()" style="background: none; border: none; font-size: 1.2rem; cursor: pointer;">&times;</button>
        </div>
    `;

    // Insert at the top of the page
    const container = document.querySelector('.container') || document.body;
    container.insertBefore(alert, container.firstChild);

    // Auto-remove after 5 seconds
    setTimeout(() => {
        if (alert.parentNode) {
            alert.remove();
        }
    }, 5000);

    // Scroll to top to show alert
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Smooth scrolling for anchor links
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

// Image lazy loading
function initializeLazyLoading() {
    const images = document.querySelectorAll('img[data-src]');
    
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.removeAttribute('data-src');
                observer.unobserve(img);
            }
        });
    });

    images.forEach(img => imageObserver.observe(img));
}

// Initialize lazy loading if supported
if ('IntersectionObserver' in window) {
    initializeLazyLoading();
}

// Form validation helpers
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function validatePhone(phone) {
    const re = /^[\+]?[1-9][\d]{0,15}$/;
    return re.test(phone.replace(/\s/g, ''));
}

// Format phone number input
document.querySelectorAll('input[type="tel"]').forEach(input => {
    input.addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length >= 6) {
            value = value.replace(/(\d{3})(\d{3})(\d{4})/, '($1) $2-$3');
        } else if (value.length >= 3) {
            value = value.replace(/(\d{3})(\d{3})/, '($1) $2');
        }
        e.target.value = value;
    });
});

// Auto-resize textareas
document.querySelectorAll('textarea').forEach(textarea => {
    textarea.addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = this.scrollHeight + 'px';
    });
});

// Loading spinner utility
function showLoading(element) {
    const spinner = document.createElement('div');
    spinner.className = 'loading-spinner';
    spinner.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
    element.appendChild(spinner);
    return spinner;
}

function hideLoading(spinner) {
    if (spinner && spinner.parentNode) {
        spinner.remove();
    }
}

// Utility function to format dates
function formatDate(dateString) {
    const options = { 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    };
    return new Date(dateString).toLocaleDateString('en-US', options);
}

// Export functions for use in other scripts
window.PetAdoptionApp = {
    showAlert,
    closeModal,
    validateEmail,
    validatePhone,
    formatDate,
    showLoading,
    hideLoading
};
