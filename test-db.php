<?php
// Test koneksi database
echo "<h2>Test Koneksi Database</h2>";

try {
    require_once 'config/database.php';
    echo "✅ Koneksi database berhasil<br>";
    
    // Test tabel users
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
    $userCount = $stmt->fetch()['count'];
    echo "✅ Tabel users: $userCount records<br>";
    
    // Test tabel categories
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM categories");
    $catCount = $stmt->fetch()['count'];
    echo "✅ Tabel categories: $catCount records<br>";
    
    // Test tabel posts
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM posts");
    $postCount = $stmt->fetch()['count'];
    echo "✅ Tabel posts: $postCount records<br>";
    
    // Test user login
    echo "<h3>Test User Data:</h3>";
    $stmt = $pdo->query("SELECT username, email, role FROM users");
    while($user = $stmt->fetch()) {
        echo "- {$user['username']} ({$user['email']}) - Role: {$user['role']}<br>";
    }
    
} catch(Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>