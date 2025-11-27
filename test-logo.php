<?php
echo "<h2>🔍 Test Logo Status</h2>";

if(file_exists('logo.png')) {
    echo "<div style='background: #d4edda; padding: 20px; border-radius: 10px; border: 1px solid #c3e6cb;'>";
    echo "<h3>✅ Logo Berhasil Ditambahkan!</h3>";
    echo "<p>File logo.png sudah tersedia di folder utama</p>";
    echo "<img src='logo.png' style='width: 100px; height: 100px; object-fit: contain; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin: 15px 0;'>";
    echo "<p><strong>Ukuran file:</strong> " . round(filesize('logo.png')/1024, 2) . " KB</p>";
    echo "</div>";
    
    echo "<div style='background: #d1ecf1; padding: 15px; border-radius: 10px; margin: 20px 0;'>";
    echo "<h4>📋 Langkah Selanjutnya:</h4>";
    echo "<ol>";
    echo "<li>Clear browser cache (Ctrl+Shift+Delete)</li>";
    echo "<li>Refresh halaman login dengan Ctrl+F5</li>";
    echo "<li>Logo SMK Bakti Nusantara 666 akan muncul</li>";
    echo "</ol>";
    echo "</div>";
} else {
    echo "<div style='background: #f8d7da; padding: 20px; border-radius: 10px; border: 1px solid #f5c6cb;'>";
    echo "<h3>❌ Logo Belum Ditemukan</h3>";
    echo "<p>File logo.png belum ada di folder utama</p>";
    echo "</div>";
}

echo "<p><a href='login.php' style='background: #28a745; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; margin: 10px 5px; display: inline-block;'>🔗 Test Login Page</a>";
echo "<a href='fix-logo-final.php' style='background: #6c757d; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; margin: 10px 5px; display: inline-block;'>📋 Instruksi Logo</a></p>";
?>