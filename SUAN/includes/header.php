<?php
// Get current page name for active navigation
$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="SUAN - Somali Unity and Awareness Network. A youth-led civic organization dedicated to fostering a unified and prosperous future for Somali youth and the broader community.">
    <meta name="keywords" content="SUAN, Somali Unity, Youth Empowerment, Civic Engagement, Peace Building, Somalia">
    <meta name="author" content="SUAN">
    
    <title><?php echo isset($page_title) ? $page_title . ' - SUAN' : 'SUAN - Somali Unity and Awareness Network'; ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">
        <div class="container">
            <!-- Logo -->
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <i class="fas fa-users-between-lines text-primary fs-3 me-2"></i>
                <span class="fw-bold fs-5">SUAN</span>
            </a>
            
            <!-- Mobile Toggle Button -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <!-- Navigation Links -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page == 'index' ? 'active' : ''; ?>" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page == 'about' ? 'active' : ''; ?>" href="about.php">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page == 'vision-mission' ? 'active' : ''; ?>" href="vision-mission.php">Vision</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page == 'programs' ? 'active' : ''; ?>" href="programs.php">Programs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page == 'climate' ? 'active' : ''; ?>" href="climate.php">Climate</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page == 'research' ? 'active' : ''; ?>" href="research.php">Research</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page == 'engagement' ? 'active' : ''; ?>" href="engagement.php">Engagement</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page == 'contact' ? 'active' : ''; ?>" href="contact.php">Contact</a>
                    </li>
                </ul>
                
                <!-- CTA Button -->
                <a href="contact.php" class="btn btn-primary rounded-pill px-4">JOIN US</a>
            </div>
        </div>
    </nav>
