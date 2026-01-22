<?php
$page_title = 'Vision & Mission';
include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="section mt-4">
    <div class="container">
        <div class="text-center mb-5">
            <p class="section-label">OUR FOUNDATION</p>
            <h1 class="hero-title">
                Charting a New Path for <span class="text-primary">Somalia</span>
            </h1>
            <p class="hero-subtitle">
                Building a peaceful, united, and generation-free Somali community through youth-led civic 
                actions, social integrity, and sustainable development.
            </p>
        </div>
    </div>
</section>

<!-- Vision & Mission Cards -->
<section class="section">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card p-5 h-100 border-top border-primary border-4">
                    <div class="card-icon mb-3">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h2 class="mb-4">Our Vision</h2>
                    <p class="lead">
                        A peaceful, prosperous, and united Somali community, free from corruption, resilient to 
                        climate change, and where individuals are informed, empowered, and actively contribute to 
                        a just, inclusive, and sustainable society.
                    </p>
                    <a href="about.php" class="btn btn-outline-primary mt-3">
                        Future Focused <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="card p-5 h-100 border-top border-primary border-4">
                    <div class="card-icon mb-3">
                        <i class="fas fa-rocket"></i>
                    </div>
                    <h2 class="mb-4">Our Mission</h2>
                    <p class="lead">
                        To strengthen unity, peace, and resilience within Somali communities by raising awareness, 
                        empowering youth and individuals, promoting integrity and accountability, supporting peaceful 
                        conflict resolution, addressing climate change impacts, and advancing research and advocacy for 
                        inclusive, sustainable, and good governance.
                    </p>
                    <a href="programs.php" class="btn btn-outline-primary mt-3">
                        Action Focused <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Core Values Section -->
<section class="section bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Core Values</h2>
            <p class="section-subtitle">
                The values that define us march and drive us forward.
            </p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="pillar-card">
                    <div class="card-icon mx-auto">
                        <i class="fas fa-users"></i>
                    </div>
                    <h4>Unity</h4>
                    <p>
                        Bringing independent communities and fostering collaboration to foster a sense of 
                        shared responsibility and collective strength.
                    </p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="pillar-card">
                    <div class="card-icon mx-auto">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h4>Integrity</h4>
                    <p>
                        Advocating for transparency, upholding ethical standards and constructive action 
                        to build trust at all levels of society.
                    </p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="pillar-card">
                    <div class="card-icon mx-auto">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h4>Resilience</h4>
                    <p>
                        Building community capacity to adapt to challenges and ensure long-term 
                        sustainability in the face of adversity.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Civic Action Section -->
<section class="section">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Civic Action in Practice</h2>
            <p class="section-subtitle">
                Witness our impact across the Somali community.
            </p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="gallery-item">
                    <img src="https://images.unsplash.com/photo-1573164713714-d95e436ab8d6?w=500" 
                         alt="Workshop session" class="img-fluid">
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="gallery-item">
                    <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?w=500" 
                         alt="Team meeting" class="img-fluid">
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="gallery-item">
                    <img src="https://images.unsplash.com/photo-1516321497487-e288fb19713f?w=500" 
                         alt="Somali landscape" class="img-fluid">
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="gallery-item">
                    <img src="https://images.unsplash.com/photo-1600880292089-90a7e086ee0c?w=500" 
                         alt="Community discussion" class="img-fluid">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section bg-light-blue">
    <div class="container">
        <div class="text-center">
            <h2 class="section-title">Ready to join the movement?</h2>
            <p class="section-subtitle">
                Become a valued partner and join us in building a brighter, more united future for Somalia 
                and our wider generations to come.
            </p>
            <div class="d-flex gap-3 justify-content-center">
                <a href="contact.php" class="btn btn-primary btn-lg">Join Us Now</a>
                <a href="engagement.php" class="btn btn-outline-primary btn-lg">Volunteer</a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
