<?php
session_start();
require_once '../config/database.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit();
}

// Fix database structure
try {
    // Add status column if not exists
    $pdo->exec("ALTER TABLE artikel ADD COLUMN status VARCHAR(20) DEFAULT 'draft'");
} catch(Exception $e) {
    // Column already exists
}

try {
    // Update empty status
    $pdo->exec("UPDATE artikel SET status = 'draft' WHERE status IS NULL OR status = ''");
} catch(Exception $e) {
    // Ignore update errors
}





// Handle POST actions
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int)$_POST['post_id'];
    
    try {
        if(isset($_POST['delete_post'])) {
            $stmt = $pdo->prepare("DELETE FROM artikel WHERE id_artikel = ?");
            $stmt->execute([$id]);
            echo "<script>alert('Artikel berhasil dihapus!'); window.location.href='posts.php';</script>";
            exit;
        }
        
        if(isset($_POST['change_status'])) {
            $status = $_POST['new_status'];
            $stmt = $pdo->prepare("UPDATE artikel SET status = ? WHERE id_artikel = ?");
            $stmt->execute([$status, $id]);
            echo "<script>alert('Status berhasil diubah!'); window.location.href='posts.php';</script>";
            exit;
        }
    } catch(Exception $e) {
        echo "<script>alert('Error: " . $e->getMessage() . "');</script>";
    }
}

// Get all posts with fresh data
$posts = $pdo->query("SELECT * FROM artikel ORDER BY id_artikel DESC")->fetchAll();

// Count by status for debugging
$rejected_count = 0;
foreach($posts as $p) {
    if($p['status'] == 'rejected') $rejected_count++;
}


