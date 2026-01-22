<?php
/**
 * Newsletter Subscription Handler
 * SUAN Website
 */

header('Content-Type: application/json');

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

require_once __DIR__ . '/../includes/db_functions.php';

// Get and sanitize email
$email = trim($_POST['email'] ?? '');

// Validation
if (empty($email)) {
    echo json_encode(['success' => false, 'message' => 'Please enter your email address.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid email address.']);
    exit;
}

// Subscribe to newsletter
try {
    if (subscribeNewsletter($email)) {
        echo json_encode([
            'success' => true, 
            'message' => 'Thank you for subscribing to our newsletter!'
        ]);
    } else {
        echo json_encode([
            'success' => false, 
            'message' => 'An error occurred. Please try again later.'
        ]);
    }
} catch (Exception $e) {
    error_log('Newsletter subscription error: ' . $e->getMessage());
    
    // Check if it's a duplicate entry
    if (strpos($e->getMessage(), 'Duplicate') !== false) {
        echo json_encode([
            'success' => true, 
            'message' => 'You are already subscribed to our newsletter!'
        ]);
    } else {
        echo json_encode([
            'success' => false, 
            'message' => 'An unexpected error occurred. Please try again later.'
        ]);
    }
}
?>
