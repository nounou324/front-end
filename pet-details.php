<?php
require_once 'includes/config.php';
require_once 'php/db_connection.php';
require_once 'php/auth.php';

$auth = new Auth($pdo);

// Get pet ID from URL
$pet_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$pet_id) {
    header('Location: pets.php');
    exit();
}

// Get pet details
try {
    // Get main pet information
    $stmt = $pdo->prepare("
        SELECT p.*, pi.image_url as primary_image
        FROM pets p
        LEFT JOIN (
            SELECT pet_id, image_url 
            FROM pet_images 
            WHERE is_primary = 1
        ) pi ON p.id = pi.pet_id
        WHERE p.id = ?
    ");
    $stmt->execute([$pet_id]);
    $pet = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$pet) {
        header('Location: pets.php');
        exit();
    }

    // Get all pet images
    $stmt = $pdo->prepare("
        SELECT image_url, is_primary
        FROM pet_images
        WHERE pet_id = ?
        ORDER BY is_primary DESC
    ");
    $stmt->execute([$pet_id]);
    $pet_images = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

$page_title = htmlspecialchars($pet['name']) . " - " . SITE_NAME;
include 'includes/header.php';
?>

<div class="container py-5">
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <?php 
                echo $_SESSION['success'];
                unset($_SESSION['success']);
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <?php 
                echo $_SESSION['error'];
                unset($_SESSION['error']);
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="mb-4">
        <a href="javascript:history.back()" class="btn btn-outline-primary rounded-pill">
            <i class="fas fa-arrow-left me-2"></i>Go Back
        </a>
    </div>

    <!-- Add custom styles for the adoption confirmation -->
    <style>
        .adoption-confirmation {
            background-color: #ffffff;
            border-radius: 1rem;
            padding: 2rem;
        }
        .adoption-confirmation h4 {
            color: var(--bs-success);
        }
        .adoption-confirmation .alert-info {
            background-color: #f8f9fa;
            border: none;
            border-radius: 0.75rem;
            padding: 1.5rem;
        }
        .adoption-confirmation ul {
            list-style-type: none;
            padding-left: 0;
        }
        .adoption-confirmation ul li {
            margin-bottom: 0.5rem;
            padding-left: 1.5rem;
            position: relative;
        }
        .adoption-confirmation ul li:before {
            content: "•";
            color: var(--bs-info);
            position: absolute;
            left: 0;
        }
        .adoption-confirmation .text-muted {
            font-size: 0.9rem;
        }
    </style>

    <div class="row g-4">
        <!-- Pet Images Gallery -->
        <div class="col-md-6">
            <div class="card shadow-lg h-100 border-0 overflow-hidden">
                <div id="petImageCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <?php 
                        if (empty($pet_images)) {
                            // If no images, show placeholder
                            ?>
                            <div class="carousel-item active">
                                <img src="assets/images/no-pet-image.jpg" 
                                     class="d-block w-100" 
                                     alt="<?php echo htmlspecialchars($pet['name']); ?>"
                                     style="height: 500px; object-fit: cover;">
                            </div>
                            <?php
                        } else {
                            $first = true;
                            foreach ($pet_images as $image): 
                            ?>
                                <div class="carousel-item <?php echo $first ? 'active' : ''; ?>">
                                    <img src="<?php echo htmlspecialchars('uploads/' . $image['image_url']); ?>" 
                                         class="d-block w-100" 
                                         alt="<?php echo htmlspecialchars($pet['name']); ?>"
                                         style="height: 500px; object-fit: cover;"
                                         onerror="this.src='assets/images/no-pet-image.jpg'">
                                </div>
                            <?php 
                            $first = false;
                            endforeach;
                        } 
                        ?>
                    </div>
                    <?php if (count($pet_images) > 1): ?>
                        <button class="carousel-control-prev" type="button" data-bs-target="#petImageCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#petImageCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Pet Information -->
        <div class="col-md-6">
            <div class="card shadow-lg h-100 border-0">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h1 class="display-5 fw-bold mb-0">
                            <?php echo htmlspecialchars($pet['name']); ?>
                        </h1>
                        <span class="badge bg-primary rounded-pill px-4 py-2 fs-6">
                            <?php echo ucfirst(htmlspecialchars($pet['type'])); ?>
                        </span>
                    </div>

                    <div class="pet-characteristics mb-4">
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="characteristic-card bg-light rounded-4 p-3 h-100">
                                    <div class="d-flex align-items-center">
                                        <div class="icon-circle bg-primary bg-opacity-10 rounded-circle p-3 me-3">
                                            <i class="fas fa-birthday-cake text-primary"></i>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">Age</small>
                                            <h6 class="mb-0 fw-bold"><?php echo htmlspecialchars($pet['age']); ?> years</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="characteristic-card bg-light rounded-4 p-3 h-100">
                                    <div class="d-flex align-items-center">
                                        <div class="icon-circle bg-primary bg-opacity-10 rounded-circle p-3 me-3">
                                            <i class="fas fa-venus-mars text-primary"></i>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">Gender</small>
                                            <h6 class="mb-0 fw-bold"><?php echo ucfirst(htmlspecialchars($pet['gender'])); ?></h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="characteristic-card bg-light rounded-4 p-3 h-100">
                                    <div class="d-flex align-items-center">
                                        <div class="icon-circle bg-primary bg-opacity-10 rounded-circle p-3 me-3">
                                            <i class="fas fa-ruler-vertical text-primary"></i>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">Size</small>
                                            <h6 class="mb-0 fw-bold"><?php echo ucfirst(htmlspecialchars($pet['size'])); ?></h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="characteristic-card bg-light rounded-4 p-3 h-100">
                                    <div class="d-flex align-items-center">
                                        <div class="icon-circle bg-primary bg-opacity-10 rounded-circle p-3 me-3">
                                            <i class="fas fa-running text-primary"></i>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">Activity Level</small>
                                            <h6 class="mb-0 fw-bold"><?php echo ucfirst(htmlspecialchars($pet['activity_level'])); ?></h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php if (!empty($pet['description'])): ?>
                    <div class="pet-description mt-4">
                        <h5 class="fw-bold mb-3">About <?php echo htmlspecialchars($pet['name']); ?></h5>
                        <div class="description-content p-3 bg-light rounded-4">
                            <?php echo nl2br(htmlspecialchars($pet['description'])); ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Adoption Form Section -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-4 p-md-5">
                    <h3 class="card-title text-center mb-4 fw-bold">Start Adoption Process</h3>
                    <?php if ($auth->isLoggedIn()): ?>
                        <form id="adoptionForm" method="POST" action="process_adoption.php" class="row g-4">
                            <input type="hidden" name="pet_id" value="<?php echo $pet_id; ?>">
                            
                            <!-- Personal Information Section -->
                            <div class="col-12">
                                <h4 class="fw-bold mb-3">Personal Information</h4>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="name" class="form-label">Your Full Name</label>
                                <input type="text" class="form-control form-control-lg rounded-4" id="name" name="name" required>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control form-control-lg rounded-4" id="phone" name="phone" required>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="living_situation" class="form-label">Living Situation</label>
                                <select class="form-select form-select-lg rounded-4" id="living_situation" name="living_situation" required>
                                    <option value="">Select your living situation</option>
                                    <option value="house">House</option>
                                    <option value="apartment">Apartment</option>
                                    <option value="condo">Condo</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label for="address" class="form-label">Reason for Adoption</label>
                                <textarea class="form-control form-control-lg rounded-4" id="address" name="address" rows="3" required
                                          placeholder="Please tell us why you would like to adopt this pet..."></textarea>
                            </div>
                            
                            <div class="col-12">
                                <label for="experience" class="form-label">Current/Previous Pets</label>
                                <textarea class="form-control form-control-lg rounded-4" id="experience" name="experience" rows="3" required
                                          placeholder="Please tell us about any pets you currently have or have had in the past..."></textarea>
                            </div>

                            <!-- Meeting Schedule Section -->
                            <div class="col-12 mt-4">
                                <h4 class="fw-bold mb-3">Schedule a Meet & Greet</h4>
                                <div class="bg-success bg-opacity-10 rounded-4 p-3 mb-3">
                                    <p class="text-success mb-0">
                                        <i class="fas fa-info-circle me-2"></i>
                                        Meeting your potential pet is an important step in the adoption process. This helps ensure a perfect match between you and your future companion.
                                    </p>
                                </div>
                                <p class="text-muted mb-3">Choose a date and time to meet your potential new friend. Meetings are available Monday-Friday, 9 AM to 6 PM.</p>
                            </div>

                            <div class="col-md-6">
                                <label for="preferred_date" class="form-label">Preferred Date</label>
                                <input type="date" class="form-control form-control-lg rounded-4" id="preferred_date" name="preferred_date" required>
                            </div>

                            <div class="col-md-6">
                                <label for="preferred_time" class="form-label">Preferred Time</label>
                                <select class="form-select form-select-lg rounded-4" id="preferred_time" name="preferred_time" required>
                                    <option value="">Select a time</option>
                                    <?php
                                    $start = 9; // 9 AM
                                    $end = 18; // 6 PM
                                    for ($hour = $start; $hour < $end; $hour++) {
                                        $time = sprintf("%02d:00", $hour);
                                        echo "<option value=\"$time\">$time</option>";
                                        if ($hour != $end - 1) {
                                            $time = sprintf("%02d:30", $hour);
                                            echo "<option value=\"$time\">$time</option>";
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                            
                            <div class="col-12">
                                <label for="meeting_notes" class="form-label">Additional Notes (Optional)</label>
                                <textarea class="form-control form-control-lg rounded-4" id="meeting_notes" name="meeting_notes" rows="2" 
                                          placeholder="Any special requests or questions for the meeting..."></textarea>
                            </div>
                            
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-primary btn-lg w-100 py-3 rounded-4">
                                    <i class="fas fa-heart me-2"></i>Submit Application & Schedule Meeting
                                </button>
                            </div>
                        </form>
                    <?php else: ?>
                        <div class="text-center">
                            <div class="alert alert-info" role="alert">
                                <h4 class="alert-heading mb-3"><i class="fas fa-info-circle me-2"></i>Authentication Required</h4>
                                <p>You need to be logged in to start the adoption process.</p>
                                <hr>
                                <p class="mb-0">
                                    <a href="login.php?redirect=<?php echo urlencode($_SERVER['REQUEST_URI']); ?>" class="btn btn-primary me-2">Login</a>
                                    <a href="register.php?redirect=<?php echo urlencode($_SERVER['REQUEST_URI']); ?>" class="btn btn-outline-primary">Create Account</a>
                                </p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.characteristic-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.characteristic-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.icon-circle {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.icon-circle i {
    font-size: 1.25rem;
}

.carousel {
    border-radius: 1rem;
    overflow: hidden;
}

.carousel-item img {
    transition: transform 0.3s ease;
}

.carousel-item:hover img {
    transform: scale(1.02);
}

.form-control, .form-select {
    border: 1.5px solid #dee2e6;
    padding: 0.75rem 1rem;
    transition: all 0.2s ease;
}

.form-control:focus, .form-select:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
}

.btn-outline-primary {
    border-width: 2px;
    font-weight: 500;
    padding: 0.5rem 1.5rem;
    transition: all 0.3s ease;
}

.btn-outline-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(13, 110, 253, 0.15);
}

.description-content {
    line-height: 1.7;
    color: #4a5568;
}

.badge {
    font-weight: 500;
    letter-spacing: 0.5px;
}

.card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12) !important;
}

/* Add smooth scroll behavior */
html {
    scroll-behavior: smooth;
}

/* Modern form styling */
.form-label {
    font-weight: 500;
    color: #2d3748;
    margin-bottom: 0.5rem;
}

textarea {
    resize: vertical;
}

/* Custom styling for the success message box */
.bg-success.bg-opacity-10 {
    border-left: 4px solid #198754;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .card-body {
        padding: 1.5rem;
    }
    
    .characteristic-card {
        padding: 1rem;
    }
    
    .icon-circle {
        width: 40px;
        height: 40px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const preferredDateInput = document.getElementById('preferred_date');
    const preferredTimeSelect = document.getElementById('preferred_time');
    const form = document.getElementById('adoptionForm');

    // Set minimum date to tomorrow
    const tomorrow = new Date();
    tomorrow.setDate(tomorrow.getDate() + 1);
    preferredDateInput.min = tomorrow.toISOString().split('T')[0];

    // Set maximum date to 30 days from now
    const maxDate = new Date();
    maxDate.setDate(maxDate.getDate() + 30);
    preferredDateInput.max = maxDate.toISOString().split('T')[0];

    // Disable weekends
    preferredDateInput.addEventListener('input', function(e) {
        const selectedDate = new Date(this.value);
        const dayOfWeek = selectedDate.getDay();

        // If weekend (0 = Sunday, 6 = Saturday)
        if (dayOfWeek === 0 || dayOfWeek === 6) {
            alert('Please select a weekday (Monday-Friday) for your visit.');
            this.value = '';
        }
    });

    // Format phone number as user types
    const phoneInput = document.getElementById('phone');
    phoneInput.addEventListener('input', function(e) {
        // Remove any non-digit characters
        let phone = e.target.value.replace(/\D/g, '');
        
        // Format the phone number
        if (phone.length > 0) {
            if (phone.length <= 3) {
                phone = phone;
            } else if (phone.length <= 6) {
                phone = `${phone.slice(0, 3)}-${phone.slice(3)}`;
            } else {
                phone = `${phone.slice(0, 3)}-${phone.slice(3, 6)}-${phone.slice(6, 10)}`;
            }
        }
        
        // Update the input value
        e.target.value = phone;
    });
});
</script>

<?php include 'includes/footer.php'; ?> 