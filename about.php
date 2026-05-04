<?php
require_once 'includes/config.php';
require_once 'php/db_connection.php';
require_once 'php/auth.php';

$auth = new Auth($pdo);

$page_title = "About Us - " . SITE_NAME;
include 'includes/header.php';
?>

<!-- Hero Section with Image -->
<div class="container-fluid px-0">
    <div class="about-hero position-relative">
        <div class="hero-image-container">
            <img src="assets/images/Happy pets.jpg" alt="Happy Pets" class="hero-image">
        </div>
        <div class="hero-overlay"></div>
        <div class="hero-content position-absolute start-50 translate-middle-x text-center text-white">
            <h1 class="display-3 fw-bold mb-3">Welcome to <?php echo SITE_NAME; ?></h1>
            <p class="lead">Where Every Pet Finds Their Forever Home</p>
        </div>
    </div>
</div>

<style>
.about-hero {
    height: 600px;
    width: 100%;
    overflow: hidden;
    margin-bottom: 3rem;
}

.hero-image-container {
    width: 100%;
    height: 100%;
}

.hero-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    transform: scale(1.02);
    transition: transform 15s ease;
}

.about-hero:hover .hero-image {
    transform: scale(1.1);
}

.hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(
        rgba(0, 0, 0, 0.3),
        rgba(0, 0, 0, 0.6)
    );
}

.hero-content {
    top: 50%;
    z-index: 2;
    width: 100%;
    padding: 0 1rem;
    max-width: 1000px;
}

.hero-content h1 {
    font-size: 4.5rem;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
    margin-bottom: 1.5rem;
}

.hero-content .lead {
    font-size: 1.5rem;
    text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.3);
}

@media (max-width: 768px) {
    .about-hero {
        height: 400px;
    }
    
    .hero-content h1 {
        font-size: 2.5rem;
    }

    .hero-content .lead {
        font-size: 1.2rem;
    }
}
</style>

