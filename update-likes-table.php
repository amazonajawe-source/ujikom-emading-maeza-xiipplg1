<?php
require_once 'config/database.php';

echo "<h2>Update Tabel Likes untuk Anonymous Users</h2>";

try {
    // Add anonymous_id column to likes table
    $stmt = $pdo->query("SHOW COLUMNS FROM likes LIKE 'anonymous_id'");
    if ($stmt->rowCount() == 0) {
        echo "<p>Menambahkan kolom anonymous_id...</p>";
        $pdo->exec("ALTER TABLE likes ADD COLUMN anonymous_id VARCHAR(50) NULL AFTER id_user");
        echo "<p>✅ Kolom anonymous_id berhasil ditambahkan!</p>";
    } else {
        echo "<p>✅ Kolom anonymous_id sudah ada!</p>";
    }
    
    // Modify constraints to allow either id_user OR anonymous_id
    echo "<p>Mengupdate constraints...</p>";
    
    // Drop existing unique constraint if exists
    try {
        $pdo->exec("ALTER TABLE likes DROP INDEX unique_like");
        echo "<p>✅ Constraint lama berhasil dihapus!</p>";
    } catch(PDOException $e) {
        echo "<p>⚠️ Constraint lama tidak ditemukan (normal).</p>";
    }
    
    // Modify id_user to allow NULL
    $pdo->exec("ALTER TABLE likes MODIFY id_user int(11) NULL");
    echo "<p>✅ Kolom id_user diubah menjadi nullable!</p>";
    
    // Add new constraint that ensures either id_user or anonymous_id is set
    $pdo->exec("ALTER TABLE likes ADD CONSTRAINT chk_user_or_anon CHECK ((id_user IS NOT NULL AND anonymous_id IS NULL) OR (id_user IS NULL AND anonymous_id IS NOT NULL))");
    echo "<p>✅ Constraint baru berhasil ditambahkan!</p>";
    
    echo "<h3>Struktur Tabel Likes Terbaru:</h3>";
    $stmt = $pdo->query("DESCRIBE likes");
    $columns = $stmt->fetchAll();
    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
    foreach ($columns as $col) {
        echo "<tr>";
        echo "<td>{$col['Field']}</td>";
        echo "<td>{$col['Type']}</td>";
        echo "<td>{$col['Null']}</td>";
        echo "<td>{$col['Key']}</td>";
        echo "<td>{$col['Default']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<p><strong>✅ Update database selesai! Sekarang sistem like bisa digunakan tanpa login.</strong></p>";
    echo "<p><a href='index.php'>← Kembali ke Halaman Utama</a></p>";
    
} catch (PDOException $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}
?>