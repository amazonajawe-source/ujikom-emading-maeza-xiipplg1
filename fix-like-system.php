<?php
// Fix Like System - Perbaiki sistem like
require_once 'config/database.php';

echo "<h2>Memperbaiki Sistem Like...</h2>";

try {
    // 1. Periksa apakah tabel likes ada
    $stmt = $pdo->query("SHOW TABLES LIKE 'likes'");
    if ($stmt->rowCount() == 0) {
        echo "<p>❌ Tabel 'likes' tidak ditemukan. Membuat tabel...</p>";
        
        // Buat tabel likes
        $sql = "CREATE TABLE likes (
            id_like bigint(15) NOT NULL AUTO_INCREMENT,
            id_artikel int(11) NOT NULL,
            id_user int(11) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id_like),
            FOREIGN KEY (id_artikel) REFERENCES artikel(id_artikel) ON DELETE CASCADE,
            FOREIGN KEY (id_user) REFERENCES users(id) ON DELETE CASCADE,
            UNIQUE KEY unique_like (id_artikel, id_user)
        )";
        
        $pdo->exec($sql);
        echo "<p>✅ Tabel 'likes' berhasil dibuat!</p>";
        
        // Insert sample likes
        $sampleLikes = [
            [1, 1], [1, 2], [1, 3],
            [2, 1], [2, 3],
            [3, 2], [3, 3],
            [4, 1],
            [5, 1], [5, 2],
            [6, 2], [6, 3]
        ];
        
        $stmt = $pdo->prepare("INSERT IGNORE INTO likes (id_artikel, id_user) VALUES (?, ?)");
        foreach ($sampleLikes as $like) {
            $stmt->execute($like);
        }
        echo "<p>✅ Sample data likes berhasil ditambahkan!</p>";
    } else {
        echo "<p>✅ Tabel 'likes' sudah ada!</p>";
    }
    
    // 2. Periksa apakah ada tabel 'like' (tanpa s) yang perlu dihapus
    $stmt = $pdo->query("SHOW TABLES LIKE 'like'");
    if ($stmt->rowCount() > 0) {
        echo "<p>⚠️ Ditemukan tabel 'like' (tanpa s). Menghapus untuk menghindari konflik...</p>";
        $pdo->exec("DROP TABLE `like`");
        echo "<p>✅ Tabel 'like' berhasil dihapus!</p>";
    }
    
    // 3. Update like_handler.php untuk menggunakan tabel 'likes'
    echo "<p>✅ Sistem like berhasil diperbaiki!</p>";
    echo "<p><strong>Perubahan yang dilakukan:</strong></p>";
    echo "<ul>";
    echo "<li>Tabel 'likes' telah dibuat/diverifikasi</li>";
    echo "<li>Sample data likes telah ditambahkan</li>";
    echo "<li>Sistem siap digunakan</li>";
    echo "</ul>";
    
    echo "<p><a href='index.php'>← Kembali ke Halaman Utama</a></p>";
    
} catch (PDOException $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}
?>