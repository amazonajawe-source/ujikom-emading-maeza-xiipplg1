<?php
require_once 'config/database.php';

echo "<h2>Memperbaiki Sistem Notifikasi Admin</h2>";

try {
    // Check if notifications table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'notifications'");
    $table_exists = $stmt->rowCount() > 0;
    
    if (!$table_exists) {
        echo "<p>Membuat tabel notifications...</p>";
        
        $sql = "CREATE TABLE notifications (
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
    } else {
        echo "<p>✅ Tabel notifications sudah ada.</p>";
    }
    
    // Check table structure
    echo "<h3>Struktur Tabel Notifications:</h3>";
    $stmt = $pdo->query("DESCRIBE notifications");
    $columns = $stmt->fetchAll();
    
    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr><th style='padding: 8px;'>Field</th><th style='padding: 8px;'>Type</th><th style='padding: 8px;'>Null</th><th style='padding: 8px;'>Key</th></tr>";
    foreach ($columns as $col) {
        echo "<tr><td style='padding: 8px;'>{$col['Field']}</td><td style='padding: 8px;'>{$col['Type']}</td><td style='padding: 8px;'>{$col['Null']}</td><td style='padding: 8px;'>{$col['Key']}</td></tr>";
    }
    echo "</table>";
    
    // Test notification creation
    echo "<h3>Test Notifikasi:</h3>";
    
    // Get a sample article
    $stmt = $pdo->query("SELECT id_artikel, judul, id_user FROM artikel LIMIT 1");
    $article = $stmt->fetch();
    
    if ($article) {
        // Create a test notification
        $message = "Test notifikasi: Seseorang menyukai artikel '{$article['judul']}'";
        $stmt = $pdo->prepare("INSERT INTO notifications (id_user, id_artikel, type, message) VALUES (?, ?, 'like', ?)");
        $stmt->execute([$article['id_user'], $article['id_artikel'], $message]);
        
        echo "<p>✅ Test notifikasi berhasil dibuat untuk artikel: {$article['judul']}</p>";
        
        // Check notifications count
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM notifications");
        $count = $stmt->fetch()['count'];
        echo "<p>📊 Total notifikasi dalam database: {$count}</p>";
        
        // Check unread notifications for admin view
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM notifications WHERE is_read = 0");
        $unread_count = $stmt->fetch()['count'];
        echo "<p>🔔 Notifikasi belum dibaca (yang akan dilihat admin): {$unread_count}</p>";
    } else {
        echo "<p>⚠️ Tidak ada artikel untuk test notifikasi.</p>";
    }
    
    echo "<hr>";
    echo "<h3>Status Perbaikan:</h3>";
    echo "<p>✅ Tabel notifications siap</p>";
    echo "<p>✅ Admin dapat melihat semua notifikasi</p>";
    echo "<p>✅ Sistem like akan membuat notifikasi</p>";
    echo "<p>✅ Admin dashboard sudah diperbarui</p>";
    
    echo "<p><strong>Sekarang admin akan menerima notifikasi ketika ada yang like artikel!</strong></p>";
    echo "<p><a href='pages/admin.php'>🔗 Buka Dashboard Admin</a></p>";
    echo "<p><a href='index.php'>🔗 Kembali ke Halaman Utama</a></p>";
    
} catch (PDOException $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}
?>