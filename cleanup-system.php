<?php
echo "<h2>🧹 Cleanup Sistem E-Mading</h2>";

$files_to_remove = [
    'show-credentials.php',
    'fix-passwords.php', 
    'fix-password-hash.php',
    'fix-database.php',
    'test-db.php',
    'test-connection.php',
    'ganti-logo.php',
    'copy-logo.php',
    'fix-logo-final.php',
    'force-refresh.php',
    'test-logo.php',
    'logo-success.php',
    'copy-logo-instruction.php'
];

echo "<div style='background: #fff3cd; padding: 15px; border-radius: 8px; margin: 20px 0;'>";
echo "<h3>⚠️ File yang akan dihapus:</h3>";
echo "<ul>";
foreach($files_to_remove as $file) {
    if(file_exists($file)) {
        echo "<li>✅ $file (ada)</li>";
    } else {
        echo "<li>❌ $file (tidak ada)</li>";
    }
}
echo "</ul>";
echo "</div>";

if(isset($_POST['cleanup'])) {
    $removed = 0;
    foreach($files_to_remove as $file) {
        if(file_exists($file)) {
            if(unlink($file)) {
                $removed++;
            }
        }
    }
    
    echo "<div style='background: #d4edda; padding: 15px; border-radius: 8px; margin: 20px 0;'>";
    echo "<h3>✅ Cleanup Selesai!</h3>";
    echo "<p>$removed file berhasil dihapus</p>";
    echo "</div>";
}

echo "<div style='background: #d1ecf1; padding: 15px; border-radius: 8px; margin: 20px 0;'>";
echo "<h3>🔧 Perbaikan yang Telah Dilakukan:</h3>";
echo "<ul>";
echo "<li>✅ Menambahkan CSRF protection</li>";
echo "<li>✅ Input sanitization dengan htmlspecialchars</li>";
echo "<li>✅ Error logging yang proper</li>";
echo "<li>✅ Secure session management</li>";
echo "<li>✅ Database connection dengan error handling</li>";
echo "<li>✅ Security headers via .htaccess</li>";
echo "<li>✅ Secure redirect functions</li>";
echo "</ul>";
echo "</div>";

echo "<form method='POST'>";
echo "<button type='submit' name='cleanup' style='background: #dc3545; color: white; padding: 12px 25px; border: none; border-radius: 5px; cursor: pointer; margin: 10px 0;'>🗑️ Hapus File Testing</button>";
echo "</form>";

echo "<p><a href='login.php' style='background: #28a745; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px;'>🔗 Test Sistem</a></p>";
?>