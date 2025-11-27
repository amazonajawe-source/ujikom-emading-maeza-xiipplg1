<?php
// Test koneksi database
try {
    require_once 'config/database.php';
    echo "<h2>✅ Database Connection Test</h2>";
    echo "<p><strong>Status:</strong> <span style='color: green;'>Connected Successfully!</span></p>";
    echo "<p><strong>Database:</strong> maeza_ujikom</p>";
    
    // Test query users
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM users");
    $total_users = $stmt->fetch()['total'];
    echo "<p><strong>Total Users:</strong> $total_users</p>";
    
    // Test query categories
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM categories");
    $total_categories = $stmt->fetch()['total'];
    echo "<p><strong>Total Categories:</strong> $total_categories</p>";
    
    // Test query posts
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM posts");
    $total_posts = $stmt->fetch()['total'];
    echo "<p><strong>Total Posts:</strong> $total_posts</p>";
    
    echo "<hr>";
    echo "<h3>🔑 Demo Credentials:</h3>";
    echo "<ul>";
    echo "<li><strong>Admin:</strong> admin@example.com / admin123</li>";
    echo "<li><strong>Guru:</strong> guru@example.com / guru123</li>";
    echo "<li><strong>Siswa:</strong> siswa@example.com / siswa123</li>";
    echo "</ul>";
    
    echo "<hr>";
    echo "<h3>🔗 Quick Links:</h3>";
    echo "<p><a href='index.php' style='color: #3498db;'>🏠 Halaman Utama</a></p>";
    echo "<p><a href='login.php' style='color: #27ae60;'>🔐 Login Multiuser</a></p>";
    
} catch(PDOException $e) {
    echo "<h2>❌ Database Connection Failed</h2>";
    echo "<p><strong>Error:</strong> <span style='color: red;'>" . $e->getMessage() . "</span></p>";
    echo "<h3>🛠️ Troubleshooting:</h3>";
    echo "<ol>";
    echo "<li>Pastikan MySQL server sudah running</li>";
    echo "<li>Cek kredensial di <code>config/database.php</code></li>";
    echo "<li>Import database dengan file <code>setup.sql</code></li>";
    echo "<li>Pastikan database <strong>maeza_ujikom</strong> sudah dibuat</li>";
    echo "</ol>";
}
?>

<style>
body { font-family: Arial, sans-serif; margin: 40px; background: #f5f6fa; }
h2, h3 { color: #2c3e50; }
p, li { line-height: 1.6; }
code { background: #ecf0f1; padding: 2px 6px; border-radius: 3px; }
a { text-decoration: none; font-weight: bold; }
a:hover { text-decoration: underline; }
</style>