?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Postingan - Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        .admin-container {
            display: flex;
            min-height: 100vh;
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
        }
        
        .sidebar {
            width: 280px;
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(20px);
            border-right: 1px solid rgba(255,255,255,0.2);
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            transition: all 0.3s ease;
        }
        
        .sidebar-header {
            padding: 30px 25px;
            text-align: center;
            border-bottom: 1px solid rgba(0,0,0,0.1);
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }
        
        .sidebar-header h3 {
            font-size: 20px;
            font-weight: 700;
            letter-spacing: -0.5px;
            margin-bottom: 5px;
        }
        
        .sidebar-nav {
            padding: 20px 0;
        }
        
        .sidebar-nav a {
            display: flex;
            align-items: center;
            padding: 15px 25px;
            color: #4a5568;
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
            font-weight: 500;
        }
        
        .sidebar-nav a:hover {
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
            border-left-color: #667eea;
        }
        
        .sidebar-nav a.active {
            background: rgba(102, 126, 234, 0.15);
            color: #667eea;
            border-left-color: #667eea;
            font-weight: 600;
        }
        
        .sidebar-nav a i {
            width: 20px;
            margin-right: 15px;
            font-size: 16px;
        }
        
        .sidebar-footer {
            position: absolute;
            bottom: 0;
            width: 100%;
            padding: 20px;
        }
        
        .sidebar-footer a {
            display: flex;
            align-items: center;
            width: 100%;
            padding: 15px 20px;
            background: linear-gradient(135deg, #ff6b6b, #ee5a24);
            color: white;
            text-decoration: none;
            border-radius: 12px;
            transition: all 0.3s ease;
            font-weight: 500;
            box-shadow: 0 4px 15px rgba(255, 107, 107, 0.3);
        }
        
        .sidebar-footer a:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 107, 107, 0.4);
        }
        
        .sidebar-footer a i {
            margin-right: 10px;
        }
        
        .main-content {
            flex: 1;
            margin-left: 280px;
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(20px);
            margin: 20px 20px 20px 300px;
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 25px 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .header h1 {
            color: white;
            font-size: 28px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }
        
        .content { padding: 30px; }
        .posts-grid { display: grid; gap: 25px; }
        
        .post-card { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 5px 20px rgba(0,0,0,0.08); transition: all 0.3s ease, opacity 0.2s ease, transform 0.2s ease; }
        .post-card:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.15); }
        
        .post-header { padding: 25px 25px 0; display: flex; justify-content: space-between; align-items: flex-start; }
        .post-meta { display: flex; gap: 15px; align-items: center; font-size: 14px; color: #666; margin-bottom: 15px; }
        .post-title { font-size: 20px; font-weight: 700; color: #333; margin-bottom: 15px; line-height: 1.4; }
        .post-excerpt { color: #666; line-height: 1.6; margin-bottom: 20px; }
        
        .post-actions { padding: 0 25px 25px; display: flex; gap: 10px; flex-wrap: wrap; }
        .btn { padding: 8px 16px; border: none; border-radius: 8px; cursor: pointer; font-size: 13px; font-weight: 500; transition: all 0.3s; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; }
        .btn-primary { background: #5DADE2; color: white; }
        .btn-success { background: #27ae60; color: white; }
        .btn-warning { background: #f39c12; color: white; }
        .btn-danger { background: #e74c3c; color: white; }
        .btn:hover { transform: translateY(-1px); opacity: 0.9; }
        
        .status-badge { padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; text-transform: uppercase; }
        .status-published { background: #d4edda; color: #155724; }
        .status-draft { background: #fff3cd; color: #856404; }
        .status-rejected { background: #f8d7da; color: #721c24; }
        
        .category-tag { background: #5DADE2; color: white; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: 500; }
        
        .stats-bar { display: flex; gap: 20px; align-items: center; margin-top: 15px; padding-top: 15px; border-top: 1px solid #eee; }
        .stat-item { display: flex; align-items: center; gap: 5px; color: #666; font-size: 14px; }
        
        .alert { padding: 15px 20px; margin-bottom: 25px; border-radius: 10px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        
        .filter-tabs { display: flex; gap: 10px; margin-bottom: 25px; flex-wrap: wrap; }
        .filter-tab { padding: 10px 20px; border: 2px solid #5DADE2; background: transparent; color: #5DADE2; border-radius: 25px; cursor: pointer; transition: all 0.3s; font-weight: 500; }
        .filter-tab.active, .filter-tab:hover { background: #5DADE2; color: white; }
        
        .empty-state { text-align: center; padding: 60px 20px; color: #999; }
        .empty-state i { font-size: 48px; margin-bottom: 20px; }
        
        .modal { display: none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); }
        .modal-content { background: white; margin: 10% auto; padding: 0; border-radius: 15px; width: 90%; max-width: 500px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); animation: modalShow 0.3s ease; }
        .modal-header { padding: 20px 25px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center; background: #f8f9fa; border-radius: 15px 15px 0 0; }
        .modal-header h3 { margin: 0; color: #333; font-size: 18px; }
        .modal-body { padding: 25px; }
        .modal-body p { margin-bottom: 15px; color: #666; }
        .modal-footer { padding: 15px 25px; border-top: 1px solid #eee; display: flex; gap: 10px; justify-content: flex-end; background: #f8f9fa; border-radius: 0 0 15px 15px; }
        .close { font-size: 24px; font-weight: bold; cursor: pointer; color: #999; transition: color 0.3s; }
        .close:hover { color: #e74c3c; }
        .modal textarea { width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 8px; resize: vertical; font-family: inherit; min-height: 80px; }
        .modal textarea:focus { border-color: #dc3545; outline: none; box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.1); }
        .btn-secondary { background: #6c757d; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; }
        .btn-secondary:hover { background: #5a6268; }
        .modal .btn-danger { background: #dc3545; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; }
        .modal .btn-danger:hover { background: #c82333; }
        @keyframes modalShow { from { opacity: 0; transform: scale(0.7); } to { opacity: 1; transform: scale(1); } }
        
        @media (max-width: 768px) {
            .sidebar { width: 100%; height: auto; position: relative; }
            .main-content { margin-left: 0; }
            .post-header { flex-direction: column; gap: 15px; }
            .post-actions { justify-content: center; }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <h3>E-MADING 666</h3>
                <p>Panel Administrasi</p>
            </div>
            <nav class="sidebar-nav">
                <a href="admin.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                <a href="posts.php" class="active"><i class="fas fa-file-alt"></i> Postingan</a>
                <a href="verify-articles.php"><i class="fas fa-check-circle"></i> Verifikasi</a>
                <a href="manage-users.php"><i class="fas fa-users"></i> Pengguna</a>
                <a href="manage-categories.php"><i class="fas fa-tags"></i> Kategori</a>
                <a href="reports.php"><i class="fas fa-chart-bar"></i> Laporan</a>
            </nav>
            <div class="sidebar-footer">
                <a href="../logout.php" style="color: rgba(255,255,255,0.8); text-decoration: none;"><i class="fas fa-sign-out-alt"></i> Keluar</a>
            </div>
        </aside>

        <main class="main-content">
            <header class="header">
                <h1><i class="fas fa-file-alt"></i> Kelola Postingan</h1>
            </header>

            <div class="content">
                <?php if(isset($_GET['msg'])): ?>
                    <?php if($_GET['msg'] == 'error'): ?>
                        <div class="alert" style="background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb;">
                            <i class="fas fa-exclamation-circle"></i> 
                            <?php 
                            $reason = $_GET['reason'] ?? 'unknown';
                            switch($reason) {
                                case 'article_not_found': echo 'Artikel tidak ditemukan!'; break;
                                case 'already_rejected': echo 'Artikel sudah ditolak sebelumnya!'; break;
                                case 'update_failed': echo 'Gagal mengupdate artikel!'; break;
                                default: echo 'Error: ' . htmlspecialchars($reason);
                            }
                            ?>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> 
                            <?php 
                            switch($_GET['msg']) {
                                case 'deleted': echo 'Artikel berhasil dihapus!'; break;
                                case 'updated': echo 'Status berhasil diubah ke ' . ($_GET['status'] ?? 'baru') . '!'; break;
                                case 'rejected': 
                                    echo 'Artikel berhasil ditolak!';
                                    if(isset($_GET['updated'])) echo ' (Database updated: ' . $_GET['updated'] . ' row)';
                                    break;
                                default: echo 'Operasi berhasil!';
                            }
                            ?>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>


                
                <div class="filter-tabs">
                    <button class="filter-tab active" data-filter="all" onclick="filterPosts('all')">Semua (<?php echo count($posts); ?>)</button>
                    <button class="filter-tab" data-filter="published" onclick="filterPosts('published')">Published (<?php echo count(array_filter($posts, function($p) { return $p['status'] == 'published'; })); ?>)</button>
                    <button class="filter-tab" data-filter="draft" onclick="filterPosts('draft')">Draft (<?php echo count(array_filter($posts, function($p) { return $p['status'] == 'draft'; })); ?>)</button>
                    <button class="filter-tab" data-filter="rejected" onclick="filterPosts('rejected')">Ditolak (<?php echo count(array_filter($posts, function($p) { return $p['status'] == 'rejected'; })); ?>)</button>
                </div>

                <div class="posts-grid" id="postsGrid">
                    <?php if(empty($posts)): ?>
                        <div class="empty-state">
                            <i class="fas fa-file-alt"></i>
                            <h3>Belum ada postingan</h3>
                            <p>Belum ada artikel yang dibuat oleh pengguna.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach($posts as $post): ?>
                        <div class="post-card" data-status="<?php echo htmlspecialchars($post['status']); ?>">
                            <div class="post-header">
                                <div>
                                    <div class="post-meta">
                                        <span class="category-tag">Pengumuman</span>
                                        <span><i class="fas fa-user"></i> Admin</span>
                                        <span><i class="fas fa-calendar"></i> <?php echo date('d M Y', strtotime($post['tanggal'])); ?></span>
                                    </div>
                                    <h3 class="post-title"><?php echo htmlspecialchars($post['judul']); ?> (ID: <?php echo $post['id_artikel']; ?>)</h3>
                                    <p class="post-excerpt"><?php echo htmlspecialchars(substr($post['isi'], 0, 150)) . '...'; ?></p>
                                    <?php if($post['status'] == 'rejected' && !empty($post['reject_reason'])): ?>
                                    <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin: 10px 0; border-left: 4px solid #dc3545;">
                                        <strong>Alasan Ditolak:</strong> <?php echo htmlspecialchars($post['reject_reason']); ?>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <div class="stats-bar">
                                        <div class="stat-item">
                                            <i class="fas fa-heart"></i>
                                            <span>0 suka</span>
                                        </div>
                                        <div class="stat-item">
                                            <i class="fas fa-eye"></i>
                                            <span><?php echo $post['views'] ?? 0; ?> dilihat</span>
                                        </div>
                                    </div>
                                </div>
                                <span class="status-badge status-<?php echo $post['status']; ?>">
                                    <?php echo ucfirst($post['status']); ?>
                                </span>
                            </div>
                            
                            <div class="post-actions">
                                <a href="view-post.php?id=<?php echo $post['id_artikel']; ?>" class="btn btn-primary">
                                    <i class="fas fa-eye"></i> Lihat
                                </a>
                                <?php if($post['status'] == 'draft'): ?>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="post_id" value="<?php echo $post['id_artikel']; ?>">
                                    <input type="hidden" name="new_status" value="published">
                                    <input type="hidden" name="change_status" value="1">
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-check"></i> Publish
                                    </button>
                                </form>
                                <?php elseif($post['status'] == 'published'): ?>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="post_id" value="<?php echo $post['id_artikel']; ?>">
                                    <input type="hidden" name="new_status" value="draft">
                                    <input type="hidden" name="change_status" value="1">
                                    <button type="submit" class="btn btn-warning">
                                        <i class="fas fa-archive"></i> Draft
                                    </button>
                                </form>
                                <?php endif; ?>
                                <?php if($post['status'] != 'rejected'): ?>
                                <a href="reject_article.php?id=<?php echo $post['id_artikel']; ?>" onclick="return confirm('Tolak artikel ini?')" class="btn" style="background: #dc3545; color: white; text-decoration: none;">
                                    <i class="fas fa-times"></i> Tolak
                                </a>
                                <?php endif; ?>
                                <form method="POST" style="display: inline;" onsubmit="return confirm('Hapus artikel ini?')">
                                    <input type="hidden" name="post_id" value="<?php echo $post['id_artikel']; ?>">
                                    <input type="hidden" name="delete_post" value="1">
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>



    <script>
        // Enhanced filter function
        function filterPosts(status) {
            const posts = document.querySelectorAll('.post-card');
            const buttons = document.querySelectorAll('.filter-tab');
            let visibleCount = 0;
            
            // Update active button
            buttons.forEach(btn => btn.classList.remove('active'));
            
            // Show/hide posts with animation
            posts.forEach(post => {
                const postStatus = post.getAttribute('data-status');
                if(status === 'all' || postStatus === status) {
                    post.style.display = 'block';
                    post.style.opacity = '1';
                    post.style.transform = 'translateY(0)';
                    visibleCount++;
                } else {
                    post.style.opacity = '0';
                    post.style.transform = 'translateY(-10px)';
                    setTimeout(() => {
                        if(post.style.opacity === '0') {
                            post.style.display = 'none';
                        }
                    }, 200);
                }
            });
            
            // Set active button
            if(status === 'all') {
                document.querySelector('[data-filter="all"]').classList.add('active');
            } else {
                document.querySelector(`[data-filter="${status}"]`).classList.add('active');
            }
            
            // Show empty state if no posts
            const postsGrid = document.querySelector('.posts-grid');
            if(visibleCount === 0 && status !== 'all') {
                if(!document.querySelector('.empty-message')) {
                    const emptyMsg = document.createElement('div');
                    emptyMsg.className = 'empty-message';
                    emptyMsg.style.cssText = 'text-align: center; padding: 40px; color: #666; font-style: italic;';
                    emptyMsg.innerHTML = `<i class="fas fa-inbox" style="font-size: 48px; margin-bottom: 15px; display: block;"></i>Tidak ada artikel dengan status ${status}`;
                    postsGrid.appendChild(emptyMsg);
                }
            } else {
                const emptyMsg = document.querySelector('.empty-message');
                if(emptyMsg) emptyMsg.remove();
            }
        }
        

        
        // Initialize and handle rejected redirect
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            if(urlParams.get('rejected') === '1') {
                // Auto switch to rejected tab and update counts
                setTimeout(function() {
                    updateFilterCounts();
                    filterPosts('rejected');
                    // Clean URL
                    window.history.replaceState({}, '', 'posts.php');
                }, 100);
            } else {
                filterPosts('all');
            }
        });
        
        // Update filter counts dynamically
        function updateFilterCounts() {
            const posts = document.querySelectorAll('.post-card');
            let allCount = posts.length;
            let publishedCount = 0;
            let draftCount = 0;
            let rejectedCount = 0;
            
            posts.forEach(post => {
                const status = post.getAttribute('data-status');
                if(status === 'published') publishedCount++;
                else if(status === 'draft') draftCount++;
                else if(status === 'rejected') rejectedCount++;
            });
            
            // Update button texts
            document.querySelector('[data-filter="all"]').textContent = `Semua (${allCount})`;
            document.querySelector('[data-filter="published"]').textContent = `Published (${publishedCount})`;
            document.querySelector('[data-filter="draft"]').textContent = `Draft (${draftCount})`;
            document.querySelector('[data-filter="rejected"]').textContent = `Ditolak (${rejectedCount})`;
        }

        

        
        // Initialize filter on page load
        document.addEventListener('DOMContentLoaded', function() {
            <?php if(!isset($_GET['msg'])): ?>
            const posts = document.querySelectorAll('.post-card');
            posts.forEach(post => {
                post.style.display = 'block';
            });
            <?php endif; ?>
        });

        function changeStatus(id, newStatus) {
            if(confirm(`Ubah status artikel menjadi ${newStatus}?`)) {
                // Show loading
                const btn = event.target;
                const originalText = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                btn.disabled = true;
                
                const form = document.createElement('form');
                form.method = 'POST';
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
                // Show loading
                const btn = event.target;
                const originalText = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                btn.disabled = true;
                
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="post_id" value="${id}">
                    <input type="hidden" name="delete_post" value="1">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }

        function rejectArticle(id) {
            const comment = prompt('Berikan alasan penolakan artikel:');
            if (comment && comment.trim()) {
                // Show loading
                const btn = event.target;
                const originalText = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                btn.disabled = true;
                
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="post_id" value="${id}">
                    <input type="hidden" name="reject_comment" value="${comment.trim()}">
                    <input type="hidden" name="reject_post" value="1">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>
</html>