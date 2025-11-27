<?php
session_start();
require_once '../config/database.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit();
}

// Handle verification actions
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(isset($_POST['approve_article'])) {
        $id = $_POST['article_id'];
        $stmt = $pdo->prepare("UPDATE artikel SET status = 'published' WHERE id_artikel = ?");
        $stmt->execute([$id]);
        $success = "Artikel berhasil disetujui dan dipublikasikan!";
    }
    
    if(isset($_POST['reject_article'])) {
        $id = $_POST['article_id'];
        $stmt = $pdo->prepare("DELETE FROM artikel WHERE id_artikel = ?");
        $stmt->execute([$id]);
        $success = "Artikel berhasil ditolak dan dihapus!";
    }
}

// Get pending articles
$stmt = $pdo->query("SELECT a.*, k.nama_kategori, u.username FROM artikel a 
                    LEFT JOIN kategori k ON a.id_kategori = k.id_kategori 
                    LEFT JOIN users u ON a.id_user = u.id 
                    WHERE a.status = 'draft' 
                    ORDER BY a.tanggal DESC");
$pending_articles = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Artikel - Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f6fa; }
        
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #5DADE2 0%, #3498DB 100%); color: white; padding: 20px 0; margin-bottom: 30px; }
        .header h1 { text-align: center; }
        .back-btn { display: inline-block; background: rgba(255,255,255,0.2); color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; margin-bottom: 20px; }
        
        .article-card { background: white; border-radius: 10px; padding: 25px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .article-header { display: flex; justify-content: between; align-items: center; margin-bottom: 15px; }
        .article-meta { color: #666; font-size: 14px; margin-bottom: 10px; }
        .article-title { font-size: 20px; font-weight: 600; margin-bottom: 10px; color: #333; }
        .article-content { color: #666; line-height: 1.6; margin-bottom: 20px; }
        .article-actions { display: flex; gap: 10px; }
        
        .btn { padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 14px; text-decoration: none; display: inline-block; }
        .btn-success { background: #27ae60; color: white; }
        .btn-danger { background: #e74c3c; color: white; }
        .btn-info { background: #3498db; color: white; }
        .btn:hover { opacity: 0.9; }
        
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        
        .status-badge { padding: 5px 10px; border-radius: 15px; font-size: 12px; font-weight: 600; }
        .status-draft { background: #ffeaa7; color: #d63031; }
        
        .no-articles { text-align: center; padding: 50px; color: #666; }
        
        .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); }
        .modal-content { background: white; margin: 5% auto; padding: 20px; border-radius: 10px; width: 90%; max-width: 800px; max-height: 80vh; overflow-y: auto; }
        .close { color: #aaa; float: right; font-size: 28px; font-weight: bold; cursor: pointer; }
        .close:hover { color: black; }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <h1><i class="fas fa-check-circle"></i> Verifikasi Artikel E-MADING 666</h1>
        </div>
    </div>

    <div class="container">
        <a href="admin.php" class="back-btn"><i class="fas fa-arrow-left"></i> Kembali ke Dashboard</a>
        
        <?php if(isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <?php if(empty($pending_articles)): ?>
            <div class="no-articles">
                <i class="fas fa-check-circle" style="font-size: 48px; color: #27ae60; margin-bottom: 20px;"></i>
                <h3>Tidak ada artikel yang perlu diverifikasi</h3>
                <p>Semua artikel sudah disetujui atau belum ada artikel baru yang dikirim.</p>
            </div>
        <?php else: ?>
            <?php foreach($pending_articles as $article): ?>
            <div class="article-card">
                <div class="article-header">
                    <div>
                        <span class="status-badge status-draft">MENUNGGU PERSETUJUAN</span>
                    </div>
                </div>
                
                <div class="article-meta">
                    <i class="fas fa-user"></i> <?php echo htmlspecialchars($article['username']); ?> | 
                    <i class="fas fa-calendar"></i> <?php echo date('d M Y', strtotime($article['tanggal'])); ?> | 
                    <i class="fas fa-tag"></i> <?php echo htmlspecialchars($article['nama_kategori']); ?>
                </div>
                
                <h3 class="article-title"><?php echo htmlspecialchars($article['judul']); ?></h3>
                
                <div class="article-content">
                    <?php echo htmlspecialchars(substr($article['isi'], 0, 300)) . '...'; ?>
                </div>
                
                <div class="article-actions">
                    <button onclick="viewFullArticle(<?php echo $article['id_artikel']; ?>)" class="btn btn-info">
                        <i class="fas fa-eye"></i> Lihat Lengkap
                    </button>
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="article_id" value="<?php echo $article['id_artikel']; ?>">
                        <button type="submit" name="approve_article" class="btn btn-success" onclick="return confirm('Setujui artikel ini untuk dipublikasikan?')">
                            <i class="fas fa-check"></i> Setujui
                        </button>
                    </form>
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="article_id" value="<?php echo $article['id_artikel']; ?>">
                        <button type="submit" name="reject_article" class="btn btn-danger" onclick="return confirm('Tolak dan hapus artikel ini?')">
                            <i class="fas fa-times"></i> Tolak
                        </button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- View Article Modal -->
    <div id="viewModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <div id="modalContent"></div>
        </div>
    </div>

    <script>
        function viewFullArticle(id) {
            // Fetch article content via AJAX
            fetch(`get-article.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('modalContent').innerHTML = `
                        <h2>${data.judul}</h2>
                        <div style="margin: 15px 0; color: #666;">
                            <i class="fas fa-user"></i> ${data.username} | 
                            <i class="fas fa-calendar"></i> ${data.tanggal} | 
                            <i class="fas fa-tag"></i> ${data.nama_kategori}
                        </div>
                        ${data.foto ? `<img src="${data.foto}" style="width: 100%; max-width: 500px; margin: 15px 0; border-radius: 10px;">` : ''}
                        <div style="line-height: 1.6; margin-top: 20px;">${data.isi.replace(/\n/g, '<br>')}</div>
                    `;
                    document.getElementById('viewModal').style.display = 'block';
                })
                .catch(error => {
                    alert('Error loading article');
                });
        }

        function closeModal() {
            document.getElementById('viewModal').style.display = 'none';
        }

        window.onclick = function(event) {
            const modal = document.getElementById('viewModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>