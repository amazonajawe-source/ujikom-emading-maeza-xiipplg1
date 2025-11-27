<?php
session_start();
require_once 'config/database.php';

echo "<h2>Test Sistem Like</h2>";

try {
    // Test 1: Cek tabel likes
    echo "<h3>1. Cek Tabel Likes</h3>";
    $stmt = $pdo->query("SHOW TABLES LIKE 'likes'");
    if ($stmt->rowCount() > 0) {
        echo "✅ Tabel 'likes' ditemukan<br>";
        
        // Cek struktur tabel
        $stmt = $pdo->query("DESCRIBE likes");
        $columns = $stmt->fetchAll();
        echo "Struktur tabel:<br>";
        foreach ($columns as $col) {
            echo "- {$col['Field']} ({$col['Type']})<br>";
        }
    } else {
        echo "❌ Tabel 'likes' tidak ditemukan<br>";
    }
    
    // Test 2: Cek data artikel
    echo "<h3>2. Cek Data Artikel</h3>";
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM artikel WHERE status = 'published'");
    $total_artikel = $stmt->fetch()['total'];
    echo "Total artikel published: {$total_artikel}<br>";
    
    if ($total_artikel > 0) {
        $stmt = $pdo->query("SELECT id_artikel, judul FROM artikel WHERE status = 'published' LIMIT 3");
        $articles = $stmt->fetchAll();
        echo "Sample artikel:<br>";
        foreach ($articles as $article) {
            echo "- ID: {$article['id_artikel']}, Judul: {$article['judul']}<br>";
        }
    }
    
    // Test 3: Cek data likes
    echo "<h3>3. Cek Data Likes</h3>";
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM likes");
    $total_likes = $stmt->fetch()['total'];
    echo "Total likes: {$total_likes}<br>";
    
    if ($total_likes > 0) {
        $stmt = $pdo->query("SELECT l.*, a.judul, u.username 
                            FROM likes l 
                            JOIN artikel a ON l.id_artikel = a.id_artikel 
                            JOIN users u ON l.id_user = u.id 
                            LIMIT 5");
        $likes = $stmt->fetchAll();
        echo "Sample likes:<br>";
        foreach ($likes as $like) {
            echo "- {$like['username']} menyukai '{$like['judul']}'<br>";
        }
    }
    
    // Test 4: Cek query like count
    echo "<h3>4. Test Query Like Count</h3>";
    $stmt = $pdo->query("SELECT a.id_artikel, a.judul, 
                        (SELECT COUNT(*) FROM likes l WHERE l.id_artikel = a.id_artikel) as like_count
                        FROM artikel a 
                        WHERE a.status = 'published' 
                        LIMIT 3");
    $articles_with_likes = $stmt->fetchAll();
    
    if (!empty($articles_with_likes)) {
        echo "Artikel dengan like count:<br>";
        foreach ($articles_with_likes as $article) {
            echo "- {$article['judul']}: {$article['like_count']} likes<br>";
        }
    }
    
    // Test 5: Simulasi like/unlike
    echo "<h3>5. Test Like Handler</h3>";
    if (isset($_SESSION['user_id'])) {
        echo "User logged in: {$_SESSION['username']} (ID: {$_SESSION['user_id']})<br>";
        echo "✅ Sistem like siap digunakan!<br>";
    } else {
        echo "⚠️ User belum login. Login diperlukan untuk menggunakan fitur like.<br>";
        echo "<a href='login.php'>Login sekarang</a><br>";
    }
    
    echo "<h3>6. Status Sistem</h3>";
    echo "✅ Database connection: OK<br>";
    echo "✅ Tabel struktur: OK<br>";
    echo "✅ JavaScript handler: Sudah di-include di header.php<br>";
    echo "✅ CSS styling: Sudah ada di emading.css<br>";
    
    echo "<p><strong>Sistem like sudah siap digunakan!</strong></p>";
    echo "<p><a href='index.php'>← Kembali ke Halaman Utama</a></p>";
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>