<?php
session_start();
require_once '../config/database.php';

echo "<h2>Database Test</h2>";

try {
    // Test connection
    echo "<p>✅ Database connection: OK</p>";
    
    // Check if artikel table exists
    $result = $pdo->query("SHOW TABLES LIKE 'artikel'");
    if($result->rowCount() > 0) {
        echo "<p>✅ Table 'artikel' exists</p>";
        
        // Show table structure
        $result = $pdo->query("DESCRIBE artikel");
        echo "<h3>Table Structure:</h3><ul>";
        while($row = $result->fetch()) {
            echo "<li>{$row['Field']} - {$row['Type']}</li>";
        }
        echo "</ul>";
        
        // Count articles by status
        $result = $pdo->query("SELECT status, COUNT(*) as count FROM artikel GROUP BY status");
        echo "<h3>Articles by Status:</h3><ul>";
        while($row = $result->fetch()) {
            echo "<li>{$row['status']}: {$row['count']}</li>";
        }
        echo "</ul>";
        
        // Show all articles
        $result = $pdo->query("SELECT id_artikel, judul, status FROM artikel ORDER BY id_artikel");
        echo "<h3>All Articles:</h3><ul>";
        while($row = $result->fetch()) {
            echo "<li>ID: {$row['id_artikel']} - {$row['judul']} - Status: {$row['status']}</li>";
        }
        echo "</ul>";
        
    } else {
        echo "<p>❌ Table 'artikel' does not exist</p>";
        
        // Create table
        $pdo->exec("
            CREATE TABLE artikel (
                id_artikel INT PRIMARY KEY AUTO_INCREMENT,
                judul VARCHAR(255) NOT NULL,
                slug VARCHAR(255),
                isi TEXT NOT NULL,
                excerpt TEXT,
                foto VARCHAR(255),
                id_kategori INT,
                id_user INT,
                status ENUM('draft', 'published', 'pending', 'rejected') DEFAULT 'draft',
                views INT DEFAULT 0,
                tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )
        ");
        
        // Insert test data
        $pdo->exec("
            INSERT INTO artikel (judul, isi, id_user, status) VALUES 
            ('Test Article 1', 'Content 1', 1, 'published'),
            ('Test Article 2', 'Content 2', 1, 'draft'),
            ('Test Article 3', 'Content 3', 1, 'rejected')
        ");
        
        echo "<p>✅ Table created and test data inserted</p>";
    }
    
} catch(PDOException $e) {
    echo "<p>❌ Database error: " . $e->getMessage() . "</p>";
}

echo '<p><a href="posts.php">Back to Posts</a></p>';
?>