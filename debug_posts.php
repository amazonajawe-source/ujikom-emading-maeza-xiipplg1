<?php
require_once 'config/database.php';

echo "<h2>Debug Posts Database</h2>";

try {
    // Show all articles with their status
    $articles = $pdo->query("SELECT * FROM artikel ORDER BY id_artikel")->fetchAll();
    
    echo "<h3>All Articles in Database:</h3>";
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>ID</th><th>Judul</th><th>Status</th><th>Tanggal</th><th>Actions</th></tr>";
    
    foreach($articles as $article) {
        echo "<tr>";
        echo "<td>{$article['id_artikel']}</td>";
        echo "<td>" . htmlspecialchars($article['judul']) . "</td>";
        echo "<td><strong>{$article['status']}</strong></td>";
        echo "<td>{$article['tanggal']}</td>";
        echo "<td>";
        echo "<a href='?test_reject={$article['id_artikel']}' style='color: red;'>Test Reject</a> | ";
        echo "<a href='?test_publish={$article['id_artikel']}' style='color: green;'>Test Publish</a>";
        echo "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Count by status
    $counts = $pdo->query("SELECT status, COUNT(*) as count FROM artikel GROUP BY status")->fetchAll();
    echo "<h3>Count by Status:</h3>";
    foreach($counts as $count) {
        echo "<p><strong>{$count['status']}</strong>: {$count['count']} articles</p>";
    }
    
    // Test reject action
    if(isset($_GET['test_reject'])) {
        $id = (int)$_GET['test_reject'];
        $result = $pdo->exec("UPDATE artikel SET status = 'rejected' WHERE id_artikel = $id");
        echo "<div style='background: yellow; padding: 10px; margin: 10px 0;'>";
        echo "Test Reject ID $id: " . ($result > 0 ? "SUCCESS ($result rows affected)" : "FAILED (0 rows affected)");
        echo "</div>";
        echo "<script>setTimeout(() => window.location.href = 'debug_posts.php', 1000);</script>";
    }
    
    // Test publish action
    if(isset($_GET['test_publish'])) {
        $id = (int)$_GET['test_publish'];
        $result = $pdo->exec("UPDATE artikel SET status = 'published' WHERE id_artikel = $id");
        echo "<div style='background: lightgreen; padding: 10px; margin: 10px 0;'>";
        echo "Test Publish ID $id: " . ($result > 0 ? "SUCCESS ($result rows affected)" : "FAILED (0 rows affected)");
        echo "</div>";
        echo "<script>setTimeout(() => window.location.href = 'debug_posts.php', 1000);</script>";
    }
    
} catch(Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}

echo "<p><a href='pages/posts.php'>Back to Posts</a></p>";
?>