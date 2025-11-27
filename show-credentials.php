<?php
require_once 'config/database.php';

echo "<h2>📋 Kredensial Login E-Mading</h2>";

try {
    // Ambil semua user dari database
    $stmt = $pdo->query("SELECT username, email, role FROM users ORDER BY role");
    $users = $stmt->fetchAll();
    
    echo "<table border='1' style='border-collapse: collapse; width: 100%; margin: 20px 0;'>";
    echo "<tr style='background: #f0f0f0;'>";
    echo "<th style='padding: 10px;'>Role</th>";
    echo "<th style='padding: 10px;'>Nama</th>";
    echo "<th style='padding: 10px;'>Email</th>";
    echo "<th style='padding: 10px;'>Password</th>";
    echo "</tr>";
    
    foreach($users as $user) {
        $roleColor = '';
        $password = '';
        
        switch($user['role']) {
            case 'admin':
                $roleColor = 'color: #e74c3c; font-weight: bold;';
                $password = 'admin123';
                break;
            case 'guru':
                $roleColor = 'color: #27ae60; font-weight: bold;';
                $password = 'guru123';
                break;
            case 'siswa':
                $roleColor = 'color: #3498db; font-weight: bold;';
                $password = 'siswa123';
                break;
        }
        
        echo "<tr>";
        echo "<td style='padding: 10px; $roleColor'>" . strtoupper($user['role']) . "</td>";
        echo "<td style='padding: 10px;'>" . htmlspecialchars($user['username']) . "</td>";
        echo "<td style='padding: 10px; font-family: monospace;'>" . htmlspecialchars($user['email']) . "</td>";
        echo "<td style='padding: 10px; font-family: monospace; background: #ffffcc;'><strong>$password</strong></td>";
        echo "</tr>";
    }
    
    echo "</table>";
    
    echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
    echo "<h3>🔑 Cara Login:</h3>";
    echo "<ol>";
    echo "<li>Pilih <strong>Role</strong> (Admin/Guru/Siswa)</li>";
    echo "<li>Masukkan <strong>Email</strong> sesuai tabel di atas</li>";
    echo "<li>Masukkan <strong>Password</strong> sesuai tabel di atas</li>";
    echo "<li>Klik <strong>Masuk</strong></li>";
    echo "</ol>";
    echo "</div>";
    
    echo "<p><a href='login.php' style='background: #3498db; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>🔗 Login Sekarang</a></p>";
    
} catch(Exception $e) {
    echo "❌ Error: " . $e->getMessage();
    echo "<br><br>Pastikan database sudah dibuat dengan menjalankan: <a href='create-database.php'>create-database.php</a>";
}
?>