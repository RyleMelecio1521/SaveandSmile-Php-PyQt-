<?php
$title = "Services";
ob_start();
?>
<link rel="stylesheet" href="./assets/styles/services.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<div class="navbar-section">
    <div class="navbar-image">
        <img src="./assets/images/appointment-header-img.png" alt="Services Header">
        <div class="header-text">
            <h1>WHAT WE OFFER</h1>
        </div>
    </div>
</div>

<section class="services-grid">
    <!-- Checkups and Cleaning -->
    <div class="service-item">
        <div class="service-box">
            <div class="service-header">
                <h3>Checkups and Cleaning</h3>
                <span class="service-tag">Essential Care</span>
            </div>
            <div class="service-list">
                <div class="service-row">
                    <span class="service-name">
                        <i class="fas fa-tooth"></i>
                        Oral Consultation
                    </span>
                    <span class="more-info-link" data-service="oral-consultation">Details</span>
                </div>
                <div class="service-row">
                    <span class="service-name">
                        <i class="fas fa-brush"></i>
                        Oral Prophylaxis
                    </span>
                    <span class="more-info-link" data-service="oral-prophylaxis">Details</span>
                </div>
                <div class="service-row">
                    <span class="service-name">
                        <i class="fas fa-x-ray"></i>
                        Dental X-ray
                    </span>
                    <span class="more-info-link" data-service="dental-xray">Details</span>
                </div>
            </div>
            <a href="appointments-index.php" class="book-btn">Book Appointment</a>
        </div>
        <div class="service-image">
            <img src="./assets/images/check-ups-cleanings.png" alt="Checkups and Cleaning">
        </div>
    </div>

    <!-- Repair and Restoration -->
    <div class="service-item">
        <div class="service-box">
            <div class="service-header">
                <h3>Repair and Restoration</h3>
                <span class="service-tag">Restorative Care</span>
            </div>
            <div class="service-list">
                <div class="service-row">
                    <span class="service-name">
                        <i class="fas fa-fill-drip"></i>
                        Fillings
                    </span>
                    <span class="more-info-link" data-service="fillings">Details</span>
                </div>
                <div class="service-row">
                    <span class="service-name">
                        <i class="fas fa-crown"></i>
                        Crowns and Veneers
                    </span>
                    <span class="more-info-link" data-service="crowns-veneers">Details</span>
                </div>
                <div class="service-row">
                    <span class="service-name">
                        <i class="fas fa-tooth"></i>
                        Root Canal Treatment
                    </span>
                    <span class="more-info-link" data-service="root-canal">Details</span>
                </div>
            </div>
            <a href="appointments-index.php" class="book-btn">Book Appointment</a>
        </div>
        <div class="service-image">
            <img src="./assets/images/Repair and Restoration.png" alt="Repair and Restoration">
        </div>
    </div>

    <!-- Tooth Replacement -->
    <div class="service-item">
        <div class="service-box">
            <div class="service-header">
                <h3>Tooth Replacement</h3>
                <span class="service-tag">Restorative Care</span>
            </div>
            <div class="service-list">
                <div class="service-row">
                    <span class="service-name">
                        <i class="fas fa-teeth"></i>
                        Dentures
                    </span>
                    <span class="more-info-link" data-service="dentures">Details</span>
                </div>
                <div class="service-row">
                    <span class="service-name">
                        <i class="fas fa-tooth"></i>
                        Dental Implants
                    </span>
                    <span class="more-info-link" data-service="dental-implants">Details</span>
                </div>
            </div>
            <a href="appointments-index.php" class="book-btn">Book Appointment</a>
        </div>
        <div class="service-image">
            <img src="./assets/images/Tooth Replacement.png" alt="Tooth Replacement">
        </div>
    </div>

    <!-- Cosmetic and Special Treatments -->
    <div class="service-item">
        <div class="service-box">
            <div class="service-header">
                <h3>Cosmetic and Special Treatments</h3>
                <span class="service-tag">Cosmetic Care</span>
            </div>
            <div class="service-list">
                <div class="service-row">
                    <span class="service-name">
                        <i class="fas fa-magic"></i>
                        Teeth Whitening
                    </span>
                    <span class="more-info-link" data-service="teeth-whitening">Details</span>
                </div>
                <div class="service-row">
                    <span class="service-name">
                        <i class="fas fa-teeth-open"></i>
                        Braces
                    </span>
                    <span class="more-info-link" data-service="braces">Details</span>
                </div>
                <div class="service-row">
                    <span class="service-name">
                        <i class="fas fa-baby"></i>
                        Pediatric Dentistry
                    </span>
                    <span class="more-info-link" data-service="pediatric-dentistry">Details</span>
                </div>
                <div class="service-row">
                    <span class="service-name">
                        <i class="fas fa-user-md"></i>
                        Oral Surgery
                    </span>
                    <span class="more-info-link" data-service="oral-surgery">Details</span>
                </div>
            </div>
            <a href="appointments-index.php" class="book-btn">Book Appointment</a>
        </div>
        <div class="service-image">
            <img src="./assets/images/Cosmetic and Special Treatment.png" alt="Cosmetic and Special Treatments">
        </div>
    </div>
</section>

<div id="service-modal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modal-title"></h3>
            <span class="close">&times;</span>
        </div>
        <div class="modal-body">
            <p id="modal-description"></p>
            <div class="service-features">
                <div class="feature-item">
                    <i class="fas fa-check-circle"></i>
                    <span>Professional dental care</span>
                </div>
                <div class="feature-item">
                    <i class="fas fa-user-md"></i>
                    <span>Expert dentists</span>
                </div>
                <div class="feature-item">
                    <i class="fas fa-clock"></i>
                    <span>Quick and efficient service</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Service descriptions for the modal
