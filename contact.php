<?php
require_once 'includes/config.php';
require_once 'php/db_connection.php';
require_once 'php/auth.php';
require_once 'php/validator.php';

$auth = new Auth($pdo);
$validator = new Validator();
$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'name' => $_POST['name'] ?? '',
        'email' => $_POST['email'] ?? '',
        'subject' => $_POST['subject'] ?? '',
        'message' => $_POST['message'] ?? ''
    ];

    if ($validator->validate($data, Validator::getContactRules())) {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO contact_messages (name, email, subject, message)
                VALUES (?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $data['name'],
                $data['email'],
                $data['subject'],
                $data['message']
            ]);

            // Send email notification to admin
            $to = ADMIN_EMAIL;
            $subject = "New Contact Form Submission: " . $data['subject'];
            $message = "Name: " . $data['name'] . "\n";
            $message .= "Email: " . $data['email'] . "\n\n";
            $message .= "Message:\n" . $data['message'];
            $headers = "From: " . $data['email'];

            mail($to, $subject, $message, $headers);

            $success = true;
        } catch (PDOException $e) {
            $error = 'Failed to send message. Please try again later.';
        }
    } else {
        $errors = $validator->getErrors();
    }
}

$page_title = "Contact Us - " . SITE_NAME;
include 'includes/header.php';
?>

<div class="container-fluid px-0">
    <!-- Hero Section -->
    <div class="contact-hero position-relative">
        <div class="hero-image-container">
            <img src="assets/images/support.jpg" alt="Contact Us" class="hero-image">
        </div>
        <div class="hero-overlay"></div>
        <div class="hero-content position-absolute start-50 translate-middle-x text-center text-white">
            <h1 class="display-3 fw-bold mb-3">Contact Us</h1>
            <p class="lead mb-0">We're here to help! Get in touch with our dedicated team.</p>
        </div>
    </div>
</div>

<style>
.contact-hero {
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

.contact-hero:hover .hero-image {
    transform: scale(1.1);
}

.hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.6));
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
    .contact-hero {
        height: 400px;
    }
    
    .hero-content h1 {
        font-size: 2.5rem;
    }

    .hero-content .lead {
        font-size: 1.25rem;
    }
}
</style>

