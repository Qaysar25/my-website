<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../includes/db_functions.php';

// Get statistics
$unread_contacts = getUnreadContactCount();
$newsletter_subscribers = getNewsletterSubscriberCount();
$admin_name = $_SESSION['admin_name'] ?? $_SESSION['admin_username'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - SUAN</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom Admin CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-light">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-users-between-lines me-2"></i>
                SUAN Admin
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="adminNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">
                            <i class="fas fa-dashboard me-1"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="view_contacts.php">
                            <i class="fas fa-envelope me-1"></i> Contacts
                            <?php if ($unread_contacts > 0): ?>
                                <span class="badge bg-danger"><?php echo $unread_contacts; ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="manage_programs.php">
                            <i class="fas fa-tasks me-1"></i> Programs
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="fas fa-user me-1"></i> <?php echo htmlspecialchars($admin_name); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="../index.php" target="_blank">
                                <i class="fas fa-globe me-2"></i> View Website
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php">
                                <i class="fas fa-sign-out-alt me-2"></i> Logout
                            </a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Main Content -->
    <div class="container-fluid mt-4">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-4">
                    <i class="fas fa-dashboard me-2"></i>
                    Dashboard
                </h1>
            </div>
        </div>
        
        <!-- Stats Cards -->
        <div class="row g-4 mb-4">
            <div class="col-lg-3 col-md-6">
                <div class="card border-start border-primary border-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Unread Messages</h6>
                                <h2 class="mb-0"><?php echo $unread_contacts; ?></h2>
                            </div>
                            <div class="fs-1 text-primary">
                                <i class="fas fa-envelope"></i>
                            </div>
                        </div>
                        <a href="view_contacts.php?status=unread" class="btn btn-sm btn-outline-primary mt-3">
                            View Messages
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="card border-start border-success border-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Newsletter Subscribers</h6>
                                <h2 class="mb-0"><?php echo $newsletter_subscribers; ?></h2>
                            </div>
                            <div class="fs-1 text-success">
                                <i class="fas fa-users"></i>
                            </div>
                        </div>
                        <a href="#" class="btn btn-sm btn-outline-success mt-3">
                            View Subscribers
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="card border-start border-info border-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Active Programs</h6>
                                <h2 class="mb-0">4</h2>
                            </div>
                            <div class="fs-1 text-info">
                                <i class="fas fa-tasks"></i>
                            </div>
                        </div>
                        <a href="manage_programs.php" class="btn btn-sm btn-outline-info mt-3">
                            Manage Programs
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="card border-start border-warning border-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Total Visits</h6>
                                <h2 class="mb-0">-</h2>
                            </div>
                            <div class="fs-1 text-warning">
                                <i class="fas fa-chart-line"></i>
                            </div>
                        </div>
                        <small class="text-muted">Analytics coming soon</small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <a href="view_contacts.php" class="btn btn-outline-primary w-100 p-3">
                                    <i class="fas fa-envelope fs-3 d-block mb-2"></i>
                                    View Contact Messages
                                </a>
                            </div>
                            <div class="col-md-4">
                                <a href="manage_programs.php" class="btn btn-outline-success w-100 p-3">
                                    <i class="fas fa-plus-circle fs-3 d-block mb-2"></i>
                                    Add New Program
                                </a>
                            </div>
                            <div class="col-md-4">
                                <a href="../index.php" target="_blank" class="btn btn-outline-info w-100 p-3">
                                    <i class="fas fa-globe fs-3 d-block mb-2"></i>
                                    View Live Website
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">System Info</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                Database Connected
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-user text-primary me-2"></i>
                                Logged in as: <strong><?php echo htmlspecialchars($admin_name); ?></strong>
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-clock text-info me-2"></i>
                                <?php echo date('F d, Y - h:i A'); ?>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
