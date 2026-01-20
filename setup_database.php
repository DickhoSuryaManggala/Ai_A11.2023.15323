<?php
// setup_database.php

function runSqlFile($pdo, $sqlFile) {
    if (!file_exists($sqlFile)) {
        throw new Exception("SQL file not found: $sqlFile");
    }

    $sql = file_get_contents($sqlFile);
    
    // Remove comments
    $lines = explode("\n", $sql);
    $cleanSql = "";
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line && strpos($line, '--') !== 0 && strpos($line, '/*') !== 0) {
            $cleanSql .= $line . "\n";
        }
    }

    // Split by semicolon
    $queries = explode(';', $cleanSql);

    foreach ($queries as $query) {
        $query = trim($query);
        if (!empty($query)) {
            try {
                $pdo->exec($query);
            } catch (PDOException $e) {
                // Ignore "table already exists" errors or similar warnings
                echo "Note: " . $e->getMessage() . "<br>";
            }
        }
    }
}

try {
    require_once 'includes/db.php';

    echo "<h1>Database Setup</h1>";
    echo "Connected to database successfully.<br>";

    // Check if tables already exist
    $stmt = $pdo->query("SHOW TABLES LIKE 'products'");
    if ($stmt->rowCount() > 0) {
        echo "Tables already exist. Skipping import.<br>";
    } else {
        echo "Importing database from toko_casing.sql...<br>";
        runSqlFile($pdo, __DIR__ . '/toko_casing.sql');
        echo "Database imported successfully!<br>";
    }

    echo "Setup completed!";

} catch (PDOException $e) {
    die("Setup Error: " . $e->getMessage());
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}
?>
