<?php
$page_title = 'Programs & Services';
include 'includes/header.php';
include 'includes/db_functions.php';

// Get statistics and programs
$stats = getSiteStats(4);
$programs = getActivePrograms('impact');
?>

<!-- Hero Section -->
<section class="hero-section mt-4">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="hero-title">Our Programs and Services</h1>
                <p class="hero-subtitle">
                    Empowering Somali youth through civic engagement, integrity, and climate resilience 
                    for a unified future. We focus on building the next generational leaders through 
                    robust civic engagement.
                </p>
                <div class="d-flex gap-3 mt-4">
                    <a href="contact.php" class="btn btn-primary">Get Involved</a>
                    <a href="engagement.php" class="btn btn-outline-primary">Watch Impact</a>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=800" 
                     alt="Programs and services" class="img-fluid hero-image">
            </div>
        </div>
    </div>
</section>

<!-- Statistics Section -->
<section class="section">
    <div class="container">
        <div class="row g-4 text-center">
            <?php if (!empty($stats)): ?>
                <?php foreach ($stats as $stat): ?>
                    <div class="col-lg-3 col-md-6">
                        <div class="stat-item">
                            <i class="fas fa-<?php echo htmlspecialchars($stat['icon']); ?> stat-icon"></i>
                            <span class="stat-value"><?php echo htmlspecialchars($stat['stat_value']); ?></span>
                            <div class="stat-label"><?php echo htmlspecialchars($stat['stat_label']); ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Fallback static data -->
                <div class="col-lg-3 col-md-6">
                    <div class="stat-item">
                        <i class="fas fa-users stat-icon"></i>
                        <span class="stat-value">5,400+</span>
                        <div class="stat-label">People Trained</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-item">
                        <i class="fas fa-chalkboard stat-icon"></i>
                        <span class="stat-value">120+</span>
                        <div class="stat-label">Workshops Held</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-item">
                        <i class="fas fa-map-pin stat-icon"></i>
                        <span class="stat-value">18+</span>
                        <div class="stat-label">Districts Reached</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-item">
                        <i class="fas fa-trophy stat-icon"></i>
                        <span class="stat-value">15+</span>
                        <div class="stat-label">Policy Wins</div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Primary Pillars of Impact -->
<section class="section bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Primary Pillars of Impact</h2>
        </div>
        
        <div class="row g-4">
            <!-- Community Awareness -->
            <div class="col-lg-6">
                <div class="card overflow-hidden">
                    <div class="row g-0">
                        <div class="col-md-5">
                            <img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=500" 
                                 alt="Community" class="img-fluid h-100 object-fit-cover">
                        </div>
                        <div class="col-md-7">
                            <div class="card-body p-4">
                                <div class="card-icon mb-3">
                                    <i class="fas fa-users"></i>
                                </div>
                                <h4 class="text-primary mb-3">Community Awareness, Unity & Peacebuilding</h4>
                                <p class="mb-3">
                                    We promote social cohesion, unity, and peaceful coexistence through community awareness 
                                    initiatives, inclusive dialogue, reconciliation efforts, and civic education that address 
                                    the root causes of conflict and social division.
                                </p>
                                <a href="#community" class="text-primary fw-bold">
                                    Learn more about our dialogue <i class="fas fa-arrow-right ms-2"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Youth Empowerment -->
            <div class="col-lg-6">
                <div class="card overflow-hidden">
                    <div class="row g-0">
                        <div class="col-md-5">
                            <img src="https://images.unsplash.com/photo-1531482615713-2afd69097998?w=500" 
                                 alt="Mentorship" class="img-fluid h-100 object-fit-cover">
                        </div>
                        <div class="col-md-7">
                            <div class="card-body p-4">
                                <div class="card-icon mb-3">
                                    <i class="fas fa-graduation-cap"></i>
                                </div>
                                <h4 class="text-primary mb-3">Youth & Individual Empowerment for Civic Engagement</h4>
                                <p class="mb-3">
                                    We empower youth and individuals with civic knowledge, leadership skills, and ethical values. 
                                    Through youth-led initiatives, mentorship, and volunteer networks, we support active participation 
                                    in peacebuilding, governance, and community development.
                                </p>
                                <a href="#youth" class="text-primary fw-bold">
                                    Explore our curriculum <i class="fas fa-arrow-right ms-2"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Anti-Corruption -->
            <div class="col-lg-6">
                <div class="card overflow-hidden">
                    <div class="row g-0">
                        <div class="col-md-5">
                            <img src="https://images.unsplash.com/photo-1589829545856-d10d557cf95f?w=500" 
                                 alt="Justice" class="img-fluid h-100 object-fit-cover">
                        </div>
                        <div class="col-md-7">
                            <div class="card-body p-4">
                                <div class="card-icon mb-3">
                                    <i class="fas fa-scale-balanced"></i>
                                </div>
                                <h4 class="text-primary mb-3">Anti-Corruption Awareness & Integrity Promotion</h4>
                                <p class="mb-3">
                                    SUAN fights corruption through education, prevention, and values-based approaches. 
                                    We raise awareness of how corruption undermines peace, development, and public trust, 
                                    while promoting transparency, accountability, and integrity as shared community responsibilities.
                                </p>
                                <a href="#anticorruption" class="text-primary fw-bold">
                                    See advocacy outcomes <i class="fas fa-arrow-right ms-2"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Climate Resilience -->
            <div class="col-lg-6">
                <div class="card overflow-hidden">
                    <div class="row g-0">
                        <div class="col-md-5">
                            <img src="https://images.unsplash.com/photo-1516321497487-e288fb19713f?w=500" 
                                 alt="Climate" class="img-fluid h-100 object-fit-cover">
                        </div>
                        <div class="col-md-7">
                            <div class="card-body p-4">
                                <div class="card-icon mb-3">
                                    <i class="fas fa-leaf"></i>
                                </div>
                                <h4 class="text-primary mb-3">Climate Change Awareness & Community Resilience</h4>
                                <p class="mb-3">
                                    We raise awareness of climate change impacts on Somali communities, including displacement, 
                                    resource-based conflict, and livelihood insecurity. SUAN promotes community-led adaptation, 
                                    environmental stewardship, and resilience-building initiatives that support peace and sustainable development.
                                </p>
                                <a href="#climate" class="text-primary fw-bold">
                                    Sustainability initiatives <i class="fas fa-arrow-right ms-2"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section bg-light-blue">
    <div class="container">
        <div class="text-center">
            <h2 class="section-title">Ready to make a difference?</h2>
            <p class="section-subtitle">
                Join SUAN as a volunteer partner or donor to help us scale our impact across Somalia 
                and increase the power of change-makers.
            </p>
            <div class="d-flex gap-3 justify-content-center">
                <a href="contact.php" class="btn btn-primary btn-lg">Join our Team</a>
                <a href="engagement.php" class="btn btn-outline-primary btn-lg">Partner with Us</a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
