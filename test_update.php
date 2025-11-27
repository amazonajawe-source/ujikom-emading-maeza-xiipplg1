<?php
require_once 'config/database.php';

// Test direct update
if(isset($_GET['test_id'])) {
    $id = (int)$_GET['test_id'];
    $pdo->exec("UPDATE artikel SET status = 'rejected' WHERE id_artikel = $id");
    echo "Updated artikel ID $id to rejected<br>";
}

// Show all articles
$articles = $pdo->query("SELECT * FROM artikel")->fetchAll();
echo "<h2>All Articles Status:</h2>";
foreach($articles as $article) {
    echo "<p>";
    echo "ID: {$article['id_artikel']} - ";
    echo "Judul: {$article['judul']} - ";
    echo "Status: <strong>{$article['status']}</strong> - ";
    echo "<a href='?test_id={$article['id_artikel']}'>Test Update to Rejected</a>";
    echo "</p>";
}

echo "<p><a href='pages/posts.php'>Back to Posts</a></p>";
?>