<?php
// Include configuration and required files
require_once 'includes/config.php';
require_once 'php/db_connection.php';
require_once 'php/auth.php';

$auth = new Auth($pdo);

// Get adoption statistics
try {
    // Get available pets count
    $stmt = $pdo->query("SELECT COUNT(*) as available_pets FROM pets WHERE status = 'available'");
    $available_pets = $stmt->fetch(PDO::FETCH_ASSOC)['available_pets'];

    // Get total adoptions count
    $stmt = $pdo->query("SELECT COUNT(*) as total_adoptions FROM pets WHERE status = 'adopted'");
    $total_adoptions = $stmt->fetch(PDO::FETCH_ASSOC)['total_adoptions'];

    $stats = [
        'available_pets' => $available_pets,
        'total_adoptions' => $total_adoptions
    ];
} catch (PDOException $e) {
    $stats = [
        'available_pets' => 0,
        'total_adoptions' => 0
    ];
}

$page_title = "Welcome to " . SITE_NAME;
include 'includes/header.php';
?>

<!-- Hero Section -->
<div class="hero-section position-relative">
    <div class="hero-image" style="background-image: url('assets/images/hero.jpg');">
        <div class="container">
            <div class="row min-vh-75 align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 text-white mb-4">Find Your Perfect Companion</h1>
                    <p class="lead text-white mb-4">Give a loving home to a pet in need. Browse our available pets and start your adoption journey today.</p>
                    <a href="pets.php" class="btn btn-primary btn-lg">View Available Pets</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Section -->
<div class="py-5 bg-light">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-6 mb-4">
                <div class="stat-card">
                    <i class="fas fa-paw fa-3x text-primary mb-3"></i>
                    <h3><?php echo $stats['available_pets'] ?? 0; ?></h3>
                    <p class="text-muted">Pets Available</p>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="stat-card">
                    <i class="fas fa-home fa-3x text-success mb-3"></i>
                    <h3><?php echo $stats['total_adoptions'] ?? 0; ?></h3>
                    <p class="text-muted">Successful Adoptions</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- About Section -->
<div class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h2 class="mb-4">Why Choose Us?</h2>
                <div class="mb-4">
                    <h5><i class="fas fa-check-circle text-primary me-2"></i>Careful Pet Matching</h5>
                    <p>We ensure each pet finds the perfect home through our thorough adoption process.</p>
                </div>
                <div class="mb-4">
                    <h5><i class="fas fa-check-circle text-primary me-2"></i>Health Guaranteed</h5>
                    <p>All our pets are vaccinated, spayed/neutered, and health-checked before adoption.</p>
                </div>
                <div class="mb-4">
                    <h5><i class="fas fa-check-circle text-primary me-2"></i>Post-Adoption Support</h5>
                    <p>We provide ongoing support and resources after you take your pet home.</p>
                </div>
                <a href="pets.php" class="btn btn-primary">Find Your Pet Today</a>
            </div>
            <div class="col-lg-6">
                <img src="assets/images/Happy pets.jpg" alt="Happy pets" class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
</div>

<!-- Call to Action -->
<div class="py-5 bg-primary text-white">
    <div class="container text-center">
        <h2 class="mb-4">Ready to Find Your Perfect Pet?</h2>
        <p class="lead mb-4">Create an account or log in to start your journey of finding a new furry friend.</p>
        <?php if (!isset($_SESSION['user_id'])): ?>
            <a href="register.php" class="btn btn-light btn-lg me-3">Register Now</a>
            <a href="login.php" class="btn btn-outline-light btn-lg">Login</a>
        <?php else: ?>
            <a href="pets.php" class="btn btn-light btn-lg">Browse Available Pets</a>
        <?php endif; ?>
    </div>
</div>

<style>
.hero-image {
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    padding: 100px 0;
    position: relative;
}

.hero-image::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
}

.hero-image .container {
    position: relative;
}

.stat-card {
    padding: 2rem;
    background: white;
    border-radius: 10px;
    box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
}

.min-vh-75 {
    min-height: 75vh;
}
</style>

<?php include 'includes/footer.php'; ?> 