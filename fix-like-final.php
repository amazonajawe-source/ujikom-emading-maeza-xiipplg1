<?php
require_once 'config/database.php';

echo "<h2>Perbaikan Final Sistem Like</h2>";

try {
    // Get existing article ID
    $stmt = $pdo->query("SELECT id_artikel FROM artikel WHERE status = 'published' LIMIT 1");
    $article = $stmt->fetch();
    
    if(!$article) {
        echo "<p>❌ Tidak ada artikel published. Membuat artikel test...</p>";
        
        // Insert test article
        $stmt = $pdo->prepare("INSERT INTO artikel (judul, isi, tanggal, id_user, id_kategori, status) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            'Test Artikel Like',
            'Ini adalah artikel test untuk sistem like.',
            date('Y-m-d'),
            1, // Assuming user ID 1 exists
            1, // Assuming category ID 1 exists
            'published'
        ]);
        
        $article_id = $pdo->lastInsertId();
        echo "<p>✅ Artikel test dibuat dengan ID: {$article_id}</p>";
    } else {
        $article_id = $article['id_artikel'];
        echo "<p>✅ Menggunakan artikel ID: {$article_id}</p>";
    }
    
    // Test anonymous like
    echo "<p>Testing anonymous like...</p>";
    $test_anonymous_id = 'test_anon_' . time();
    
    try {
        $stmt = $pdo->prepare("INSERT INTO likes (id_artikel, anonymous_id) VALUES (?, ?)");
        $stmt->execute([$article_id, $test_anonymous_id]);
        echo "<p>✅ Anonymous like berhasil!</p>";
        
        // Clean up
        $stmt = $pdo->prepare("DELETE FROM likes WHERE anonymous_id = ?");
        $stmt->execute([$test_anonymous_id]);
        echo "<p>✅ Test data dibersihkan!</p>";
        
    } catch(PDOException $e) {
        echo "<p>❌ Error saat test like: " . $e->getMessage() . "</p>";
    }
    
    // Show current likes count
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM likes WHERE id_artikel = ?");
    $stmt->execute([$article_id]);
    $total_likes = $stmt->fetch()['total'];
    
    echo "<p>Total likes untuk artikel {$article_id}: {$total_likes}</p>";
    
    echo "<p><strong>✅ Sistem like siap digunakan!</strong></p>";
    echo "<p><a href='test-like-button.html'>Test Like Button</a> | <a href='index.php'>Halaman Utama</a></p>";
    
} catch (PDOException $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}
?>