<div class="container py-5">
    <div class="row">
        <!-- Contact Form -->
        <div class="col-lg-6 mb-4">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                    <h3 class="card-title mb-4">Send us a Message</h3>
                    <form id="contactForm" method="POST" action="php/process_contact.php">
                            <div class="mb-3">
                                <label for="name" class="form-label">Your Name</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="subject" class="form-label">Subject</label>
                            <input type="text" class="form-control" id="subject" name="subject" required>
                            </div>
                            <div class="mb-3">
                                <label for="message" class="form-label">Message</label>
                            <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Send Message</button>
                    </form>
                </div>
            </div>
                            </div>

        <!-- Contact Information -->
        <div class="col-lg-6">
            <div class="card shadow-sm mb-4">
                <div class="card-body p-4">
                    <h3 class="card-title mb-4">Contact Information</h3>
                    <div class="d-flex mb-3">
                        <i class="fas fa-map-marker-alt text-primary me-3 fa-2x"></i>
                        <div>
                            <h5>Address</h5>
                            <p class="mb-0">AMEL_pets_agency_batna/algeria</p>
                        </div>
                    </div>
                    <div class="d-flex mb-3">
                        <i class="fas fa-phone text-primary me-3 fa-2x"></i>
                        <div>
                            <h5>Phone</h5>
                            <p class="mb-0">+213667094852</p>
                        </div>
                    </div>
                    <div class="d-flex mb-3">
                        <i class="fas fa-envelope text-primary me-3 fa-2x"></i>
                        <div>
                            <h5>Email</h5>
                            <p class="mb-0">contact@petadoption.com</p>
                        </div>
                    </div>
                    <div class="d-flex">
                        <i class="fas fa-clock text-primary me-3 fa-2x"></i>
                        <div>
                            <h5>Working Hours</h5>
                            <p class="mb-0">Monday - Friday: 9:00 AM - 6:00 PM<br>
                            Saturday: 10:00 AM - 4:00 PM<br>
                            Sunday: Closed</p>
                        </div>
                    </div>
                </div>
            </div>
                    </div>
                </div>

    <!-- Our Team Section -->
    <div class="mt-5">
        <h2 class="text-center mb-5">Meet Our Team</h2>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            <!-- Team Member 1 -->
            <div class="col">
                <div class="card h-100 team-card shadow-sm">
                    <div class="team-image-wrapper">
                        <img src="assets/images/team-1.jpg" class="card-img-top" alt="Mr. David Anderson">
                    </div>
                    <div class="card-body text-center">
                        <h5 class="card-title">Mr. David Anderson</h5>
                        <p class="card-text text-muted">Veterinarian</p>
                        <div class="social-links">
                            <a href="#" class="text-dark me-2"><i class="fab fa-linkedin"></i></a>
                            <a href="#" class="text-dark me-2"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="text-dark"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Team Member 2 -->
            <div class="col">
                <div class="card h-100 team-card shadow-sm">
                    <div class="team-image-wrapper">
                        <img src="assets/images/team-2.jpg" class="card-img-top" alt="Mike Thompson">
                    </div>
                    <div class="card-body text-center">
                        <h5 class="card-title">Mike Thompson</h5>
                        <p class="card-text text-muted">Adoption Coordinator</p>
                        <div class="social-links">
                            <a href="#" class="text-dark me-2"><i class="fab fa-linkedin"></i></a>
                            <a href="#" class="text-dark me-2"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="text-dark"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Team Member 3 -->
            <div class="col">
                <div class="card h-100 team-card shadow-sm">
                    <div class="team-image-wrapper">
                        <img src="assets/images/team-3.jpg" class="card-img-top" alt="Emily Chen">
                    </div>
                    <div class="card-body text-center">
                        <h5 class="card-title">Emily Chen</h5>
                        <p class="card-text text-muted">Animal Behaviorist</p>
                        <div class="social-links">
                            <a href="#" class="text-dark me-2"><i class="fab fa-linkedin"></i></a>
                            <a href="#" class="text-dark me-2"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="text-dark"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Map Section -->
    <div class="mt-5">
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3024.5484668679098!2d-74.00597868434088!3d40.71277597933168!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNDDCsDQyJzQ2LjAiTiA3NMKwMDAnMTguOCJX!5e0!3m2!1sen!2sus!4v1635444391642!5m2!1sen!2sus" 
                    width="100%" 
                    height="450" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy">
                </iframe>
            </div>
        </div>
    </div>
</div>

<style>
.team-card {
    transition: transform 0.3s ease;
    overflow: hidden;
    border-radius: 15px;
}

.team-card:hover {
    transform: translateY(-5px);
}

.team-image-wrapper {
    position: relative;
    padding-top: 100%; /* 1:1 Aspect Ratio */
    overflow: hidden;
    background-color: #f8f9fa;
}

.team-image-wrapper img {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.team-card:hover img {
    transform: scale(1.05);
}

.social-links {
    margin-top: 1rem;
}

.social-links a {
    transition: color 0.3s ease;
    font-size: 1.2rem;
}

.social-links a:hover {
    color: var(--bs-primary) !important;
}

.card {
    border: none;
    border-radius: 15px;
}

.card-body {
    padding: 1.5rem;
}

.form-control {
    border-radius: 8px;
    padding: 0.75rem 1rem;
}

.btn-primary {
    padding: 0.75rem 2rem;
    border-radius: 8px;
}

.team-card .card-title {
    margin-bottom: 0.5rem;
    font-weight: 600;
}

.team-card .card-text {
    font-size: 0.9rem;
}
</style>

<?php include 'includes/footer.php'; ?> 