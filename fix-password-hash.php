<?php
require_once 'config/database.php';

echo "<h2>🔧 Memperbaiki Password Hash</h2>";

try {
    // Hapus semua user lama
    $pdo->exec("DELETE FROM users");
    echo "✅ Data user lama dihapus<br>";
    
    // Buat password hash yang benar
    $users = [
        ['Administrator', 'admin@example.com', 'ADM001', null, 'admin123', 'admin'],
        ['Budi Santoso', 'guru@example.com', '196501011990031001', null, 'guru123', 'guru'],
        ['Ahmad Rizki', 'siswa@example.com', '2024001', 'XII-A', 'siswa123', 'siswa']
    ];
    
    $stmt = $pdo->prepare("INSERT INTO users (username, email, nip_nis, kelas, password, role) VALUES (?, ?, ?, ?, ?, ?)");
    
    foreach($users as $user) {
        $hashedPassword = password_hash($user[4], PASSWORD_DEFAULT);
        $stmt->execute([$user[0], $user[1], $user[2], $user[3], $hashedPassword, $user[5]]);
        echo "✅ User {$user[1]} dengan password '{$user[4]}' berhasil dibuat<br>";
    }
    
    echo "<br><h3>🎉 Password berhasil diperbaiki!</h3>";
    echo "<p><strong>Kredensial Login:</strong></p>";
    echo "<ul>";
    echo "<li><strong>Admin:</strong> admin@example.com / admin123</li>";
    echo "<li><strong>Guru:</strong> guru@example.com / guru123</li>";
    echo "<li><strong>Siswa:</strong> siswa@example.com / siswa123</li>";
    echo "</ul>";
    
    echo "<p><a href='login.php' style='background: #27ae60; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>🔗 Coba Login Sekarang</a></p>";
    
} catch(Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>