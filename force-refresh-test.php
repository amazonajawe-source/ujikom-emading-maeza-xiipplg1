<?php
// Clear all possible caches
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

require_once 'config/database.php';

echo "<h2>Test Force Refresh After Delete</h2>";

// Show current articles
echo "<h3>Artikel Saat Ini:</h3>";
try {
    $stmt = $pdo->query("SELECT id_artikel, judul, status FROM artikel WHERE status = 'published' ORDER BY tanggal DESC");
    $articles = $stmt->fetchAll();
    
    if($articles) {
        foreach($articles as $article) {
            echo "<div style='border: 1px solid #ccc; padding: 10px; margin: 5px;'>";
            echo "<strong>ID {$article['id_artikel']}</strong>: {$article['judul']} ";
            echo "<button onclick=\"testDelete({$article['id_artikel']}, '{$article['judul']}')\">Delete</button>";
            echo "</div>";
        }
    } else {
        echo "<p>Tidak ada artikel published.</p>";
    }
} catch(PDOException $e) {
    echo "<p>Error: " . $e->getMessage() . "</p>";
}
?>

<script>
function testDelete(id, title) {
    if(confirm('Delete artikel: ' + title + '?')) {
        // Direct redirect to delete
        window.location.href = 'pages/delete_artikel_simple.php?id=' + id;
    }
}

// Force refresh every 5 seconds to check for changes
setInterval(function() {
    console.log('Auto refresh check...');
}, 5000);
</script>

<p><a href="index.php">← Kembali ke Halaman Utama</a></p>