<?php
session_start();
require_once '../includes/security.php';

try {
    require_once '../config/database.php';
} catch(Exception $e) {
    log_error('Database connection failed in siswa.php: ' . $e->getMessage());
    die('Sistem sedang dalam perbaikan.');
}

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'siswa') {
    secure_redirect('../login.php');
}

// Handle edit article
if($_POST && isset($_POST['action']) && $_POST['action'] == 'edit_article') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = 'Token keamanan tidak valid';
    } else {
        $article_id = (int)($_POST['article_id'] ?? 0);
        $title = sanitize_input($_POST['title'] ?? '');
        $content = sanitize_input($_POST['content'] ?? '');
        $category_id = (int)($_POST['category_id'] ?? 0);
        
        // Verify article belongs to current user and is still draft
        try {
            $stmt = $pdo->prepare("SELECT * FROM artikel WHERE id_artikel = ? AND id_user = ? AND status = 'draft'");
            $stmt->execute([$article_id, $_SESSION['user_id']]);
            $existing_article = $stmt->fetch();
            
            if(!$existing_article) {
                $error = "Artikel tidak ditemukan atau tidak dapat diedit";
            } elseif(empty($title)) {
                $error = "Judul artikel harus diisi";
            } elseif(empty($content)) {
                $error = "Konten artikel harus diisi";
            } elseif($category_id <= 0) {
                $error = "Kategori harus dipilih";
            } else {
                $foto_path = $existing_article['foto'];
                
                // Handle photo upload
                if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
                    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                    $filename = $_FILES['foto']['name'];
                    $filetype = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                    
                    if(in_array($filetype, $allowed) && $_FILES['foto']['size'] <= 5000000) {
                        $new_filename = uniqid() . '.' . $filetype;
                        $upload_path = '../uploads/' . $new_filename;
                        
                        if(!file_exists('../uploads/')) {
                            mkdir('../uploads/', 0777, true);
                        }
                        
                        if(move_uploaded_file($_FILES['foto']['tmp_name'], $upload_path)) {
                            // Delete old photo if exists
                            if($foto_path && file_exists('../' . $foto_path)) {
                                unlink('../' . $foto_path);
                            }
                            $foto_path = 'uploads/' . $new_filename;
                        }
                    }
                }
                
                try {
                    $stmt = $pdo->prepare("UPDATE artikel SET judul = ?, isi = ?, id_kategori = ?, foto = ? WHERE id_artikel = ? AND id_user = ?");
                    $result = $stmt->execute([$title, $content, $category_id, $foto_path, $article_id, $_SESSION['user_id']]);
                    
                    if($result) {
                        $success = "Artikel berhasil diperbarui!";
                    } else {
                        $error = "Gagal memperbarui artikel";
                    }
                } catch(PDOException $e) {
                    log_error('Article update failed: ' . $e->getMessage());
                    $error = "Error database: " . $e->getMessage();
                }
            }
        } catch(PDOException $e) {
            $error = "Error database: " . $e->getMessage();
        }
    }
}

// Handle form submission untuk artikel baru
if($_POST && isset($_POST['action']) && $_POST['action'] == 'add_article') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = 'Token keamanan tidak valid';
    } else {
        $title = sanitize_input($_POST['title'] ?? '');
        $content = sanitize_input($_POST['content'] ?? '');
        $category_id = (int)($_POST['category_id'] ?? 0);
    
        if(empty($title)) {
            $error = "Judul artikel harus diisi";
        } elseif(empty($content)) {
            $error = "Konten artikel harus diisi";
        } elseif($category_id <= 0) {
            $error = "Kategori harus dipilih";
        } else {
            $foto_path = null;
            
            // Handle photo upload
            if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
                $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                $filename = $_FILES['foto']['name'];
                $filetype = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                
                if(in_array($filetype, $allowed) && $_FILES['foto']['size'] <= 5000000) {
                    $new_filename = uniqid() . '.' . $filetype;
                    $upload_path = '../uploads/' . $new_filename;
                    
                    if(!file_exists('../uploads/')) {
                        mkdir('../uploads/', 0777, true);
                    }
                    
                    if(move_uploaded_file($_FILES['foto']['tmp_name'], $upload_path)) {
                        $foto_path = 'uploads/' . $new_filename;
                    }
                }
            }
            
            try {
                $stmt = $pdo->prepare("INSERT INTO artikel (judul, isi, tanggal, id_user, id_kategori, foto, status) VALUES (?, ?, ?, ?, ?, ?, 'draft')");
                $result = $stmt->execute([$title, $content, date('Y-m-d'), $_SESSION['user_id'], $category_id, $foto_path]);
                
                if($result) {
                    $success = "Artikel berhasil dikirim dan menunggu persetujuan admin!";
                } else {
                    $error = "Gagal menyimpan artikel ke database";
                }
            } catch(PDOException $e) {
                log_error('Article creation failed: ' . $e->getMessage());
                $error = "Error database: " . $e->getMessage();
            }
        }
    }
}

