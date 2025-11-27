<?php
require_once 'config/database.php';

echo "<h2>Membuat Sistem Notifikasi Like</h2>";

try {
    // Create notifications table
    echo "<p>Membuat tabel notifikasi...</p>";
    
    $sql = "CREATE TABLE IF NOT EXISTS notifications (
        id_notification INT AUTO_INCREMENT PRIMARY KEY,
        id_user INT NOT NULL,
        id_artikel INT NOT NULL,
        type ENUM('like', 'comment', 'article_approved') DEFAULT 'like',
        message TEXT NOT NULL,
        is_read BOOLEAN DEFAULT FALSE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (id_user) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (id_artikel) REFERENCES artikel(id_artikel) ON DELETE CASCADE
    )";
    
    $pdo->exec($sql);
    echo "<p>✅ Tabel notifications berhasil dibuat!</p>";
    
    // Check table structure
    echo "<h3>Struktur Tabel Notifications:</h3>";
    $stmt = $pdo->query("DESCRIBE notifications");
    $columns = $stmt->fetchAll();
    
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";
    foreach ($columns as $col) {
        echo "<tr><td>{$col['Field']}</td><td>{$col['Type']}</td><td>{$col['Null']}</td><td>{$col['Key']}</td></tr>";
    }
    echo "</table>";
    
    echo "<p><strong>✅ Sistem notifikasi siap digunakan!</strong></p>";
    echo "<p>Sekarang setiap like akan membuat notifikasi untuk penulis artikel.</p>";
    echo "<p><a href='index.php'>← Kembali ke Halaman Utama</a></p>";
    
} catch (PDOException $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}
?>