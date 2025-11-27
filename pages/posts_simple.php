<?php
session_start();
require_once '../config/database.php';

// Create table
$pdo->exec("CREATE TABLE IF NOT EXISTS artikel (
    id_artikel INT PRIMARY KEY AUTO_INCREMENT,
    judul VARCHAR(255) NOT NULL,
    isi TEXT NOT NULL,
    status ENUM('draft', 'published', 'rejected') DEFAULT 'draft',
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Insert test data if empty
$count = $pdo->query("SELECT COUNT(*) FROM artikel")->fetchColumn();
if($count == 0) {
    $pdo->exec("INSERT INTO artikel (judul, isi, status) VALUES 
        ('Artikel Test Published', 'Konten artikel published', 'published'),
        ('Artikel Test Draft', 'Konten artikel draft', 'draft'),
        ('Artikel Test Rejected', 'Konten artikel rejected', 'rejected')");
}

// Handle actions via GET
if(isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'];
    
    switch($action) {
        case 'publish':
            $pdo->exec("UPDATE artikel SET status = 'published' WHERE id_artikel = $id");
            break;
        case 'draft':
            $pdo->exec("UPDATE artikel SET status = 'draft' WHERE id_artikel = $id");
            break;
        case 'reject':
            $pdo->exec("UPDATE artikel SET status = 'rejected' WHERE id_artikel = $id");
            break;
        case 'delete':
            $pdo->exec("DELETE FROM artikel WHERE id_artikel = $id");
            break;
    }
    
    // Redirect to remove GET parameters
    header("Location: posts_simple.php");
    exit;
}

// Get all articles
$articles = $pdo->query("SELECT * FROM artikel ORDER BY id_artikel DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Simple Posts Management</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f0f0f0; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 10px; }
        .header { background: #007bff; color: white; padding: 15px; margin: -20px -20px 20px -20px; border-radius: 10px 10px 0 0; }
        .filters { margin-bottom: 20px; }
        .filter-btn { padding: 10px 15px; margin: 5px; border: 1px solid #007bff; background: white; color: #007bff; cursor: pointer; border-radius: 5px; }
        .filter-btn:hover { background: #007bff; color: white; }
        .article { border: 1px solid #ddd; padding: 15px; margin: 10px 0; border-radius: 5px; background: #f9f9f9; }
        .article-title { font-size: 18px; font-weight: bold; margin-bottom: 10px; }
        .article-content { color: #666; margin-bottom: 10px; }
        .status { padding: 5px 10px; border-radius: 15px; font-size: 12px; font-weight: bold; display: inline-block; margin-bottom: 10px; }
        .status.published { background: #d4edda; color: #155724; }
        .status.draft { background: #fff3cd; color: #856404; }
        .status.rejected { background: #f8d7da; color: #721c24; }
        .actions a { display: inline-block; padding: 8px 12px; margin: 2px; text-decoration: none; border-radius: 4px; font-size: 12px; }
        .btn-success { background: #28a745; color: white; }
        .btn-warning { background: #ffc107; color: black; }
        .btn-danger { background: #dc3545; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📝 Kelola Postingan - Simple Version</h1>
        </div>
        
        <div class="filters">
            <button class="filter-btn" onclick="showAll()">
                Semua (<?php echo count($articles); ?>)
            </button>
            <button class="filter-btn" onclick="showStatus('published')">
                Published (<?php echo count(array_filter($articles, fn($a) => $a['status'] == 'published')); ?>)
            </button>
            <button class="filter-btn" onclick="showStatus('draft')">
                Draft (<?php echo count(array_filter($articles, fn($a) => $a['status'] == 'draft')); ?>)
            </button>
            <button class="filter-btn" onclick="showStatus('rejected')">
                Rejected (<?php echo count(array_filter($articles, fn($a) => $a['status'] == 'rejected')); ?>)
            </button>
        </div>
        
        <?php foreach($articles as $article): ?>
        <div class="article" data-status="<?php echo $article['status']; ?>">
            <div class="article-title">
                <?php echo htmlspecialchars($article['judul']); ?> 
                <small>(ID: <?php echo $article['id_artikel']; ?>)</small>
            </div>
            <div class="article-content">
                <?php echo htmlspecialchars(substr($article['isi'], 0, 100)); ?>...
            </div>
            <div class="status <?php echo $article['status']; ?>">
                <?php echo strtoupper($article['status']); ?>
            </div>
            
            <div class="actions">
                <?php if($article['status'] != 'published'): ?>
                    <a href="?action=publish&id=<?php echo $article['id_artikel']; ?>" class="btn-success">
                        ✅ Publish
                    </a>
                <?php endif; ?>
                
                <?php if($article['status'] != 'draft'): ?>
                    <a href="?action=draft&id=<?php echo $article['id_artikel']; ?>" class="btn-warning">
                        📝 Draft
                    </a>
                <?php endif; ?>
                
                <?php if($article['status'] != 'rejected'): ?>
                    <a href="?action=reject&id=<?php echo $article['id_artikel']; ?>" class="btn-danger" 
                       onclick="return confirm('Tolak artikel ini?')">
                        ❌ Tolak
                    </a>
                <?php endif; ?>
                
                <a href="?action=delete&id=<?php echo $article['id_artikel']; ?>" class="btn-danger"
                   onclick="return confirm('Hapus artikel ini?')">
                    🗑️ Hapus
                </a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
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
</body>
</html>