<?php
require_once 'config/database.php';

echo "<h2>Memperbaiki Database</h2>";

try {
    // Cek struktur tabel users
    $stmt = $pdo->query("DESCRIBE users");
    $columns = $stmt->fetchAll();
    
    echo "<h3>Struktur Tabel Users:</h3>";
    foreach($columns as $col) {
        echo "- {$col['Field']} ({$col['Type']})<br>";
    }
    
    // Hapus dan buat ulang data users dengan password yang benar
    echo "<h3>Memperbaiki Data Users:</h3>";
    
    $pdo->exec("DELETE FROM users");
    
    $users = [
        ['Administrator', 'admin@example.com', 'ADM001', null, 'admin123', 'admin'],
        ['Budi Santoso', 'guru@example.com', '196501011990031001', null, 'guru123', 'guru'],
        ['Ahmad Rizki', 'siswa@example.com', '2024001', 'XII-A', 'siswa123', 'siswa']
    ];
    
    $stmt = $pdo->prepare("INSERT INTO users (username, email, nip_nis, kelas, password, role) VALUES (?, ?, ?, ?, ?, ?)");
    
    foreach($users as $user) {
        $hashedPassword = password_hash($user[4], PASSWORD_DEFAULT);
        $stmt->execute([$user[0], $user[1], $user[2], $user[3], $hashedPassword, $user[5]]);
        echo "✅ User {$user[1]} berhasil ditambahkan<br>";
    }
    
    echo "<br><strong>✅ Database berhasil diperbaiki!</strong>";
    
} catch(Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>