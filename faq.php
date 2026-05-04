<?php
require_once 'includes/config.php';
require_once 'php/db_connection.php';

// Get visible FAQs
$stmt = $pdo->query("SELECT * FROM faq WHERE is_visible = 1 ORDER BY display_order ASC");
$faqs = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = "Frequently Asked Questions";
require_once 'includes/header.php';
?>

<!-- Hero Section -->
<div class="hero-section position-relative mb-5">
    <img src="assets/images/FAQ.jpg" alt="FAQ Hero Image" class="w-100 hero-image">
    <div class="hero-overlay"></div>
    <div class="hero-content container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h1 class="text-white mb-4">Frequently Asked Questions</h1>
                <p class="text-white lead mb-0">Find answers to common questions about our pet adoption process</p>
            </div>
        </div>
    </div>
</div>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <?php if (empty($faqs)): ?>
            <div class="text-center">
                <p class="text-muted">No FAQs available at the moment.</p>
            </div>
            <?php else: ?>
            <div class="accordion" id="faqAccordion">
                <?php foreach ($faqs as $index => $faq): ?>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button <?php echo $index !== 0 ? 'collapsed' : ''; ?>" 
                                type="button" 
                                data-bs-toggle="collapse" 
                                data-bs-target="#faq<?php echo $faq['id']; ?>">
                            <?php echo htmlspecialchars($faq['question']); ?>
                        </button>
                    </h2>
                    <div id="faq<?php echo $faq['id']; ?>" 
                         class="accordion-collapse collapse <?php echo $index === 0 ? 'show' : ''; ?>" 
                         data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            <?php echo nl2br(htmlspecialchars($faq['answer'])); ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.hero-section {
    height: 600px;
    overflow: hidden;
}

.hero-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.4);
}

.hero-content {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 100%;
}

.hero-content h1 {
    font-size: 4rem;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
    font-weight: bold;
}

.hero-content p {
    font-size: 1.5rem;
    text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
    max-width: 800px;
    margin: 0 auto;
}

@media (max-width: 768px) {
    .hero-section {
        height: 500px;
    }
    
    .hero-content h1 {
        font-size: 3rem;
    }
    
    .hero-content p {
        font-size: 1.25rem;
    }
}
</style>

<?php require_once 'includes/footer.php'; ?> 