<div class="container py-5">
    <!-- Mission Section -->
    <div class="row mb-5">
        <div class="col-lg-8 mx-auto text-center">
            <h2 class="mb-4">Our Mission</h2>
            <p class="lead mb-4">
                At <?php echo SITE_NAME; ?>, we believe every pet deserves a loving home. 
                Our mission is to connect wonderful pets with caring families and individuals, 
                creating lasting bonds and happy lives.
            </p>
        </div>
    </div>

    <!-- How It Works Section -->
    <div class="adoption-process mb-5">
        <div class="col-12 text-center mb-5">
            <span class="badge bg-primary px-3 py-2 mb-3">Simple Steps</span>
            <h2 class="display-5 fw-bold mb-3">How Our Adoption Process Works</h2>
            <p class="lead text-muted mx-auto" style="max-width: 600px;">
                Finding your perfect companion is easy with our streamlined adoption process
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-3">
                <div class="process-card h-100" data-step="1">
                    <div class="card border-0 bg-light h-100 position-relative process-item">
                        <div class="step-number">1</div>
                        <div class="card-body text-center p-4">
                            <div class="icon-wrapper mb-4">
                                <i class="fas fa-search fa-2x text-primary"></i>
                            </div>
                            <h4 class="mb-3">Browse Pets</h4>
                            <p class="text-muted mb-0">
                                Explore our available pets and find your perfect match using our detailed profiles and filters.
                            </p>
                        </div>
                        <div class="process-arrow d-none d-md-block"></div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="process-card h-100" data-step="2">
                    <div class="card border-0 bg-light h-100 position-relative process-item">
                        <div class="step-number">2</div>
                        <div class="card-body text-center p-4">
                            <div class="icon-wrapper mb-4">
                                <i class="fas fa-file-alt fa-2x text-primary"></i>
                            </div>
                            <h4 class="mb-3">Submit Application</h4>
                            <p class="text-muted mb-0">
                                Fill out our adoption application form with your information and preferences.
                            </p>
                        </div>
                        <div class="process-arrow d-none d-md-block"></div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="process-card h-100" data-step="3">
                    <div class="card border-0 bg-light h-100 position-relative process-item">
                        <div class="step-number">3</div>
                        <div class="card-body text-center p-4">
                            <div class="icon-wrapper mb-4">
                                <i class="fas fa-handshake fa-2x text-primary"></i>
                            </div>
                            <h4 class="mb-3">Meet & Greet</h4>
                            <p class="text-muted mb-0">
                                Schedule a meeting with your potential pet to ensure it's the perfect match.
                            </p>
                        </div>
                        <div class="process-arrow d-none d-md-block"></div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="process-card h-100" data-step="4">
                    <div class="card border-0 bg-light h-100 position-relative process-item">
                        <div class="step-number">4</div>
                        <div class="card-body text-center p-4">
                            <div class="icon-wrapper mb-4">
                                <i class="fas fa-home fa-2x text-primary"></i>
                            </div>
                            <h4 class="mb-3">Welcome Home</h4>
                            <p class="text-muted mb-0">
                                Complete the adoption process and welcome your new family member home!
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-5">
            <a href="pets.php" class="btn btn-primary btn-lg rounded-pill px-5">
                Start Your Adoption Journey
                <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>

    <style>
    .adoption-process {
        padding: 2rem 0;
    }

    .process-card {
        transition: transform 0.3s ease;
    }

    .process-card:hover {
        transform: translateY(-10px);
    }

    .process-item {
        border-radius: 1rem;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .process-item:hover {
        background-color: white !important;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    .step-number {
        position: absolute;
        top: 1rem;
        left: 1rem;
        background-color: var(--bs-primary);
        color: white;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 0.9rem;
    }

    .icon-wrapper {
        width: 80px;
        height: 80px;
        background-color: rgba(var(--bs-primary-rgb), 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        transition: transform 0.3s ease;
    }

    .process-item:hover .icon-wrapper {
        transform: scale(1.1);
        background-color: rgba(var(--bs-primary-rgb), 0.2);
    }

    .process-arrow {
        position: absolute;
        top: 40%;
        right: -1rem;
        width: 2rem;
        height: 2rem;
        border-top: 2px solid var(--bs-primary);
        border-right: 2px solid var(--bs-primary);
        transform: rotate(45deg);
        z-index: 1;
    }

    @media (max-width: 768px) {
        .process-item {
            margin-bottom: 1.5rem;
        }
    }

    .badge {
        font-weight: 500;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .btn-primary {
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(var(--bs-primary-rgb), 0.3);
    }
    </style>

    <!-- Values Section -->
    <div class="row mb-5">
        <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="fas fa-heart fa-3x text-primary mb-3"></i>
                    <h3 class="card-title">Compassion</h3>
                    <p class="card-text">
                        We treat every animal with love and care, ensuring they receive the attention 
                        they need while waiting for their forever home.
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="fas fa-hands-helping fa-3x text-primary mb-3"></i>
                    <h3 class="card-title">Support</h3>
                    <p class="card-text">
                        We provide ongoing support to adopters, ensuring successful transitions 
                        and happy relationships between pets and their new families.
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="fas fa-shield-alt fa-3x text-primary mb-3"></i>
                    <h3 class="card-title">Responsibility</h3>
                    <p class="card-text">
                        We maintain high standards of care and thorough adoption processes 
                        to ensure the best outcomes for both pets and adopters.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Story Section -->
    <div class="row mb-5">
        <div class="col-lg-8 mx-auto">
            <h2 class="text-center mb-4">Our Story</h2>
            <p class="mb-4">
                Founded with a passion for animal welfare, <?php echo SITE_NAME; ?> has been connecting 
                pets with loving homes since our establishment. What started as a small local initiative 
                has grown into a trusted platform for pet adoption, supported by a dedicated team of 
                animal lovers and professionals.
            </p>
            <p class="mb-4">
                Over the years, we've helped countless pets find their forever homes and have built 
                a community of responsible pet owners who share our values and commitment to animal welfare.
            </p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?> 