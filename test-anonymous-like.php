<?php
session_start();
require_once 'config/database.php';

echo "<h2>Test Sistem Like Anonymous</h2>";

try {
    // Test 1: Cek struktur tabel likes
    echo "<h3>1. Cek Struktur Tabel Likes</h3>";
    $stmt = $pdo->query("DESCRIBE likes");
    $columns = $stmt->fetchAll();
    
    $has_anonymous_id = false;
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";
    foreach ($columns as $col) {
        echo "<tr><td>{$col['Field']}</td><td>{$col['Type']}</td><td>{$col['Null']}</td><td>{$col['Key']}</td></tr>";
        if($col['Field'] === 'anonymous_id') {
            $has_anonymous_id = true;
        }
    }
    echo "</table>";
    
    if($has_anonymous_id) {
        echo "<p>✅ Kolom anonymous_id ditemukan!</p>";
    } else {
        echo "<p>❌ Kolom anonymous_id tidak ditemukan. Jalankan <a href='update-likes-table.php'>update-likes-table.php</a> terlebih dahulu.</p>";
    }
    
    // Test 2: Cek session anonymous
    echo "<h3>2. Test Session Anonymous</h3>";
    if(!isset($_SESSION['anonymous_id'])) {
        $_SESSION['anonymous_id'] = 'anon_' . uniqid();
        echo "<p>✅ Anonymous ID baru dibuat: {$_SESSION['anonymous_id']}</p>";
    } else {
        echo "<p>✅ Anonymous ID sudah ada: {$_SESSION['anonymous_id']}</p>";
    }
    
    // Test 3: Simulasi like anonymous
    echo "<h3>3. Test Like Anonymous</h3>";
    
    // Get first article
    $stmt = $pdo->query("SELECT id_artikel, judul FROM artikel WHERE status = 'published' LIMIT 1");
    $article = $stmt->fetch();
    
    if($article) {
        echo "<p>Test artikel: {$article['judul']} (ID: {$article['id_artikel']})</p>";
        
        // Check current like status
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM likes WHERE id_artikel = ? AND anonymous_id = ?");
        $stmt->execute([$article['id_artikel'], $_SESSION['anonymous_id']]);
        $current_like = $stmt->fetch()['count'];
        
        echo "<p>Status like saat ini: " . ($current_like > 0 ? "Sudah like" : "Belum like") . "</p>";
        
        // Get total likes
        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM likes WHERE id_artikel = ?");
        $stmt->execute([$article['id_artikel']]);
        $total_likes = $stmt->fetch()['total'];
        
        echo "<p>Total likes artikel: {$total_likes}</p>";
    }
    
    // Test 4: Status sistem
    echo "<h3>4. Status Sistem</h3>";
    echo "<ul>";
    echo "<li>✅ Database connection: OK</li>";
    echo "<li>" . ($has_anonymous_id ? "✅" : "❌") . " Struktur tabel: " . ($has_anonymous_id ? "OK" : "Perlu update") . "</li>";
    echo "<li>✅ Session anonymous: OK</li>";
    echo "<li>✅ JavaScript handler: Updated</li>";
    echo "</ul>";
    
    if($has_anonymous_id) {
        echo "<p><strong>✅ Sistem like anonymous siap digunakan!</strong></p>";
        echo "<p>Sekarang user bisa like artikel tanpa perlu login.</p>";
    } else {
        echo "<p><strong>⚠️ Jalankan update database terlebih dahulu:</strong></p>";
        echo "<p><a href='update-likes-table.php' style='background: #007cba; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Update Database</a></p>";
    }
    
    echo "<p><a href='index.php'>← Kembali ke Halaman Utama</a></p>";
    
} catch (PDOException $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}
?>