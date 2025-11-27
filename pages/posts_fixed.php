<?php
session_start();
require_once '../config/database.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit();
}

$message = '';

// Handle POST requests
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int)$_POST['post_id'];
    
    if(isset($_POST['change_status'])) {
        $status = $_POST['new_status'];
        $sql = "UPDATE artikel SET status = ? WHERE id_artikel = ?";
        $stmt = $pdo->prepare($sql);
        if($stmt->execute([$status, $id])) {
            $message = "Status berhasil diubah ke $status";
        }
    }
    
    if(isset($_POST['reject_post'])) {
        $sql = "UPDATE artikel SET status = 'rejected' WHERE id_artikel = ?";
        $stmt = $pdo->prepare($sql);
        if($stmt->execute([$id])) {
            $message = "Artikel berhasil ditolak";
        }
    }
    
    if(isset($_POST['delete_post'])) {
        $sql = "DELETE FROM artikel WHERE id_artikel = ?";
        $stmt = $pdo->prepare($sql);
        if($stmt->execute([$id])) {
            $message = "Artikel berhasil dihapus";
        }
    }
    
    header("Location: posts_fixed.php?msg=" . urlencode($message));
    exit;
}

// Get all posts
$sql = "SELECT * FROM artikel ORDER BY tanggal DESC";
$posts = $pdo->query($sql)->fetchAll();

if(isset($_GET['msg'])) {
    $message = $_GET['msg'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kelola Postingan - Fixed</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .message { padding: 10px; background: #d4edda; color: #155724; margin-bottom: 20px; border-radius: 5px; }
        .post { border: 1px solid #ddd; padding: 15px; margin-bottom: 15px; border-radius: 5px; }
        .status { padding: 5px 10px; border-radius: 15px; font-size: 12px; font-weight: bold; }
        .status.published { background: #d4edda; color: #155724; }
        .status.draft { background: #fff3cd; color: #856404; }
        .status.rejected { background: #f8d7da; color: #721c24; }
        .btn { padding: 8px 12px; margin: 5px; border: none; border-radius: 4px; cursor: pointer; }
        .btn-success { background: #28a745; color: white; }
        .btn-warning { background: #ffc107; color: black; }
        .btn-danger { background: #dc3545; color: white; }
        .filter { margin-bottom: 20px; }
        .filter button { padding: 10px 15px; margin: 5px; border: 1px solid #007bff; background: white; color: #007bff; cursor: pointer; }
        .filter button.active { background: #007bff; color: white; }
    </style>
</head>
<body>
    <h1>Kelola Postingan (Fixed Version)</h1>
    
    <?php if($message): ?>
        <div class="message"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>
    
    <div class="filter">
        <button onclick="filterPosts('all')" class="active">Semua (<?php echo count($posts); ?>)</button>
        <button onclick="filterPosts('published')">Published (<?php echo count(array_filter($posts, fn($p) => $p['status'] == 'published')); ?>)</button>
        <button onclick="filterPosts('draft')">Draft (<?php echo count(array_filter($posts, fn($p) => $p['status'] == 'draft')); ?>)</button>
        <button onclick="filterPosts('rejected')">Rejected (<?php echo count(array_filter($posts, fn($p) => $p['status'] == 'rejected')); ?>)</button>
    </div>
    
    <div id="posts">
        <?php foreach($posts as $post): ?>
        <div class="post" data-status="<?php echo $post['status']; ?>">
            <h3><?php echo htmlspecialchars($post['judul']); ?> (ID: <?php echo $post['id_artikel']; ?>)</h3>
            <p><?php echo htmlspecialchars(substr($post['isi'], 0, 100)); ?>...</p>
            <span class="status <?php echo $post['status']; ?>"><?php echo strtoupper($post['status']); ?></span>
            
            <div style="margin-top: 10px;">
                <?php if($post['status'] == 'draft'): ?>
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="post_id" value="<?php echo $post['id_artikel']; ?>">
                        <input type="hidden" name="new_status" value="published">
                        <input type="hidden" name="change_status" value="1">
                        <button type="submit" class="btn btn-success">Publish</button>
                    </form>
                <?php elseif($post['status'] == 'published'): ?>
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="post_id" value="<?php echo $post['id_artikel']; ?>">
                        <input type="hidden" name="new_status" value="draft">
                        <input type="hidden" name="change_status" value="1">
                        <button type="submit" class="btn btn-warning">Draft</button>
                    </form>
                <?php endif; ?>
                
                <?php if($post['status'] != 'rejected'): ?>
                    <form method="POST" style="display: inline;" onsubmit="return confirm('Tolak artikel ini?')">
                        <input type="hidden" name="post_id" value="<?php echo $post['id_artikel']; ?>">
                        <input type="hidden" name="reject_post" value="1">
                        <button type="submit" class="btn btn-danger">Tolak</button>
                    </form>
                <?php endif; ?>
                
                <form method="POST" style="display: inline;" onsubmit="return confirm('Hapus artikel ini?')">
                    <input type="hidden" name="post_id" value="<?php echo $post['id_artikel']; ?>">
                    <input type="hidden" name="delete_post" value="1">
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <script>
        function filterPosts(status) {
            const posts = document.querySelectorAll('.post');
            const buttons = document.querySelectorAll('.filter button');
            
            buttons.forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
            
            posts.forEach(post => {
                if(status === 'all' || post.dataset.status === status) {
                    post.style.display = 'block';
                } else {
                    post.style.display = 'none';
                }
            });
        }
    </script>
    
    <p><a href="posts.php">Back to Original Posts Page</a></p>
</body>
</html>