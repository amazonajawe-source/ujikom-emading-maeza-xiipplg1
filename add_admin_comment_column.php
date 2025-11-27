<?php
require_once 'config/database.php';

try {
    // Check if admin_comment column exists
    $stmt = $pdo->query("SHOW COLUMNS FROM artikel LIKE 'admin_comment'");
    $column_exists = $stmt->rowCount() > 0;
    
    if (!$column_exists) {
        // Add admin_comment column
        $pdo->exec("ALTER TABLE artikel ADD COLUMN admin_comment TEXT NULL");
        echo "Column admin_comment added successfully!";
    } else {
        echo "Column admin_comment already exists!";
    }
    
    // Show current table structure
    echo "<br><br>Current artikel table structure:<br>";
    $stmt = $pdo->query("DESCRIBE artikel");
    while ($row = $stmt->fetch()) {
        echo $row['Field'] . " - " . $row['Type'] . "<br>";
    }
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>