// Get siswa's articles
try {
    $stmt = $pdo->prepare("SELECT a.*, k.nama_kategori as category_name FROM artikel a LEFT JOIN kategori k ON a.id_kategori = k.id_kategori WHERE a.id_user = ? ORDER BY a.tanggal DESC");
    $stmt->execute([$_SESSION['user_id']]);
    $my_articles = $stmt->fetchAll();
} catch(PDOException $e) {
    $my_articles = [];
}

// Get rejected articles
try {
    $stmt = $pdo->prepare("SELECT * FROM artikel WHERE id_user = ? AND status = 'rejected' ORDER BY tanggal DESC");
    $stmt->execute([$_SESSION['user_id']]);
    $rejected_articles = $stmt->fetchAll();
    
    // Add rejection messages from session
    foreach($rejected_articles as &$article) {
        $rejection_key = 'rejection_' . $_SESSION['user_id'] . '_' . $article['id_artikel'];
        if(isset($_SESSION[$rejection_key])) {
            $article['admin_comment'] = $_SESSION[$rejection_key];
        }
    }
} catch(PDOException $e) {
    $rejected_articles = [];
}

$rejected_count = count($rejected_articles);

// Get categories
try {
    $stmt = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori");
    $categories = $stmt->fetchAll();
} catch(PDOException $e) {
    $categories = [];
}

// Get statistics
try {
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM artikel WHERE id_user = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $total_articles = $stmt->fetch()['total'];
    
    $stmt = $pdo->prepare("SELECT COUNT(*) as published FROM artikel WHERE id_user = ? AND status = 'published'");
    $stmt->execute([$_SESSION['user_id']]);
    $published_articles = $stmt->fetch()['published'];
    
    $stmt = $pdo->prepare("SELECT COUNT(*) as pending FROM artikel WHERE id_user = ? AND status = 'draft'");
    $stmt->execute([$_SESSION['user_id']]);
    $pending_articles = $stmt->fetch()['pending'];
} catch(PDOException $e) {
    $total_articles = $published_articles = $pending_articles = 0;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa - E-Mading</title>
    <link rel="stylesheet" href="../css/siswa-dashboard.css">
    <link rel="stylesheet" href="../css/logo-styles.css">
    <link rel="stylesheet" href="../css/logout-button-enhancement.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .notifications-section {
            margin-bottom: 30px;
        }
        .notifications-section h3 {
            color: #e74c3c;
            margin-bottom: 15px;
            font-size: 18px;
        }
        .notification-card {
            background: #fff5f5;
            border: 1px solid #fed7d7;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 2px 10px rgba(231, 76, 60, 0.1);
        }
        .notification-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        .notification-header h4 {
            color: #2d3748;
            margin: 0;
            font-size: 16px;
        }
        .notification-date {
            color: #718096;
            font-size: 14px;
        }
        .admin-message {
            background: #fed7d7;
            padding: 10px;
            border-radius: 5px;
            color: #742a2a;
            font-style: italic;
            margin: 10px 0;
        }
        .notification-actions {
            text-align: right;
            margin-top: 15px;
        }
        .btn-small {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
        }
        .btn-small:hover {
            background: #c0392b;
        }
    </style>
