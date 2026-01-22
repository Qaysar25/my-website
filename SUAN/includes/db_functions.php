<?php
/**
 * Database Helper Functions
 * SUAN Website
 */

require_once __DIR__ . '/../config/database.php';

/**
 * Get all active programs
 */
function getActivePrograms($category = null) {
    $conn = getDBConnection();
    
    $sql = "SELECT * FROM programs WHERE is_active = 1";
    if ($category) {
        $sql .= " AND category = :category";
    }
    $sql .= " ORDER BY display_order ASC";
    
    $stmt = $conn->prepare($sql);
    if ($category) {
        $stmt->bindParam(':category', $category);
    }
    $stmt->execute();
    
    return $stmt->fetchAll();
}

/**
 * Get site statistics
 */
function getSiteStats($limit = null) {
    $conn = getDBConnection();
    
    $sql = "SELECT * FROM site_stats WHERE is_active = 1 ORDER BY display_order ASC";
    if ($limit) {
        $sql .= " LIMIT :limit";
    }
    
    $stmt = $conn->prepare($sql);
    if ($limit) {
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
    }
    $stmt->execute();
    
    return $stmt->fetchAll();
}

/**
 * Save contact form submission
 */
function saveContactSubmission($name, $email, $subject, $message) {
    $conn = getDBConnection();
    
    $sql = "INSERT INTO contact_submissions (name, email, subject, message) 
            VALUES (:name, :email, :subject, :message)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':subject', $subject);
    $stmt->bindParam(':message', $message);
    
    return $stmt->execute();
}

/**
 * Subscribe to newsletter
 */
function subscribeNewsletter($email) {
    $conn = getDBConnection();
    
    try {
        $sql = "INSERT INTO newsletter_subscribers (email, status) 
                VALUES (:email, 'active')
                ON DUPLICATE KEY UPDATE status = 'active'";
        
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':email', $email);
        
        return $stmt->execute();
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            // Duplicate entry
            return true;
        }
        throw $e;
    }
}

/**
 * Get unread contact count
 */
function getUnreadContactCount() {
    $conn = getDBConnection();
    
    $sql = "SELECT COUNT(*) as count FROM contact_submissions WHERE status = 'unread'";
    $stmt = $conn->query($sql);
    $result = $stmt->fetch();
    
    return $result['count'];
}

/**
 * Get all contact submissions
 */
function getAllContactSubmissions($status = null) {
    $conn = getDBConnection();
    
    $sql = "SELECT * FROM contact_submissions";
    if ($status) {
        $sql .= " WHERE status = :status";
    }
    $sql .= " ORDER BY submitted_at DESC";
    
    $stmt = $conn->prepare($sql);
    if ($status) {
        $stmt->bindParam(':status', $status);
    }
    $stmt->execute();
    
    return $stmt->fetchAll();
}

/**
 * Mark contact as read
 */
function markContactAsRead($id) {
    $conn = getDBConnection();
    
    $sql = "UPDATE contact_submissions SET status = 'read' WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    
    return $stmt->execute();
}

/**
 * Delete contact submission
 */
function deleteContactSubmission($id) {
    $conn = getDBConnection();
    
    $sql = "DELETE FROM contact_submissions WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    
    return $stmt->execute();
}

/**
 * Verify admin login
 */
function verifyAdminLogin($username, $password) {
    $conn = getDBConnection();
    
    $sql = "SELECT * FROM admins WHERE username = :username LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':username', $username);
    $stmt->execute();
    
    $admin = $stmt->fetch();
    
    if ($admin && password_verify($password, $admin['password'])) {
        // Update last login
        $updateSql = "UPDATE admins SET last_login = NOW() WHERE id = :id";
        $updateStmt = $conn->prepare($updateSql);
        $updateStmt->bindParam(':id', $admin['id']);
        $updateStmt->execute();
        
        return $admin;
    }
    
    return false;
}

/**
 * Get newsletter subscriber count
 */
function getNewsletterSubscriberCount() {
    $conn = getDBConnection();
    
    $sql = "SELECT COUNT(*) as count FROM newsletter_subscribers WHERE status = 'active'";
    $stmt = $conn->query($sql);
    $result = $stmt->fetch();
    
    return $result['count'];
}
?>
