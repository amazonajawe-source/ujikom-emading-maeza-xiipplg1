<?php
// Script untuk memperbaiki password di database
require_once 'config/database.php';

try {
    // Hash password yang benar
    $admin_hash = password_hash('admin123', PASSWORD_DEFAULT);
    $guru_hash = password_hash('guru123', PASSWORD_DEFAULT);
    $siswa_hash = password_hash('siswa123', PASSWORD_DEFAULT);
    
    // Update password admin
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = 'admin@example.com'");
    $stmt->execute([$admin_hash]);
    
    // Update password guru
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = 'guru@example.com'");
    $stmt->execute([$guru_hash]);
    
    // Update password siswa
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = 'siswa@example.com'");
    $stmt->execute([$siswa_hash]);
    
    echo "Password berhasil diperbaiki!<br>";
    echo "Admin: admin@example.com / admin123<br>";
    echo "Guru: guru@example.com / guru123<br>";
    echo "Siswa: siswa@example.com / siswa123<br>";
    
} catch(Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>