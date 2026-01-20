<?php
require_once 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $location = trim($_POST['location']);
    $rating = (int) $_POST['rating'];
    $comment = trim($_POST['comment']);
    
    // Validation
    if (empty($name) || empty($location) || empty($comment) || $rating < 1 || $rating > 5) {
        // Handle error (simple redirect for now)
        header('Location: index.php?error=invalid_input');
        exit;
    }
    
    // Check IP Uniqueness
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM testimonials WHERE ip_address = ?");
    $stmt_check->execute([$ip_address]);
    if ($stmt_check->fetchColumn() > 0) {
        header('Location: index.php?error=already_reviewed');
        exit;
    }

    // Generate Avatar URL based on name
    $avatar = "https://ui-avatars.com/api/?name=" . urlencode($name) . "&background=random";
    
    try {
        $stmt = $pdo->prepare("INSERT INTO testimonials (name, location, ip_address, rating, comment, avatar) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $location, $ip_address, $rating, $comment, $avatar]);
        
        header('Location: index.php?success=review_submitted');
    } catch (PDOException $e) {
        header('Location: index.php?error=db_error');
    }
    exit;
} else {
    header('Location: index.php');
    exit;
}
?>