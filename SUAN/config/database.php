<?php
/**
 * Database Configuration
 * SUAN Website - Somali Unity and Awareness Network
 */

// Database credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'suan_db');

// Create connection
function getDBConnection() {
    static $conn = null;
    
    if ($conn === null) {
        try {
            // Create PDO connection
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            
            $conn = new PDO($dsn, DB_USER, DB_PASS, $options);
            
        } catch (PDOException $e) {
            error_log("Database Connection Error: " . $e->getMessage());
            die("Database connection failed. Please try again later.");
        }
    }
    
    return $conn;
}

// Test connection (for development only - remove in production)
if (basename($_SERVER['PHP_SELF']) == basename(__FILE__)) {
    try {
        $conn = getDBConnection();
        echo "Database connection successful!";
    } catch (Exception $e) {
        echo "Connection failed: " . $e->getMessage();
    }
}
?>
