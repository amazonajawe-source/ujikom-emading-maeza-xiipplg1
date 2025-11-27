<?php
echo "<h2>Mengubah Warna dari Ungu ke Biru Muda</h2>";

$cssFiles = [
    'css/emading.css',
    'css/admin-style.css', 
    'css/guru-dashboard.css',
    'css/siswa-dashboard.css',
    'css/user-dashboard.css',
    'css/home-style.css',
    'css/style.css',
    'css/main-login.css',
    'css/multiuser-login.css',
    'css/admin-login.css',
    'css/user-login.css'
];

$colorMappings = [
    '#5DADE2' => '#5DADE2',  // Purple to Light Blue
    '#3498DB' => '#3498DB',  // Dark Purple to Medium Blue
    '#3498DB' => '#3498DB',  // Purple variant to Medium Blue
    'rgba(93, 173, 226' => 'rgba(93, 173, 226',  // Purple rgba to Blue rgba
    'rgba(52, 152, 219' => 'rgba(52, 152, 219'    // Dark Purple rgba to Blue rgba
];

foreach ($cssFiles as $file) {
    if (file_exists($file)) {
        echo "<p>Processing: $file</p>";
        
        $content = file_get_contents($file);
        $originalContent = $content;
        
        foreach ($colorMappings as $oldColor => $newColor) {
            $content = str_replace($oldColor, $newColor, $content);
        }
        
        if ($content !== $originalContent) {
            file_put_contents($file, $content);
            echo "<p>✅ Updated colors in $file</p>";
        } else {
            echo "<p>⚪ No purple colors found in $file</p>";
        }
    } else {
        echo "<p>⚠️ File not found: $file</p>";
    }
}

echo "<hr>";
echo "<h3>✅ Semua warna ungu telah diubah menjadi biru muda!</h3>";
echo "<p>Warna yang diubah:</p>";
echo "<ul>";
echo "<li>#5DADE2 → #5DADE2 (Ungu ke Biru Muda)</li>";
echo "<li>#3498DB → #3498DB (Ungu Gelap ke Biru Sedang)</li>";
echo "<li>#3498DB → #3498DB (Varian Ungu ke Biru Sedang)</li>";
echo "</ul>";
echo "<p><a href='index.php'>🔗 Lihat Hasil di Halaman Utama</a></p>";
echo "<p><a href='pages/admin.php'>🔗 Lihat Dashboard Admin</a></p>";
?>