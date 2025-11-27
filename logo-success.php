<?php
echo "<h2>🎉 Logo SMK Berhasil Disetup!</h2>";

if(file_exists('logo.png')) {
    echo "<div style='background: #d4edda; padding: 20px; border-radius: 10px; border: 1px solid #c3e6cb; text-align: center;'>";
    echo "<h3>✅ Logo SMK Bakti Nusantara 666 Aktif!</h3>";
    echo "<img src='logo.png' style='width: 120px; height: 120px; object-fit: contain; border-radius: 15px; box-shadow: 0 8px 25px rgba(0,0,0,0.15); margin: 20px 0;'>";
    echo "<p><strong>Status:</strong> Logo berhasil ditambahkan dan siap digunakan</p>";
    echo "<p><strong>Ukuran:</strong> " . round(filesize('logo.png')/1024, 2) . " KB</p>";
    echo "</div>";
} else {
    echo "<div style='background: #f8d7da; padding: 20px; border-radius: 10px; border: 1px solid #f5c6cb;'>";
    echo "<h3>❌ Logo tidak ditemukan</h3>";
    echo "</div>";
}

echo "<div style='background: #e2e3e5; padding: 15px; border-radius: 10px; margin: 20px 0;'>";
echo "<h4>📋 Logo akan muncul di:</h4>";
echo "<ul>";
echo "<li>✅ Halaman Login - Header utama</li>";
echo "<li>✅ Dashboard Admin - Sidebar</li>";
echo "<li>✅ Dashboard Guru - Header</li>";
echo "<li>✅ Dashboard Siswa - Header</li>";
echo "</ul>";
echo "</div>";

echo "<div style='background: #fff3cd; padding: 15px; border-radius: 10px; margin: 20px 0;'>";
echo "<h4>🔄 Cara Melihat Logo:</h4>";
echo "<ol>";
echo "<li>Clear browser cache (Ctrl+Shift+Delete)</li>";
echo "<li>Hard refresh halaman (Ctrl+F5)</li>";
echo "<li>Logo SMK akan menggantikan placeholder</li>";
echo "</ol>";
echo "</div>";

echo "<p style='text-align: center;'>";
echo "<a href='login.php' style='background: #007bff; color: white; padding: 15px 30px; text-decoration: none; border-radius: 8px; margin: 10px; display: inline-block; font-weight: bold;'>🔗 Lihat Halaman Login</a>";
echo "</p>";
?>