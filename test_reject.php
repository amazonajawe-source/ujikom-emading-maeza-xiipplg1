<?php
require_once 'config/database.php';

if(isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $pdo->exec("UPDATE artikel SET status = 'rejected' WHERE id_artikel = $id");
    echo "Artikel ID $id berhasil ditolak!<br>";
    echo "<a href='pages/posts.php'>Kembali ke Posts</a>";
    exit;
}

// Show all articles for testing
$articles = $pdo->query("SELECT * FROM artikel")->fetchAll();
echo "<h2>Test Reject Article</h2>";
foreach($articles as $article) {
    echo "<p>";
    echo "ID: {$article['id_artikel']} - ";
    echo "{$article['judul']} - ";
    echo "Status: <strong>{$article['status']}</strong> - ";
    echo "<a href='?id={$article['id_artikel']}' style='color: red;'>TOLAK</a>";
    echo "</p>";
}
echo "<p><a href='pages/posts.php'>Ke Posts Page</a></p>";
?>