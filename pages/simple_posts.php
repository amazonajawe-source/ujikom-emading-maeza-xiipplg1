<?php
session_start();
require_once '../config/database.php';

// Handle form submissions
if($_POST) {
    $id = $_POST['id'];
    $action = $_POST['action'];
    
    if($action == 'publish') {
        $pdo->exec("UPDATE artikel SET status = 'published' WHERE id_artikel = $id");
        echo "<script>alert('Artikel dipublish!'); location.reload();</script>";
    }
    elseif($action == 'draft') {
        $pdo->exec("UPDATE artikel SET status = 'draft' WHERE id_artikel = $id");
        echo "<script>alert('Artikel dijadikan draft!'); location.reload();</script>";
    }
    elseif($action == 'reject') {
        $pdo->exec("UPDATE artikel SET status = 'rejected' WHERE id_artikel = $id");
        echo "<script>alert('Artikel ditolak!'); location.reload();</script>";
    }
    elseif($action == 'delete') {
        $pdo->exec("DELETE FROM artikel WHERE id_artikel = $id");
        echo "<script>alert('Artikel dihapus!'); location.reload();</script>";
    }
}

// Get articles
$articles = $pdo->query("SELECT * FROM artikel ORDER BY id_artikel DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Simple Posts Management</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .article { border: 1px solid #ddd; padding: 15px; margin: 10px 0; }
        .status { padding: 5px 10px; border-radius: 15px; font-weight: bold; }
        .published { background: #d4edda; color: #155724; }
        .draft { background: #fff3cd; color: #856404; }
        .rejected { background: #f8d7da; color: #721c24; }
        button { padding: 8px 12px; margin: 2px; border: none; border-radius: 4px; cursor: pointer; }
        .btn-success { background: #28a745; color: white; }
        .btn-warning { background: #ffc107; }
        .btn-danger { background: #dc3545; color: white; }
        .filter { margin: 20px 0; }
        .filter button { padding: 10px 15px; margin: 5px; }
    </style>
</head>
<body>
    <h1>Simple Posts Management</h1>
    
    <div class="filter">
        <button onclick="showAll()">All (<?php echo count($articles); ?>)</button>
        <button onclick="showStatus('published')">Published (<?php echo count(array_filter($articles, fn($a) => $a['status'] == 'published')); ?>)</button>
        <button onclick="showStatus('draft')">Draft (<?php echo count(array_filter($articles, fn($a) => $a['status'] == 'draft')); ?>)</button>
        <button onclick="showStatus('rejected')">Rejected (<?php echo count(array_filter($articles, fn($a) => $a['status'] == 'rejected')); ?>)</button>
    </div>
    
    <?php foreach($articles as $article): ?>
    <div class="article" data-status="<?php echo $article['status']; ?>">
        <h3><?php echo $article['judul']; ?> (ID: <?php echo $article['id_artikel']; ?>)</h3>
        <p><?php echo substr($article['isi'], 0, 100); ?>...</p>
        <span class="status <?php echo $article['status']; ?>"><?php echo strtoupper($article['status']); ?></span>
        
        <div style="margin-top: 10px;">
            <?php if($article['status'] != 'published'): ?>
            <form method="POST" style="display: inline;">
                <input type="hidden" name="id" value="<?php echo $article['id_artikel']; ?>">
                <input type="hidden" name="action" value="publish">
                <button type="submit" class="btn-success">Publish</button>
            </form>
            <?php endif; ?>
            
            <?php if($article['status'] != 'draft'): ?>
            <form method="POST" style="display: inline;">
                <input type="hidden" name="id" value="<?php echo $article['id_artikel']; ?>">
                <input type="hidden" name="action" value="draft">
                <button type="submit" class="btn-warning">Draft</button>
            </form>
            <?php endif; ?>
            
            <?php if($article['status'] != 'rejected'): ?>
            <form method="POST" style="display: inline;">
                <input type="hidden" name="id" value="<?php echo $article['id_artikel']; ?>">
                <input type="hidden" name="action" value="reject">
                <button type="submit" class="btn-danger">Reject</button>
            </form>
            <?php endif; ?>
            
            <form method="POST" style="display: inline;" onsubmit="return confirm('Delete this article?')">
                <input type="hidden" name="id" value="<?php echo $article['id_artikel']; ?>">
                <input type="hidden" name="action" value="delete">
                <button type="submit" class="btn-danger">Delete</button>
            </form>
        </div>
    </div>
    <?php endforeach; ?>
    
    <script>
        function showAll() {
            document.querySelectorAll('.article').forEach(el => el.style.display = 'block');
        }
        function showStatus(status) {
            document.querySelectorAll('.article').forEach(el => {
                el.style.display = el.dataset.status === status ? 'block' : 'none';
            });
        }
    </script>
    
    <p><a href="../fix_database.php">Fix Database</a> | <a href="posts.php">Original Posts</a></p>
</body>
</html>