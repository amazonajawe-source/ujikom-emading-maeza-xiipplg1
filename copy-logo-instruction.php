<?php
echo "<h2>📋 Instruksi Copy Logo SMK</h2>";

echo "<div style='background: #d4edda; padding: 20px; border-radius: 10px; border: 1px solid #c3e6cb; margin: 20px 0;'>";
echo "<h3>✅ Logo Telah Diupdate di Semua File!</h3>";
echo "<p>Semua file sudah diupdate untuk menggunakan <code>logo.png</code></p>";
echo "</div>";

echo "<div style='background: #fff3cd; padding: 20px; border-radius: 10px; border: 1px solid #ffeaa7; margin: 20px 0;'>";
echo "<h3>🚨 Yang Perlu Anda Lakukan:</h3>";
echo "<ol>";
echo "<li><strong>Copy file logo.png</strong> ke folder utama:</li>";
echo "<code style='background: #f8f9fa; padding: 10px; display: block; border-radius: 5px; margin: 10px 0;'>";
echo "c:\\xampp\\htdocs\\MAEZA UJIKOM\\logo.png";
echo "</code>";
echo "<li><strong>Pastikan nama file persis:</strong> <code>logo.png</code></li>";
echo "<li><strong>Refresh halaman login</strong> untuk melihat logo baru</li>";
echo "</ol>";
echo "</div>";

// Cek apakah logo sudah ada
if(file_exists('logo.png')) {
    echo "<div style='background: #d4edda; padding: 15px; border-radius: 5px; border: 1px solid #c3e6cb;'>";
    echo "✅ <strong>Logo ditemukan!</strong> Logo SMK sudah tersedia.";
    echo "<br><img src='logo.png' style='width: 80px; height: 80px; object-fit: contain; margin: 10px 0; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);'>";
    echo "</div>";
} else {
    echo "<div style='background: #f8d7da; padding: 15px; border-radius: 5px; border: 1px solid #f5c6cb;'>";
    echo "❌ <strong>Logo belum ditemukan!</strong> Copy file logo.png ke folder utama.";
    echo "</div>";
}

echo "<div style='background: #e2e3e5; padding: 15px; border-radius: 10px; margin: 20px 0;'>";
echo "<h4>📝 Perubahan yang Sudah Dibuat:</h4>";
echo "<ul>";
echo "<li>✅ Login page: Logo + judul 'SMK Menengah Kejuruan'</li>";
echo "<li>✅ Admin dashboard: Logo di sidebar</li>";
echo "<li>✅ Guru dashboard: Logo di header</li>";
echo "<li>✅ Siswa dashboard: Logo di header</li>";
echo "<li>✅ Nama sekolah: 'BAKTI NUSANTARA 666'</li>";
echo "</ul>";
echo "</div>";

echo "<p><a href='login.php' style='background: #007bff; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; margin: 10px 5px; display: inline-block;'>🔗 Test Login Page</a></p>";
?>