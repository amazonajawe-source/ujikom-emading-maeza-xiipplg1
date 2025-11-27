<?php
session_start();
require_once '../config/database.php';

// Create table if not exists
$pdo->exec("CREATE TABLE IF NOT EXISTS artikel (
    id_artikel INT PRIMARY KEY AUTO_INCREMENT,
    judul VARCHAR(255) NOT NULL,
    isi TEXT NOT NULL,
    status ENUM('draft', 'published', 'rejected') DEFAULT 'draft',
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Insert sample data if empty
$count = $pdo->query("SELECT COUNT(*) FROM artikel")->fetchColumn();
if($count == 0) {
    $pdo->exec("INSERT INTO artikel (judul, isi, status) VALUES 
        ('Artikel Published', 'Ini artikel yang sudah published', 'published'),
        ('Artikel Draft', 'Ini artikel draft', 'draft'),
        ('Artikel Rejected', 'Ini artikel yang ditolak', 'rejected')");
}

// Handle button clicks
if(isset($_GET['action'])) {
    $id = $_GET['id'];
    $action = $_GET['action'];
    
    if($action == 'publish') {
        $pdo->exec("UPDATE artikel SET status = 'published' WHERE id_artikel = $id");
    }
    elseif($action == 'draft') {
        $pdo->exec("UPDATE artikel SET status = 'draft' WHERE id_artikel = $id");
    }
    elseif($action == 'reject') {
        $pdo->exec("UPDATE artikel SET status = 'rejected' WHERE id_artikel = $id");
    }
    elseif($action == 'delete') {
        $pdo->exec("DELETE FROM artikel WHERE id_artikel = $id");
    }
    
    header("Location: posts_working.php");
    exit;
}

// Get articles
$articles = $pdo->query("SELECT * FROM artikel ORDER BY id_artikel DESC")->fetchAll();
$published = array_filter($articles, fn($a) => $a['status'] == 'published');
$draft = array_filter($articles, fn($a) => $a['status'] == 'draft');
$rejected = array_filter($articles, fn($a) => $a['status'] == 'rejected');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Posts Management - Working Version</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; }
        .header { background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; }
        .filters { display: flex; gap: 10px; margin-bottom: 20px; }
        .filter-btn { padding: 10px 20px; border: none; border-radius: 25px; cursor: pointer; background: white; color: #667eea; border: 2px solid #667eea; }
        .filter-btn.active { background: #667eea; color: white; }
        .articles { display: grid; gap: 20px; }
        .article { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .article-title { font-size: 18px; font-weight: bold; margin-bottom: 10px; }
        .article-content { color: #666; margin-bottom: 15px; }
        .status { padding: 5px 15px; border-radius: 15px; font-size: 12px; font-weight: bold; display: inline-block; margin-bottom: 15px; }
        .status.published { background: #d4edda; color: #155724; }
        .status.draft { background: #fff3cd; color: #856404; }
        .status.rejected { background: #f8d7da; color: #721c24; }
        .actions { display: flex; gap: 10px; }
        .btn { padding: 8px 15px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; color: white; font-size: 12px; }
        .btn-success { background: #28a745; }
        .btn-warning { background: #ffc107; color: black; }
        .btn-danger { background: #dc3545; }
        .btn-primary { background: #007bff; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-file-alt"></i> Kelola Postingan - Working Version</h1>
        </div>
        
        <div class="filters">
            <button class="filter-btn active" onclick="showAll()">Semua (<?php echo count($articles); ?>)</button>
            <button class="filter-btn" onclick="showStatus('published')">Published (<?php echo count($published); ?>)</button>
            <button class="filter-btn" onclick="showStatus('draft')">Draft (<?php echo count($draft); ?>)</button>
            <button class="filter-btn" onclick="showStatus('rejected')">Ditolak (<?php echo count($rejected); ?>)</button>
        </div>
        
        <div class="articles">
            <?php foreach($articles as $article): ?>
            <div class="article" data-status="<?php echo $article['status']; ?>">
                <div class="article-title"><?php echo htmlspecialchars($article['judul']); ?> (ID: <?php echo $article['id_artikel']; ?>)</div>
                <div class="article-content"><?php echo htmlspecialchars(substr($article['isi'], 0, 100)); ?>...</div>
                <div class="status <?php echo $article['status']; ?>"><?php echo strtoupper($article['status']); ?></div>
                
                <div class="actions">
                    <?php if($article['status'] != 'published'): ?>
                        <a href="?action=publish&id=<?php echo $article['id_artikel']; ?>" class="btn btn-success">
                            <i class="fas fa-check"></i> Publish
                        </a>
                    <?php endif; ?>
                    
                    <?php if($article['status'] != 'draft'): ?>
                        <a href="?action=draft&id=<?php echo $article['id_artikel']; ?>" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Draft
                        </a>
                    <?php endif; ?>
                    
                    <?php if($article['status'] != 'rejected'): ?>
                        <a href="?action=reject&id=<?php echo $article['id_artikel']; ?>" class="btn btn-danger" onclick="return confirm('Tolak artikel ini?')">
                            <i class="fas fa-times"></i> Tolak
                        </a>
                    <?php endif; ?>
                    
                    <a href="?action=delete&id=<?php echo $article['id_artikel']; ?>" class="btn btn-danger" onclick="return confirm('Hapus artikel ini?')">
                        <i class="fas fa-trash"></i> Hapus
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <script>
        function showAll() {
            document.querySelectorAll('.article').forEach(el => el.style.display = 'block');
            setActiveFilter(0);
        }
        
        function showStatus(status) {
            document.querySelectorAll('.article').forEach(el => {
                el.style.display = el.dataset.status === status ? 'block' : 'none';
            });
            
            const buttons = ['all', 'published', 'draft', 'rejected'];
            setActiveFilter(buttons.indexOf(status));
        }
        
        function setActiveFilter(index) {
            document.querySelectorAll('.filter-btn').forEach((btn, i) => {
                btn.classList.toggle('active', i === index);
            });
        }
    </script>
    
    <p><a href="posts.php">Kembali ke Posts Original</a></p>
</body>
</html>