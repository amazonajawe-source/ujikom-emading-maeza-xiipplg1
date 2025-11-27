<?php
require_once 'config/database.php';

echo "<h2>Fix Database Final</h2>";

try {
    // Add status column if not exists
    $pdo->exec("ALTER TABLE artikel ADD COLUMN status VARCHAR(20) DEFAULT 'draft'");
    echo "✅ Added status column<br>";
} catch(Exception $e) {
    echo "Status column already exists<br>";
}

try {
    // Update all empty status to draft
    $pdo->exec("UPDATE artikel SET status = 'draft' WHERE status IS NULL OR status = ''");
    echo "✅ Updated empty status to draft<br>";
} catch(Exception $e) {
    echo "Error updating status: " . $e->getMessage() . "<br>";
}

// Test reject
if(isset($_GET['test_reject'])) {
    $id = (int)$_GET['test_reject'];
    $pdo->exec("UPDATE artikel SET status = 'rejected' WHERE id_artikel = $id");
    echo "✅ Test rejected artikel ID $id<br>";
}

// Show all articles
$articles = $pdo->query("SELECT * FROM artikel")->fetchAll();
echo "<h3>All Articles:</h3>";
foreach($articles as $article) {
    $status = $article['status'] ?? 'NULL';
    echo "<p>";
    echo "ID: {$article['id_artikel']} - ";
    echo "Status: <strong>$status</strong> - ";
    echo "Judul: {$article['judul']} - ";
    echo "<a href='?test_reject={$article['id_artikel']}'>TEST REJECT</a>";
    echo "</p>";
}

echo "<p><a href='pages/posts.php'>Back to Posts</a></p>";
?>