const serviceDetails = {
    "oral-consultation": {
        title: "Oral Consultation",
        description: "Get expert advice on your oral health. Our dentists will assess your dental condition and provide personalized recommendations for maintaining a healthy smile."
    },
    "oral-prophylaxis": {
        title: "Oral Prophylaxis",
        description: "Keep your teeth clean and healthy with our professional cleaning services. We remove plaque and tartar to prevent gum disease and cavities."
    },
    "dental-xray": {
        title: "Dental X-ray",
        description: "A dental X-ray is an image of your teeth and jaws. Dentists use X-rays to diagnose problems with your teeth, gums, and bones."
    },
    "fillings": {
        title: "Fillings (Restorative Treatment)",
        description: "Dental fillings are used to treat cavities, repairing damage to the tooth and preventing further decay."
    },
    "crowns-veneers": {
        title: "Crowns and Veneers",
        description: "Crowns are used to cover a damaged tooth, while veneers are thin shells placed on the front of teeth to improve their appearance."
    },
     "root-canal": {
        title: "Root Canal Treatment",
        description: "Root canal treatment is a procedure to repair and save a badly damaged or infected tooth by removing the diseased pulp."
    },
    "dentures": {
        title: "Dentures",
        description: "Dentures are removable replacements for missing teeth and surrounding tissues.  They can be complete or partial."
    },
    "dental-implants": {
        title: "Dental Implants",
        description: "Dental implants are replacement tooth roots.  They provide a strong foundation for fixed (permanent) or removable replacement teeth."
    },
    "teeth-whitening": {
        title: "Teeth Whitening",
        description: "Teeth whitening is a process that lightens the color of your teeth.  It can be done at home or at the dentist's office."
    },
    "braces": {
        title: "Braces",
        description: "Braces are used to correct crooked, crowded, or incorrectly positioned teeth.  They work by applying constant, gentle pressure over a period of time."
    },
    "pediatric-dentistry": {
        title: "Pediatric Dentistry (Kids' Dental Care)",
        description: "Pediatric dentistry is the branch of dentistry dealing with children from birth through adolescence."
    },
    "oral-surgery": {
        title: "Oral Surgery",
        description: "Oral surgery focuses on diagnosing and treating diseases, injuries and defects of the mouth, teeth, jaws and related structures."
    }
    // Add more services as needed
};

// Get modal elements
const modal = document.getElementById("service-modal");
const modalTitle = document.getElementById("modal-title");
const modalDescription = document.getElementById("modal-description");
const closeModalBtn = document.querySelector(".modal .close");

// Open modal function
function openModal(serviceKey) {
    const service = serviceDetails[serviceKey];
    if (service) {
        modalTitle.textContent = service.title;
        modalDescription.textContent = service.description;
        modal.style.display = "block";
        document.body.style.overflow = 'hidden';
    }
}

// Add click event listeners to all detail buttons
document.querySelectorAll('.more-info-link').forEach(link => {
    link.addEventListener('click', (e) => {
        e.preventDefault();
        const serviceKey = link.getAttribute('data-service');
        openModal(serviceKey);
    });
});

// Close modal function
function closeModal() {
    modal.style.opacity = '0';
    document.body.style.overflow = 'auto';
    setTimeout(() => {
        modal.style.display = 'none';
        modal.style.opacity = '1';
    }, 300);
}

// Close modal event listeners
closeModalBtn.addEventListener("click", closeModal);

window.addEventListener("click", (event) => {
    if (event.target === modal) {
        closeModal();
    }
});

document.addEventListener("keydown", (event) => {
    if (event.key === "Escape" && modal.style.display === "block") {
        closeModal();
    }
});
</script>

<style>
    .services-grid {
    padding: 40px 20px;
    background: #F0F0F0;
}

.service-item {
    display: flex;
    gap: 30px;
    margin-bottom: 40px;
    max-width: 1200px;
    margin: 0 auto 40px;
}

.service-box {
    flex: 1;
    background: white;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.service-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 2px solid #f0f0f0;
}

.service-header h3 {
    font-size: 24px;
    color: #2c3e50;
    margin: 0;
}

.service-tag {
    background: #e3f2fd;
    color: #1976d2;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 14px;
    font-weight: 500;
}

.service-list {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.service-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.service-row:hover {
    background-color: #f8f9fa;
    transform: translateX(5px);
}

.service-name {
    display: flex;
    align-items: center;
    gap: 12px;
    font-weight: 500;
    color: #2c3e50;
    font-size: 16px;
}

.service-name i {
    color: #4299e1;
    font-size: 18px;
    width: 24px;
    text-align: center;
}

.more-info-link {
    background: #4299e1;
    color: white;
    padding: 6px 16px;
    border-radius: 20px;
    cursor: pointer;
    font-size: 14px;
    transition: all 0.3s ease;
}

.more-info-link:hover {
    background: #3182ce;
    transform: translateY(-2px);
}

.book-btn {
    display: inline-block;
    width: 100%;
    text-align: center;
    background: #48bb78;
    color: white;
    padding: 14px 24px;
    border-radius: 8px;
    margin-top: 25px;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
}

.book-btn:hover {
    background: #38a169;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.service-image {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
}

.service-image img {
    max-width: 100%;
    height: auto;
    border-radius: 12px;
}

@media (max-width: 768px) {
    .service-item {
        flex-direction: column;
    }
    
    .service-image {
        order: -1;
    }
    
    .service-header {
        flex-direction: column;
        gap: 10px;
        align-items: flex-start;
    }
}
</style>

<?php
$content = ob_get_clean();
include './assets/templates/template.php';
?>
