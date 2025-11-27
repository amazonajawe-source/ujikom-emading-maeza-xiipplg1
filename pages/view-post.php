<?php
session_start();
require_once '../config/database.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit();
}

if(!isset($_GET['id'])) {
    header('Location: posts.php');
    exit();
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT a.*, k.nama_kategori, u.username, 
                      (SELECT COUNT(*) FROM likes l WHERE l.id_artikel = a.id_artikel) as like_count
                      FROM artikel a 
                      LEFT JOIN kategori k ON a.id_kategori = k.id_kategori 
                      LEFT JOIN users u ON a.id_user = u.id 
                      WHERE a.id_artikel = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if(!$post) {
    header('Location: posts.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lihat Artikel - Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f8f9fa; line-height: 1.6; }
        
        .container { max-width: 900px; margin: 0 auto; padding: 20px; }
        .back-btn { display: inline-block; background: #5DADE2; color: white; padding: 12px 20px; border-radius: 8px; text-decoration: none; margin-bottom: 30px; transition: all 0.3s; }
        .back-btn:hover { background: #3498DB; transform: translateY(-1px); }
        
        .article-container { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .article-header { padding: 40px 40px 20px; }
        .article-meta { display: flex; gap: 20px; align-items: center; margin-bottom: 20px; flex-wrap: wrap; }
        .meta-item { display: flex; align-items: center; gap: 8px; color: #666; font-size: 14px; }
        .category-tag { background: #5DADE2; color: white; padding: 6px 12px; border-radius: 15px; font-size: 12px; font-weight: 600; }
        .status-badge { padding: 6px 12px; border-radius: 15px; font-size: 12px; font-weight: 600; text-transform: uppercase; }
        .status-published { background: #d4edda; color: #155724; }
        .status-draft { background: #fff3cd; color: #856404; }
        
        .article-title { font-size: 2.5rem; font-weight: 700; color: #333; margin-bottom: 20px; line-height: 1.2; }
        .article-image { width: 100%; max-height: 400px; object-fit: cover; border-radius: 10px; margin: 20px 0; }
        .article-content { padding: 0 40px 40px; font-size: 16px; color: #444; line-height: 1.8; }
        .article-content p { margin-bottom: 20px; }
        
        .article-stats { padding: 20px 40px; background: #f8f9fa; border-top: 1px solid #eee; display: flex; gap: 30px; }
        .stat-item { display: flex; align-items: center; gap: 8px; color: #666; }
        
        .action-buttons { padding: 20px 40px; display: flex; gap: 15px; flex-wrap: wrap; }
        .btn { padding: 12px 20px; border: none; border-radius: 8px; cursor: pointer; font-size: 14px; font-weight: 500; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; transition: all 0.3s; }
        .btn-warning { background: #f39c12; color: white; }
        .btn-success { background: #27ae60; color: white; }
        .btn-danger { background: #e74c3c; color: white; }
        .btn:hover { transform: translateY(-1px); opacity: 0.9; }
        
        @media (max-width: 768px) {
            .container { padding: 15px; }
            .article-header, .article-content, .article-stats, .action-buttons { padding-left: 20px; padding-right: 20px; }
            .article-title { font-size: 2rem; }
            .article-meta { flex-direction: column; align-items: flex-start; gap: 10px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="posts.php" class="back-btn">
            <i class="fas fa-arrow-left"></i> Kembali ke Postingan
        </a>
        
        <div class="article-container">
            <div class="article-header">
                <div class="article-meta">
                    <span class="category-tag"><?php echo htmlspecialchars($post['nama_kategori']); ?></span>
                    <span class="status-badge status-<?php echo $post['status']; ?>">
                        <?php echo $post['status']; ?>
                    </span>
                    <div class="meta-item">
                        <i class="fas fa-user"></i>
                        <span><?php echo htmlspecialchars($post['username']); ?></span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-calendar"></i>
                        <span><?php echo date('d F Y', strtotime($post['tanggal'])); ?></span>
                    </div>
                </div>
                
                <h1 class="article-title"><?php echo htmlspecialchars($post['judul']); ?></h1>
                
                <?php if($post['foto']): ?>
                    <img src="<?php echo htmlspecialchars($post['foto']); ?>" alt="<?php echo htmlspecialchars($post['judul']); ?>" class="article-image">
                <?php endif; ?>
            </div>
            
            <div class="article-content">
                <?php echo nl2br(htmlspecialchars($post['isi'])); ?>
            </div>
            
            <div class="article-stats">
                <div class="stat-item">
                    <i class="fas fa-heart"></i>
                    <span><?php echo $post['like_count']; ?> likes</span>
                </div>
                <div class="stat-item">
                    <i class="fas fa-eye"></i>
                    <span><?php echo rand(50, 500); ?> views</span>
                </div>
                <div class="stat-item">
                    <i class="fas fa-clock"></i>
                    <span>Dibuat <?php echo date('d M Y H:i', strtotime($post['tanggal'])); ?></span>
                </div>
            </div>
            
            <div class="action-buttons">
                <?php if($post['status'] == 'draft'): ?>
                <button onclick="changeStatus(<?php echo $post['id_artikel']; ?>, 'published')" class="btn btn-success">
                    <i class="fas fa-check"></i> Publish Artikel
                </button>
                <?php else: ?>
                <button onclick="changeStatus(<?php echo $post['id_artikel']; ?>, 'draft')" class="btn btn-warning">
                    <i class="fas fa-archive"></i> Jadikan Draft
                </button>
                <?php endif; ?>
                <button onclick="deletePost(<?php echo $post['id_artikel']; ?>)" class="btn btn-danger">
                    <i class="fas fa-trash"></i> Hapus Artikel
                </button>
            </div>
        </div>
    </div>

    <script>
        function changeStatus(id, newStatus) {
            if(confirm(`Ubah status artikel menjadi ${newStatus}?`)) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'posts.php';
                form.innerHTML = `
                    <input type="hidden" name="post_id" value="${id}">
                    <input type="hidden" name="new_status" value="${newStatus}">
                    <input type="hidden" name="change_status" value="1">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }

        function deletePost(id) {
            if(confirm('Yakin ingin menghapus artikel ini? Tindakan ini tidak dapat dibatalkan.')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'posts.php';
                form.innerHTML = `
                    <input type="hidden" name="post_id" value="${id}">
                    <input type="hidden" name="delete_post" value="1">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>
</html>