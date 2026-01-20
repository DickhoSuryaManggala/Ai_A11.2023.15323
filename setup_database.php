<?php
// setup_database.php
require_once 'includes/db.php';

try {
    echo "Connected to database successfully.<br>";

    // 1. Create Tables
    // Products Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        brand VARCHAR(255),
        model_hp VARCHAR(255),
        name VARCHAR(255),
        price DECIMAL(10, 2),
        stock INT DEFAULT 0,
        description TEXT,
        image_local VARCHAR(255),
        link_marketplace VARCHAR(255)
    )");
    echo "Table 'products' checked/created.<br>";

    // Product Colors Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS product_colors (
        id INT AUTO_INCREMENT PRIMARY KEY,
        product_id INT,
        name VARCHAR(255),
        image_local VARCHAR(255),
        FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
    )");
    echo "Table 'product_colors' checked/created.<br>";

    // Testimonials Table (Added based on submit_testimonial.php)
    $pdo->exec("CREATE TABLE IF NOT EXISTS testimonials (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255),
        location VARCHAR(255),
        ip_address VARCHAR(45),
        rating INT,
        comment TEXT,
        avatar VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    echo "Table 'testimonials' checked/created.<br>";

    echo "Setup completed successfully!";

} catch (PDOException $e) {
    die("Setup Error: " . $e->getMessage());
}
?>
