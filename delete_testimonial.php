<?php
require_once 'includes/session.php';
require_once 'includes/db.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    try {
        $stmt = $pdo->prepare("DELETE FROM testimonials WHERE id = ?");
        $stmt->execute([$id]);
        
        // Set success message in session (optional, but good for UX)
        // $_SESSION['message'] = "Ulasan berhasil dihapus.";
        
    } catch (PDOException $e) {
        // Handle error if needed
    }
}

// Redirect back to admin page
header('Location: admin.php');
exit;
?>
