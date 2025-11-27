<?php
require_once 'config/database.php';

echo "<h2>Memperbaiki Password Hash</h2>";

try {
    // Hash password yang benar
    $passwords = [
        'admin@example.com' => 'admin123',
        'guru@example.com' => 'guru123',
        'siswa@example.com' => 'siswa123'
    ];
    
    foreach($passwords as $email => $password) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = ?");
        $stmt->execute([$hashed, $email]);
        echo "✅ Password untuk $email berhasil diperbaiki<br>";
    }
    
    echo "<br><strong>Password berhasil diperbaiki! Silakan coba login kembali.</strong>";
    
} catch(Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>