</head>
<body>
    <div class="siswa-container">
        <!-- Header -->
        <header class="header">
            <div class="header-left">
                <div class="header-logo">
                    <img src="../logo.png" alt="Logo E-MADING 666" class="dashboard-logo" onerror="this.style.display='none';">
                    <h1>Dashboard Siswa E-MADING 666</h1>
                </div>
            </div>
            <div class="header-right">
                <div class="user-info">
                    <span>Selamat datang, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    <span class="nis">NIS: <?php echo htmlspecialchars($_SESSION['nip_nis'] ?? '-'); ?> | Kelas: <?php echo htmlspecialchars($_SESSION['kelas'] ?? '-'); ?></span>
                </div>
                <a href="../logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </a>
            </div>
        </header>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Rejected Articles Notifications -->
            <?php if(!empty($rejected_articles)): ?>
                <div class="notifications-section">
                    <h3><i class="fas fa-exclamation-triangle"></i> Artikel Ditolak</h3>
                    <?php foreach($rejected_articles as $rejected): ?>
                        <div class="notification-card rejected">
                            <div class="notification-header">
                                <h4><?php echo htmlspecialchars($rejected['judul']); ?></h4>
                                <span class="notification-date"><?php echo date('d M Y', strtotime($rejected['tanggal'])); ?></span>
                            </div>
                            <div class="notification-content">
                                <?php if(isset($rejected['admin_comment']) && !empty($rejected['admin_comment'])): ?>
                                    <p><strong>Pesan dari Admin:</strong></p>
                                    <p class="admin-message"><?php echo htmlspecialchars($rejected['admin_comment']); ?></p>
                                <?php else: ?>
                                    <p class="admin-message">Artikel Anda ditolak oleh admin. Silakan perbaiki dan kirim ulang.</p>
                                <?php endif; ?>
                            </div>
                            <div class="notification-actions">
                                <button class="btn-small" onclick="dismissNotification(<?php echo $rejected['id_artikel']; ?>)">
                                    <i class="fas fa-times"></i> Tutup
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <!-- Stats -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $total_articles; ?></h3>
                        <p>Total Artikel</p>
                    </div>
                </div>
                <div class="stat-card published">
                    <div class="stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $published_articles; ?></h3>
                        <p>Dipublikasi</p>
                    </div>
                </div>
                <div class="stat-card pending">
                    <div class="stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $pending_articles; ?></h3>
                        <p>Menunggu Persetujuan</p>
                    </div>
                </div>
            </div>

            <!-- Navigation Tabs -->
            <div class="nav-tabs">
                <button class="tab-btn active" data-tab="add-article">Tulis Artikel</button>
                <button class="tab-btn" data-tab="my-articles">Artikel Saya</button>
            </div>

            <!-- Add Article Section -->
            <section id="add-article" class="tab-content active">
                <div class="form-container">
                    <h2>Tulis Artikel Baru</h2>
                    <p class="info-text">
                        <i class="fas fa-info-circle"></i>
                        Artikel yang Anda kirim akan direview oleh admin sebelum dipublikasi.
                    </p>
                    
                    <?php if(isset($success)): ?>
                        <div class="success-alert"><?php echo $success; ?></div>
                    <?php endif; ?>
                    
                    <?php if(isset($error)): ?>
                        <div class="error-alert"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" class="article-form" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="add_article">
                        <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                        
                        <div class="form-group">
                            <label>Judul Artikel</label>
                            <input type="text" name="title" required placeholder="Masukkan judul artikel">
                        </div>
                        
                        <div class="form-group">
                            <label>Kategori</label>
                            <select name="category_id" required>
                                <option value="">Pilih Kategori</option>
                                <?php foreach($categories as $category): ?>
                                    <option value="<?php echo $category['id_kategori']; ?>">
                                        <?php echo htmlspecialchars($category['nama_kategori']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Foto Artikel (Opsional)</label>
                            <input type="file" name="foto" accept="image/*">
                            <small>Format: JPG, PNG, GIF. Maksimal 5MB</small>
                        </div>
                        
                        <div class="form-group">
                            <label>Konten Artikel</label>
                            <textarea name="content" rows="10" required placeholder="Tulis konten artikel di sini..."></textarea>
                        </div>
                        
                        <button type="submit" class="submit-btn">
                            <i class="fas fa-paper-plane"></i>
                            Kirim Artikel
                        </button>
                    </form>
                </div>
            </section>

            <!-- My Articles Section -->
            <section id="my-articles" class="tab-content">
                <div class="articles-container">
                    <h2>Artikel Saya</h2>
                    
                    <?php if(!empty($my_articles)): ?>
                        <div class="articles-grid">
                            <?php foreach($my_articles as $article): ?>
                                <div class="article-card">
                                    <div class="article-header">
                                        <h3><?php echo htmlspecialchars($article['judul']); ?></h3>
                                        <span class="category"><?php echo htmlspecialchars($article['category_name']); ?></span>
                                    </div>
                                    <div class="article-content">
                                        <p><?php echo htmlspecialchars(substr($article['isi'], 0, 150)) . '...'; ?></p>
                                    </div>
                                    <div class="article-meta">
                                        <span><i class="fas fa-calendar"></i> <?php echo date('d M Y', strtotime($article['tanggal'])); ?></span>
                                        <?php if($article['status'] == 'published'): ?>
                                            <span><i class="fas fa-eye"></i> 0 views</span>
                                        <?php endif; ?>
                                        <span class="status <?php echo $article['status']; ?>">
                                            <?php 
                                            echo $article['status'] == 'published' ? 'Dipublikasi' : 'Menunggu Persetujuan';
                                            ?>
                                        </span>
                                    </div>
                                    <?php if($article['status'] == 'draft'): ?>
                                    <div class="article-actions">
                                        <button class="edit-btn" onclick="editArticle(<?php echo $article['id_artikel']; ?>)">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="no-articles">
                            <i class="fas fa-file-alt"></i>
                            <p>Anda belum memiliki artikel. Mulai tulis artikel pertama Anda!</p>
                        </div>
                    <?php endif; ?>
                </div>
            </section>

            <!-- Edit Article Section -->
            <section id="edit-article" class="tab-content">
                <div class="form-container">
                    <h2>Edit Artikel</h2>
                    <p class="info-text">
                        <i class="fas fa-info-circle"></i>
                        Hanya artikel dengan status "Menunggu Persetujuan" yang dapat diedit.
                    </p>
                    
                    <form method="POST" class="article-form" enctype="multipart/form-data" id="editForm">
                        <input type="hidden" name="action" value="edit_article">
                        <input type="hidden" name="article_id" id="editArticleId">
                        <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                        
                        <div class="form-group">
                            <label>Judul Artikel</label>
                            <input type="text" name="title" id="editTitle" required placeholder="Masukkan judul artikel">
                        </div>
                        
                        <div class="form-group">
                            <label>Kategori</label>
                            <select name="category_id" id="editCategory" required>
                                <option value="">Pilih Kategori</option>
                                <?php foreach($categories as $category): ?>
                                    <option value="<?php echo $category['id_kategori']; ?>">
                                        <?php echo htmlspecialchars($category['nama_kategori']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Foto Artikel (Opsional)</label>
                            <input type="file" name="foto" accept="image/*">
                            <small>Format: JPG, PNG, GIF. Maksimal 5MB. Kosongkan jika tidak ingin mengubah foto.</small>
                            <div id="currentPhoto" style="margin-top: 10px;"></div>
                        </div>
                        
                        <div class="form-group">
                            <label>Konten Artikel</label>
                            <textarea name="content" id="editContent" rows="10" required placeholder="Tulis konten artikel di sini..."></textarea>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="submit-btn">
                                <i class="fas fa-save"></i>
                                Simpan Perubahan
                            </button>
                            <button type="button" class="cancel-btn" onclick="cancelEdit()">
                                <i class="fas fa-times"></i>
                                Batal
                            </button>
                        </div>
                    </form>
                </div>
            </section>
        </main>
    </div>

    <script>
        // Tab functionality
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                // Remove active class from all tabs and contents
                document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
                document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
                
                // Add active class to clicked tab
                this.classList.add('active');
                
                // Show corresponding content
                const tabId = this.getAttribute('data-tab');
                document.getElementById(tabId).classList.add('active');
            });
        });
        
        // Edit article function
        function editArticle(articleId) {
            // Get article data
            <?php 
            echo 'const articles = ' . json_encode($my_articles) . ';';
            ?>
            
            const article = articles.find(a => a.id_artikel == articleId);
            if (!article) {
                alert('Artikel tidak ditemukan');
                return;
            }
            
            if (article.status !== 'draft') {
                alert('Hanya artikel dengan status "Menunggu Persetujuan" yang dapat diedit');
                return;
            }
            
            // Fill edit form
            document.getElementById('editArticleId').value = article.id_artikel;
            document.getElementById('editTitle').value = article.judul;
            document.getElementById('editContent').value = article.isi;
            document.getElementById('editCategory').value = article.id_kategori;
            
            // Show current photo if exists
            const currentPhotoDiv = document.getElementById('currentPhoto');
            if (article.foto) {
                currentPhotoDiv.innerHTML = '<p>Foto saat ini:</p><img src="../' + article.foto + '" style="max-width: 200px; border-radius: 5px;">';
            } else {
                currentPhotoDiv.innerHTML = '<p>Tidak ada foto</p>';
            }
            
            // Switch to edit tab
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            document.getElementById('edit-article').classList.add('active');
        }
        
        function cancelEdit() {
            // Switch back to articles tab
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            document.querySelector('[data-tab="my-articles"]').classList.add('active');
            document.getElementById('my-articles').classList.add('active');
            
            // Clear form
            document.getElementById('editForm').reset();
        }
        
        function dismissNotification(articleId) {
            if(confirm('Tutup notifikasi ini?')) {
                // Hide the notification card
                event.target.closest('.notification-card').style.display = 'none';
                
                // Send AJAX request to clear session
                fetch('dismiss_notification.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({article_id: articleId})
                }).catch(err => console.log('Error dismissing notification'));
            }
        }
    </script>
    <script src="../js/logout-confirmation.js"></script>
</body>
</html>