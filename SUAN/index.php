<?php
$page_title = 'Home';
include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-12 text-center">
                <h1 class="hero-title">
                    Promoting Unity, Peace, Integrity, and Resilient 
                    <span class="text-primary">Somali Communities</span>
                </h1>
                <p class="hero-subtitle">
                    Somali Unity and Awareness Network (SUAN) is a youth-led, non-partisan civic organization 
                    committed to strengthening unity, peace, integrity, and community resilience within Somali communities.
                </p>
                <div class="d-flex gap-3 justify-content-center mt-4">
                    <a href="programs.php" class="btn btn-primary btn-lg">Join Our Mission</a>
                    <a href="about.php" class="btn btn-outline-primary btn-lg">Learn More</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Core Pillars Section -->
<section class="section">
    <div class="container">
        <div class="text-center mb-5">
            <p class="section-label">OUR FOUNDATION</p>
            <h2 class="section-title">Our Core Pillars</h2>
            <p class="section-subtitle">
                We focus on four key areas to build a better future for our youth and collective society.
            </p>
        </div>
        
        <div class="row g-4">
            <!-- Unity -->
            <div class="col-lg-3 col-md-6">
                <div class="pillar-card">
                    <div class="card-icon mx-auto">
                        <i class="fas fa-users"></i>
                    </div>
                    <h5>Unity</h5>
                    <p>Binding independent communities and fostering collaboration to foster a sense of shared responsibility and collective strength.</p>
                </div>
            </div>
            
            <!-- Peace -->
            <div class="col-lg-3 col-md-6">
                <div class="pillar-card">
                    <div class="card-icon mx-auto">
                        <i class="fas fa-dove"></i>
                    </div>
                    <h5>Peace</h5>
                    <p>Promoting active conflict resolution and dialogue as a tool vital to dialogue and inclusional consciousness.</p>
                </div>
            </div>
            
            <!-- Integrity -->
            <div class="col-lg-3 col-md-6">
                <div class="pillar-card">
                    <div class="card-icon mx-auto">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h5>Integrity</h5>
                    <p>Upholding strong, transparent ethical standards and fostering trust in our and broader societal leadership.</p>
                </div>
            </div>
            
            <!-- Resilience -->
            <div class="col-lg-3 col-md-6">
                <div class="pillar-card">
                    <div class="card-icon mx-auto">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h5>Resilience</h5>
                    <p>Empowering individuals and communities to reconstruct and face barriers with sustainable solutions.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section">
    <div class="container">
        <div class="dark-section text-center">
            <h2 class="mb-4">Ready to make a difference?</h2>
            <p class="mb-4">
                Join the Somali Unity and Awareness Network today and help us build a resilient 
                community for the generations to come.
            </p>
            <a href="contact.php" class="btn btn-primary btn-lg">
                Become a Member <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
