<?php
require_once 'config/database.php';

echo "<h2>Database Fix</h2>";

try {
    // Create artikel table if not exists
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS artikel (
            id_artikel INT PRIMARY KEY AUTO_INCREMENT,
            judul VARCHAR(255) NOT NULL,
            isi TEXT NOT NULL,
            id_kategori INT DEFAULT 1,
            id_user INT DEFAULT 1,
            status ENUM('draft', 'published', 'pending', 'rejected') DEFAULT 'draft',
            views INT DEFAULT 0,
            tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    
    // Insert test article if table is empty
    $count = $pdo->query("SELECT COUNT(*) FROM artikel")->fetchColumn();
    if($count == 0) {
        $pdo->exec("
            INSERT INTO artikel (judul, isi, status) VALUES 
            ('Test Article 1', 'Content for test article 1', 'published'),
            ('Test Article 2', 'Content for test article 2', 'draft'),
            ('Test Article 3', 'Content for test article 3', 'rejected')
        ");
        echo "<p>✅ Test articles inserted</p>";
    }
    
    // Test update operation
    $stmt = $pdo->prepare("UPDATE artikel SET status = 'rejected' WHERE id_artikel = 1");
    $result = $stmt->execute();
    echo "<p>✅ Update test: " . ($result ? "SUCCESS" : "FAILED") . "</p>";
    
    // Show current articles
    $articles = $pdo->query("SELECT * FROM artikel")->fetchAll();
    echo "<h3>Current Articles:</h3>";
    foreach($articles as $article) {
        echo "<p>ID: {$article['id_artikel']} - {$article['judul']} - Status: {$article['status']}</p>";
    }
    
    echo "<p><a href='pages/posts.php'>Go to Posts Page</a></p>";
    
} catch(Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}
?>