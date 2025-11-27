<?php
require_once 'config/database.php';

echo "<h2>Cek Artikel yang Terhapus</h2>";

try {
    // Show all articles in database
    echo "<h3>Semua Artikel di Database:</h3>";
    $stmt = $pdo->query("SELECT id_artikel, judul, status FROM artikel ORDER BY id_artikel DESC");
    $articles = $stmt->fetchAll();
    
    if($articles) {
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr><th>ID</th><th>Judul</th><th>Status</th></tr>";
        foreach($articles as $article) {
            echo "<tr>";
            echo "<td>{$article['id_artikel']}</td>";
            echo "<td>{$article['judul']}</td>";
            echo "<td>{$article['status']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>Tidak ada artikel di database.</p>";
    }
    
    // Show published articles (what appears on homepage)
    echo "<h3>Artikel Published (Tampil di Homepage):</h3>";
    $stmt = $pdo->query("SELECT id_artikel, judul FROM artikel WHERE status = 'published' ORDER BY tanggal DESC");
    $published = $stmt->fetchAll();
    
    if($published) {
        echo "<ul>";
        foreach($published as $article) {
            echo "<li>ID {$article['id_artikel']}: {$article['judul']}</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>Tidak ada artikel published.</p>";
    }
    
    echo "<p><a href='index.php'>← Kembali ke Halaman Utama</a></p>";
    
} catch (PDOException $e) {
    echo "<p>Error: " . $e->getMessage() . "</p>";
}
?>