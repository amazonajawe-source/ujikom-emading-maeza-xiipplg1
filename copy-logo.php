<?php
echo "<h2>📋 Instruksi Copy Logo</h2>";

echo "<div style='background: #fff3cd; padding: 20px; border-radius: 10px; border: 1px solid #ffeaa7; margin: 20px 0;'>";
echo "<h3>🚨 Logo Tidak Terbaca Karena:</h3>";
echo "<ol>";
echo "<li><strong>File logo belum dicopy ke folder yang benar</strong></li>";
echo "<li><strong>Nama file harus persis sama</strong></li>";
echo "<li><strong>Path harus sesuai</strong></li>";
echo "</ol>";
echo "</div>";

echo "<div style='background: #d4edda; padding: 20px; border-radius: 10px; border: 1px solid #c3e6cb;'>";
echo "<h3>✅ Cara Memperbaiki:</h3>";

echo "<h4>📁 Langkah 1: Copy File Logo</h4>";
echo "<p>Copy file <code>baknusniboss (1).jpg</code> ke:</p>";
echo "<code style='background: #f8f9fa; padding: 10px; display: block; border-radius: 5px;'>";
echo "c:\\xampp\\htdocs\\MAEZA UJIKOM\\images\\logo.jpg";
echo "</code>";

echo "<h4>🔄 Langkah 2: Rename File</h4>";
echo "<p>Ubah nama file dari <code>baknusniboss (1).jpg</code> menjadi <code>logo.jpg</code></p>";

echo "<h4>🌐 Langkah 3: Test</h4>";
echo "<p>Refresh halaman login untuk melihat logo</p>";
echo "</div>";

echo "<div style='background: #f8d7da; padding: 20px; border-radius: 10px; border: 1px solid #f5c6cb; margin: 20px 0;'>";
echo "<h3>🔧 Alternatif Mudah:</h3>";
echo "<p>Jika masih bermasalah, copy file logo dengan nama apapun ke folder <code>images/</code>, lalu edit file ini:</p>";
echo "<code>login.php</code> baris 75, ganti <code>images/logo.jpg</code> dengan nama file yang sesuai.";
echo "</div>";

// Cek apakah file logo ada
$logoPath = 'images/logo.jpg';
if(file_exists($logoPath)) {
    echo "<div style='background: #d1ecf1; padding: 15px; border-radius: 5px; border: 1px solid #bee5eb;'>";
    echo "✅ <strong>Logo ditemukan!</strong> File logo sudah ada di: $logoPath";
    echo "</div>";
} else {
    echo "<div style='background: #f8d7da; padding: 15px; border-radius: 5px; border: 1px solid #f5c6cb;'>";
    echo "❌ <strong>Logo tidak ditemukan!</strong> File logo belum ada di: $logoPath";
    echo "</div>";
}

echo "<br><p><a href='login.php' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>🔗 Test Login Page</a></p>";
?>