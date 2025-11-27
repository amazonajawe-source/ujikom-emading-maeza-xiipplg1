<?php
echo "<h2>🔄 Cara Mengganti Logo dengan Logo Asli Anda</h2>";

echo "<div style='background: #fff3cd; padding: 20px; border-radius: 10px; border: 1px solid #ffeaa7; margin: 20px 0;'>";
echo "<h3>📋 Langkah-langkah:</h3>";

echo "<h4>1️⃣ Simpan Logo Anda</h4>";
echo "<p>Simpan file <code>baknusniboss (1).jpg</code> ke folder:</p>";
echo "<code style='background: #f8f9fa; padding: 10px; display: block; border-radius: 5px; margin: 10px 0;'>";
echo "c:\\xampp\\htdocs\\MAEZA UJIKOM\\images\\logo.jpg";
echo "</code>";
echo "<p><strong>Penting:</strong> Rename file menjadi <code>logo.jpg</code> (tanpa spasi dan tanda kurung)</p>";

echo "<h4>2️⃣ Atau Upload Via Browser</h4>";
echo "<form method='POST' enctype='multipart/form-data' style='margin: 15px 0;'>";
echo "<input type='file' name='logo' accept='image/*' style='margin: 10px 0;'>";
echo "<button type='submit' name='upload' style='background: #28a745; color: white; padding: 8px 15px; border: none; border-radius: 5px; cursor: pointer;'>Upload Logo</button>";
echo "</form>";

if(isset($_POST['upload']) && isset($_FILES['logo'])) {
    $uploadDir = 'images/';
    $uploadFile = $uploadDir . 'logo.jpg';
    
    if(move_uploaded_file($_FILES['logo']['tmp_name'], $uploadFile)) {
        echo "<div style='background: #d4edda; padding: 10px; border-radius: 5px; color: #155724;'>";
        echo "✅ Logo berhasil diupload! Refresh halaman login untuk melihat perubahan.";
        echo "</div>";
    } else {
        echo "<div style='background: #f8d7da; padding: 10px; border-radius: 5px; color: #721c24;'>";
        echo "❌ Gagal upload logo. Pastikan folder images/ dapat ditulis.";
        echo "</div>";
    }
}

echo "<h4>3️⃣ Cek Status Logo</h4>";
$logoPath = 'images/logo.jpg';
$logoSvgPath = 'images/logo.svg';

if(file_exists($logoPath)) {
    echo "<div style='background: #d4edda; padding: 10px; border-radius: 5px; color: #155724; margin: 10px 0;'>";
    echo "✅ <strong>Logo JPG ditemukan!</strong> Logo custom Anda sudah aktif.";
    echo "<br><img src='$logoPath' style='width: 60px; height: 60px; object-fit: contain; margin: 10px 0; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);'>";
    echo "</div>";
} elseif(file_exists($logoSvgPath)) {
    echo "<div style='background: #d1ecf1; padding: 10px; border-radius: 5px; color: #0c5460; margin: 10px 0;'>";
    echo "ℹ️ <strong>Logo SVG placeholder aktif.</strong> Upload logo JPG Anda untuk mengganti.";
    echo "<br><img src='$logoSvgPath' style='width: 60px; height: 60px; object-fit: contain; margin: 10px 0;'>";
    echo "</div>";
} else {
    echo "<div style='background: #f8d7da; padding: 10px; border-radius: 5px; color: #721c24; margin: 10px 0;'>";
    echo "❌ <strong>Tidak ada logo ditemukan.</strong> Upload logo Anda sekarang.";
    echo "</div>";
}

echo "</div>";

echo "<div style='background: #e2e3e5; padding: 15px; border-radius: 10px; margin: 20px 0;'>";
echo "<h4>💡 Tips:</h4>";
echo "<ul>";
echo "<li>Format yang didukung: JPG, PNG, SVG</li>";
echo "<li>Ukuran optimal: 200x200px atau persegi</li>";
echo "<li>File akan otomatis diresize di halaman</li>";
echo "<li>Nama file harus <code>logo.jpg</code></li>";
echo "</ul>";
echo "</div>";

echo "<p><a href='login.php' style='background: #007bff; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; margin: 10px 5px; display: inline-block;'>🔗 Lihat Halaman Login</a>";
echo "<a href='copy-logo.php' style='background: #6c757d; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; margin: 10px 5px; display: inline-block;'>📋 Instruksi Detail</a></p>";
?>