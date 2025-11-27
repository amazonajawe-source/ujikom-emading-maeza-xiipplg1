<?php
require_once 'config/database.php';

echo "<h2>Memperbaiki Database Constraints</h2>";

try {
    // Drop the problematic constraint
    echo "<p>Menghapus constraint yang bermasalah...</p>";
    try {
        $pdo->exec("ALTER TABLE likes DROP CHECK chk_user_or_anon");
        echo "<p>✅ Constraint lama berhasil dihapus!</p>";
    } catch(PDOException $e) {
        echo "<p>⚠️ Constraint tidak ditemukan (normal): " . $e->getMessage() . "</p>";
    }
    
    // Make sure the table structure is correct
    echo "<p>Memastikan struktur tabel benar...</p>";
    
    // Check current structure
    $stmt = $pdo->query("DESCRIBE likes");
    $columns = $stmt->fetchAll();
    
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";
    foreach ($columns as $col) {
        echo "<tr><td>{$col['Field']}</td><td>{$col['Type']}</td><td>{$col['Null']}</td><td>{$col['Key']}</td></tr>";
    }
    echo "</table>";
    
    // Test insert
    echo "<p>Testing insert...</p>";
    
    // Test anonymous like
    $test_anonymous_id = 'test_anon_' . time();
    $stmt = $pdo->prepare("INSERT INTO likes (id_artikel, anonymous_id) VALUES (?, ?)");
    $stmt->execute([1, $test_anonymous_id]);
    echo "<p>✅ Anonymous like insert berhasil!</p>";
    
    // Clean up test data
    $stmt = $pdo->prepare("DELETE FROM likes WHERE anonymous_id = ?");
    $stmt->execute([$test_anonymous_id]);
    echo "<p>✅ Test data dibersihkan!</p>";
    
    echo "<p><strong>✅ Database siap digunakan!</strong></p>";
    echo "<p><a href='test-like-button.html'>Test Like Button</a> | <a href='index.php'>Halaman Utama</a></p>";
    
} catch (PDOException $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}
?>