<?php
session_start();
require_once '../includes/security.php';

try {
    require_once '../config/database.php';
} catch(Exception $e) {
    log_error('Database connection failed in guru.php: ' . $e->getMessage());
    die('Sistem sedang dalam perbaikan.');
}

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'guru') {
    secure_redirect('../login.php');
}



// Get guru's articles
try {
    $stmt = $pdo->prepare("SELECT a.*, k.nama_kategori as category_name, u.username as author FROM artikel a LEFT JOIN kategori k ON a.id_kategori = k.id_kategori LEFT JOIN users u ON a.id_user = u.id WHERE a.id_user = ? ORDER BY a.tanggal DESC");
    $stmt->execute([$_SESSION['user_id']]);
    $my_articles = $stmt->fetchAll();
} catch(PDOException $e) {
    $my_articles = [];
}

// Get student articles
try {
    $stmt = $pdo->prepare("SELECT a.*, k.nama_kategori as category_name, u.username as author FROM artikel a LEFT JOIN kategori k ON a.id_kategori = k.id_kategori LEFT JOIN users u ON a.id_user = u.id WHERE u.role = 'siswa' ORDER BY a.tanggal DESC");
    $stmt->execute();
    $student_articles = $stmt->fetchAll();
} catch(PDOException $e) {
    $student_articles = [];
}



// Get statistics
try {
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM artikel WHERE id_user = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $total_articles = $stmt->fetch()['total'];
    
    $total_views = 0; // Views belum ada di tabel artikel
} catch(PDOException $e) {
    $total_articles = $total_views = 0;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Guru - E-Mading</title>
    <link rel="stylesheet" href="../css/guru-dashboard.css">
    <link rel="stylesheet" href="../css/logo-styles.css">
    <link rel="stylesheet" href="../css/logout-button-enhancement.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="guru-container">
        <!-- Header -->
        <header class="header">
            <div class="header-left">
                <div class="header-logo">
                    <img src="../logo.png" alt="Logo E-MADING 666" class="dashboard-logo" onerror="this.style.display='none';">
                    <h1>Dashboard Guru E-MADING 666</h1>
                </div>
            </div>
            <div class="header-right">
                <div class="user-info">
                    <span>Selamat datang, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                </div>
                <a href="../logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </a>
            </div>
        </header>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Stats -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $total_articles; ?></h3>
                        <p>Artikel Saya</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo number_format($total_views); ?></h3>
                        <p>Total Views</p>
                    </div>
                </div>
            </div>

            <!-- Navigation Tabs -->
            <div class="nav-tabs">
                <button class="tab-btn active" data-tab="my-articles">Artikel Saya</button>
                <button class="tab-btn" data-tab="student-articles">Artikel Siswa</button>
            </div>

            <!-- My Articles Section -->
            <section id="my-articles" class="tab-content active">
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
                                        <span class="status <?php echo $article['status']; ?>">
                                            <i class="fas fa-<?php echo $article['status'] == 'published' ? 'check-circle' : ($article['status'] == 'draft' ? 'clock' : 'times-circle'); ?>"></i>
                                            <?php 
                                                if($article['status'] == 'published') echo 'Published';
                                                elseif($article['status'] == 'draft') echo 'Draft';
                                                else echo 'Pending';
                                            ?>
                                        </span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="no-articles">
                            <i class="fas fa-file-alt"></i>
                            <p>Anda belum memiliki artikel.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </section>

            <!-- Student Articles Section -->
            <section id="student-articles" class="tab-content">
                <div class="articles-container">
                    <h2>Artikel Siswa</h2>
                    
                    <?php if(!empty($student_articles)): ?>
                        <div class="articles-grid">
                            <?php foreach($student_articles as $article): ?>
                                <div class="article-card">
                                    <div class="article-header">
                                        <h3><?php echo htmlspecialchars($article['judul']); ?></h3>
                                        <span class="category"><?php echo htmlspecialchars($article['category_name']); ?></span>
                                    </div>
                                    <div class="article-content">
                                        <p><?php echo htmlspecialchars(substr($article['isi'], 0, 150)) . '...'; ?></p>
                                    </div>
                                    <div class="article-meta">
                                        <span><i class="fas fa-user"></i> <?php echo htmlspecialchars($article['author']); ?></span>
                                        <span><i class="fas fa-calendar"></i> <?php echo date('d M Y', strtotime($article['tanggal'])); ?></span>
                                        <span class="status <?php echo $article['status']; ?>">
                                            <i class="fas fa-<?php echo $article['status'] == 'published' ? 'check-circle' : ($article['status'] == 'draft' ? 'clock' : 'times-circle'); ?>"></i>
                                            <?php 
                                                if($article['status'] == 'published') echo 'Published';
                                                elseif($article['status'] == 'draft') echo 'Draft';
                                                else echo 'Pending';
                                            ?>
                                        </span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="no-articles">
                            <i class="fas fa-users"></i>
                            <p>Belum ada artikel dari siswa.</p>
                        </div>
                    <?php endif; ?>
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
    </script>
    <script src="../js/logout-confirmation.js"></script>
</body>
</html>