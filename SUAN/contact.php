<?php
$page_title = 'Contact Us';
include 'includes/header.php';

$success_message = '';
$error_message = '';

// Handle form submission if posted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once 'includes/db_functions.php';
    
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    // Validate inputs
    if (empty($name) || empty($email) || empty($message)) {
        $error_message = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'Please enter a valid email address.';
    } else {
        // Save to database
        if (saveContactSubmission($name, $email, $subject, $message)) {
            $success_message = 'Thank you for reaching out! We will get back to you soon.';
            // Clear form
            $name = $email = $subject = $message = '';
        } else {
            $error_message = 'An error occurred. Please try again later.';
        }
    }
}
?>

<section class="section mt-4">
    <div class="container">
        <!-- Hero Header -->
        <div class="text-center mb-5 p-5 bg-light-blue rounded-4">
            <h1 class="display-4 fw-bold mb-3">
                Get in <span class="text-primary">Touch</span>
            </h1>
            <p class="lead mb-4">
                Connecting Somali youth for unity, peace, and integrity. Whether you have a question, 
                want to collaborate, or simply want to learn more, we're here to listen.
            </p>
            <a href="#faq" class="btn btn-primary">
                <i class="fas fa-question-circle me-2"></i>
                View FAQ
            </a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-4">
            <!-- Contact Form -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 p-lg-5">
                        <h3 class="mb-4">
                            <i class="fas fa-envelope text-primary me-2"></i>
                            Send us a Message
                        </h3>
                        
                        <?php if ($success_message): ?>
                            <div class="alert alert-success" role="alert">
                                <i class="fas fa-check-circle me-2"></i>
                                <?php echo htmlspecialchars($success_message); ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($error_message): ?>
                            <div class="alert alert-danger" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                <?php echo htmlspecialchars($error_message); ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="contact.php" class="contact-form">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Full Name *</label>
                                    <input type="text" class="form-control form-control-lg" id="name" name="name" 
                                           placeholder="e.g. Ahmed Ali"
                                           value="<?php echo htmlspecialchars($name ?? ''); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email Address *</label>
                                    <input type="email" class="form-control form-control-lg" id="email" name="email" 
                                           placeholder="name@example.com"
                                           value="<?php echo htmlspecialchars($email ?? ''); ?>" required>
                                </div>
                                <div class="col-12">
                                    <label for="subject" class="form-label">Subject</label>
                                    <input type="text" class="form-control form-control-lg" id="subject" name="subject" 
                                           placeholder="How can we help you?"
                                           value="<?php echo htmlspecialchars($subject ?? ''); ?>">
                                </div>
                                <div class="col-12">
                                    <label for="message" class="form-label">Your Message *</label>
                                    <textarea class="form-control form-control-lg" id="message" name="message" 
                                              rows="6" placeholder="Write your message here..." required><?php echo htmlspecialchars($message ?? ''); ?></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary btn-lg px-5">
                                        Send Message <i class="fas fa-arrow-right ms-2"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Contact Information Sidebar -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm sticky-top" style="top: 100px;">
                    <div class="card-body p-4">
                        <h4 class="mb-4">Contact Information</h4>
                        
                        <div class="mb-4">
                            <div class="d-flex align-items-start mb-3">
                                <div class="card-icon me-3" style="min-width: 50px;">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1">Mogadishu HQ</h6>
                                    <p class="text-muted mb-0">
                                        Wadada District, Mogadishu, Somalia
                                    </p>
                                </div>
                            </div>
                            
                            <div class="d-flex align-items-start mb-3">
                                <div class="card-icon me-3" style="min-width: 50px;">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1">Phone</h6>
                                    <p class="text-muted mb-0">
                                        +252 61 000-0000
                                    </p>
                                </div>
                            </div>
                            
                            <div class="d-flex align-items-start">
                                <div class="card-icon me-3" style="min-width: 50px;">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1">Email</h6>
                                    <p class="text-muted mb-0">
                                        info@suan.org
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <hr class="my-4">
                        
                        <h6 class="fw-bold mb-3">FOLLOW US</h6>
                        <div class="d-flex gap-2">
                            <a href="#" class="btn btn-outline-dark" style="width: 45px; height: 45px;">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" class="btn btn-outline-dark" style="width: 45px; height: 45px;">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="#" class="btn btn-outline-dark" style="width: 45px; height: 45px;">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                        </div>
                        
                        <hr class="my-4">
                        
                        <!-- Map Placeholder -->
                        <div class="bg-light rounded overflow-hidden" style="height: 200px; position: relative;">
                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d127118.89533047988!2d45.26739484335939!3d2.0469343999999993!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3d58425bb4bef89f%3A0xf299d397f2f88701!2sMogadishu%2C%20Somalia!5e0!3m2!1sen!2s!4v1234567890123!5m2!1sen!2s" 
                                    width="100%" height="200" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                            <div class="position-absolute w-100 h-100" style="top: 0; left: 0; background: rgba(29, 184, 232, 0.1); pointer-events: none;">
                                <div class="d-flex align-items-center justify-content-center h-100">
                                    <i class="fas fa-map-marked-alt text-primary" style="font-size: 3rem; opacity: 0.5;"></i>
                                </div>
                            </div>
                        </div>
                        
                        <p class="small text-center text-muted mt-2 mb-0">
                            <i class="fas fa-map-pin me-1"></i>
                            SOMALIA
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
