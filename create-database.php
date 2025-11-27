<?php
$host = 'localhost';
$username = 'root';
$password = '';

try {
    // Koneksi tanpa database untuk membuat database
    $pdo = new PDO("mysql:host=$host;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h2>Membuat Database E-Mading</h2>";
    
    // Baca file SQL
    $sql = file_get_contents('database.sql');
    
    // Eksekusi SQL
    $pdo->exec($sql);
    
    echo "✅ Database 'maeza_ujikom' berhasil dibuat!<br>";
    echo "✅ Tabel users, categories, posts berhasil dibuat!<br>";
    echo "✅ Data sample berhasil dimasukkan!<br>";
    
    // Test koneksi ke database yang baru dibuat
    $pdo = new PDO("mysql:host=$host;dbname=maeza_ujikom;charset=utf8", $username, $password);
    
    // Cek jumlah data
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
    $userCount = $stmt->fetch()['count'];
    echo "✅ Total users: $userCount<br>";
    
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM categories");
    $catCount = $stmt->fetch()['count'];
    echo "✅ Total categories: $catCount<br>";
    
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM posts");
    $postCount = $stmt->fetch()['count'];
    echo "✅ Total posts: $postCount<br>";
    
    echo "<br><strong>🎉 Database siap digunakan!</strong><br>";
    echo "<a href='login.php'>🔗 Login ke sistem</a>";
    
} catch(PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>