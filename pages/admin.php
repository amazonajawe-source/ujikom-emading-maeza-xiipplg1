<?php
session_start();
require_once '../includes/security.php';

try {
    require_once '../config/database.php';
} catch(Exception $e) {
    log_error('Database connection failed in admin.php: ' . $e->getMessage());
    die('Sistem sedang dalam perbaikan.');
}

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    secure_redirect('../login.php');
}

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $response = ['success' => false, 'message' => ''];
    
    try {
        if (isset($_POST['action'])) {
            $action = $_POST['action'];
            $article_id = (int)($_POST['article_id'] ?? 0);
            
            switch ($action) {
                case 'approve':
                    $stmt = $pdo->prepare("UPDATE artikel SET status = 'published' WHERE id_artikel = ?");
                    if ($stmt->execute([$article_id])) {
                        $response = ['success' => true, 'message' => 'Artikel berhasil disetujui!'];
                    }
                    break;
                    
                case 'reject':
                    $comment = $_POST['comment'] ?? '';
                    $stmt = $pdo->prepare("UPDATE artikel SET status = 'rejected' WHERE id_artikel = ?");
                    if ($stmt->execute([$article_id])) {
                        $response = ['success' => true, 'message' => 'Artikel berhasil ditolak!'];
                    }
                    break;
                    
                case 'delete':
                    $stmt = $pdo->prepare("DELETE FROM artikel WHERE id_artikel = ?");
                    if ($stmt->execute([$article_id])) {
                        $response = ['success' => true, 'message' => 'Artikel berhasil dihapus!'];
                    }
                    break;
            }
        }
    } catch (Exception $e) {
        $response = ['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()];
    }
    
    if (isset($_POST['ajax'])) {
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    } else {
        echo "<script>alert('" . $response['message'] . "'); window.location.reload();</script>";
        exit;
    }
}



// Get statistics
try {
    $stmt = $pdo->query("SELECT COUNT(*) as total_posts FROM artikel");
    $total_posts = $stmt->fetch()['total_posts'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as total_views FROM artikel");
    $total_views = $stmt->fetch()['total_views'] ?? 0;
    
    $stmt = $pdo->query("SELECT COUNT(*) as total_users FROM users WHERE role IN ('guru', 'siswa')");
    $total_users = $stmt->fetch()['total_users'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as total_categories FROM kategori");
    $total_categories = $stmt->fetch()['total_categories'];
} catch(PDOException $e) {
    log_error('Statistics query failed: ' . $e->getMessage());
    $total_posts = $total_views = $total_users = $total_categories = 0;
}

// Get recent posts
try {
    $stmt = $pdo->query("SELECT a.*, k.nama_kategori as category_name, u.username FROM artikel a LEFT JOIN kategori k ON a.id_kategori = k.id_kategori LEFT JOIN users u ON a.id_user = u.id ORDER BY a.tanggal DESC LIMIT 5");
    $recent_posts = $stmt->fetchAll();
} catch(PDOException $e) {
    log_error('Recent posts query failed: ' . $e->getMessage());
    $recent_posts = [];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - E-Mading</title>
    <link rel="stylesheet" href="../css/admin-style.css">
    <link rel="stylesheet" href="../css/logo-styles.css">
    <link rel="stylesheet" href="../css/logout-button-enhancement.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
    .notifications {
        position: relative;
        cursor: pointer;
        padding: 10px;
        border-radius: 50%;
        transition: background 0.3s ease;
    }
    .notifications:hover {
        background: rgba(255,255,255,0.1);
    }
    .notification-count {
        position: absolute;
        top: 5px;
        right: 5px;
        background: #e74c3c;
        color: white;
        border-radius: 50%;
        width: 18px;
        height: 18px;
        font-size: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
    }
    .admin-notification-dropdown {
        position: fixed;
        top: 80px;
        right: 20px;
        width: 350px;
        max-height: 400px;
        background: white;
        border-radius: 10px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        z-index: 1000;
        overflow: hidden;
    }
    .notif-header {
        padding: 15px 20px;
        background: #5DADE2;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .notif-header h4 {
        margin: 0;
        font-size: 16px;
    }
    .mark-all-btn {
        background: rgba(255,255,255,0.2);
        color: white;
        border: none;
        padding: 5px 10px;
        border-radius: 5px;
        cursor: pointer;
        font-size: 12px;
    }
    .notif-list {
        max-height: 300px;
        overflow-y: auto;
    }
    .notif-item {
        padding: 15px 20px;
        border-bottom: 1px solid #eee;
        cursor: pointer;
        transition: background 0.3s ease;
    }
    .notif-item:hover {
        background: #f8f9fa;
    }
    .notif-item.unread {
        background: #e3f2fd;
        border-left: 4px solid #2196f3;
    }
    .notif-message {
        font-size: 14px;
        color: #333;
        margin-bottom: 5px;
    }
    .notif-date {
        font-size: 12px;
        color: #666;
    }
    .no-notif {
        padding: 20px;
        text-align: center;
        color: #666;
        font-style: italic;
    }
    @keyframes bounce {
        0%, 20%, 60%, 100% {
            transform: translateY(0);
        }
        40% {
            transform: translateY(-10px);
        }
        80% {
            transform: translateY(-5px);
        }
    }
    .btn-approve {
        background: #27ae60;
        color: white;
        border: none;
        padding: 8px 12px;
        border-radius: 4px;
        cursor: pointer;
        margin-right: 5px;
        transition: all 0.3s ease;
        min-width: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .btn-approve:hover:not(:disabled) {
        background: #219a52;
        transform: translateY(-1px);
    }
    .btn-approve:disabled {
        background: #95a5a6;
        cursor: not-allowed;
    }
    .btn-reject {
        background: #e74c3c;
        color: white;
        border: none;
        padding: 8px 12px;
        border-radius: 4px;
        cursor: pointer;
        margin-right: 5px;
        transition: all 0.3s ease;
        min-width: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .btn-reject:hover:not(:disabled) {
        background: #c0392b;
        transform: translateY(-1px);
    }
    .btn-reject:disabled {
        background: #95a5a6;
        cursor: not-allowed;
    }
    .btn-delete {
        background: #e74c3c;
        color: white;
        border: none;
        padding: 8px 12px;
        border-radius: 4px;
        cursor: pointer;
        transition: all 0.3s ease;
        min-width: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .btn-delete:hover:not(:disabled) {
        background: #c0392b;
        transform: translateY(-1px);
    }
    .btn-delete:disabled {
        background: #95a5a6;
        cursor: not-allowed;
    }
    /* Reject Modal */
    .reject-modal {
        display: none;
        position: fixed;
        z-index: 10000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0,0,0,0.6);
        backdrop-filter: blur(5px);
        animation: fadeIn 0.3s ease;
    }
    
    .reject-modal-content {
        background: white;
        margin: 10% auto;
        padding: 30px;
        border: none;
        border-radius: 16px;
        width: 500px;
        max-width: 90%;
        box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        animation: slideIn 0.3s ease;
    }
    
    @keyframes slideIn {
        from { transform: translateY(-50px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }
    
    .reject-modal h3 {
        margin: 0 0 15px 0;
        color: #2d3748;
        font-size: 20px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .reject-modal h3::before {
        content: '⚠️';
        font-size: 24px;
    }
    
    .reject-modal p {
        color: #718096;
        margin-bottom: 20px;
        font-size: 14px;
    }
    
    .reject-modal textarea {
        width: 100%;
        height: 120px;
        padding: 15px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        resize: vertical;
        font-family: inherit;
        font-size: 14px;
        transition: border-color 0.3s ease;
    }
    
    .reject-modal textarea:focus {
        outline: none;
        border-color: #ff6b6b;
        box-shadow: 0 0 0 3px rgba(255, 107, 107, 0.1);
    }
    
    .reject-modal-buttons {
        display: flex;
        gap: 10px;
        justify-content: flex-end;
        margin-top: 20px;
    }
    
    .reject-modal-buttons button {
        padding: 12px 20px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.3s ease;
        min-width: 100px;
    }
    
    .btn-cancel {
        background: #f7fafc;
        color: #4a5568;
        border: 2px solid #e2e8f0;
    }
    
    .btn-cancel:hover {
        background: #edf2f7;
        transform: translateY(-1px);
    }
    
    .btn-confirm-reject {
        background: linear-gradient(135deg, #ff6b6b, #ee5a24);
        color: white;
        box-shadow: 0 4px 15px rgba(255, 107, 107, 0.3);
    }
    
    .btn-confirm-reject:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(255, 107, 107, 0.4);
    }
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    .section-header h2 {
        margin: 0;
        color: #333;
    }
    .filter-tabs {
        display: flex;
        gap: 10px;
    }
    .filter-btn {
        padding: 8px 16px;
        border: 1px solid #ddd;
        background: white;
        color: #666;
        border-radius: 4px;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .filter-btn.active {
        background: #5DADE2;
        color: white;
        border-color: #5DADE2;
    }
    .filter-btn:hover {
        background: #f8f9fa;
    }
    .filter-btn.active:hover {
        background: #4A9BD1;
    }
    
    /* Loading animation */
    .fa-spinner {
        animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    
    /* Button states */
    button:disabled {
        opacity: 0.7;
        cursor: not-allowed !important;
    }
    
    /* Status badges */
    .status {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .status.published {
        background: #d4edda;
        color: #155724;
    }
    
    .status.pending, .status.draft {
        background: #fff3cd;
        color: #856404;
    }
    
    .status.rejected {
        background: #f8d7da;
        color: #721c24;
    }
    
    .role {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .role.admin {
        background: #ff9f43;
        color: white;
    }
    
    .role.guru {
        background: #667eea;
        color: white;
    }
    
    .role.siswa {
        background: #51cf66;
        color: white;
    }
    
    /* Enhanced tooltips */
    [title] {
        position: relative;
    }
    
    /* Action buttons spacing */
    .post-actions {
        display: flex;
        gap: 5px;
        align-items: center;
    }
    
    /* Table cell alignment */
    table td:last-child {
        text-align: center;
        white-space: nowrap;
    }
    
    /* Success/Error messages */
    .alert {
        padding: 15px;
        margin-bottom: 20px;
        border: 1px solid transparent;
        border-radius: 4px;
    }
    
    .alert-success {
        color: #155724;
        background-color: #d4edda;
        border-color: #c3e6cb;
    }
    
    .alert-danger {
        color: #721c24;
        background-color: #f8d7da;
        border-color: #f5c6cb;
    }
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .filter-btn.active {
        background: #5DADE2;
        color: white;
        border-color: #5DADE2;
    }
    .filter-btn:hover {
        background: #f8f9fa;
    }
    .filter-btn.active:hover {
        background: #4A9BD1;
    }
    
    /* Loading animation */
    .fa-spinner {
        animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    
    /* Button states */
    button:disabled {
        opacity: 0.7;
        cursor: not-allowed !important;
    }
    
    /* Status badges */
    .status-badge {
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .status-badge.published {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    
    .status-badge.rejected {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
    
    .admin-badge {
        background: #ffeaa7;
        color: #2d3436;
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: 1px solid #fdcb6e;
    }
    
    /* Enhanced tooltips */
    [title] {
        position: relative;
    }
    
    /* Action buttons spacing */
    .post-actions {
        display: flex;
        gap: 5px;
        align-items: center;
    }
    
    /* Table cell alignment */
    table td:last-child {
        text-align: center;
        white-space: nowrap;
    }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <img src="../logo.png" alt="Logo E-MADING 666" class="sidebar-logo" onerror="this.style.display='none';">
                <h3>E-MADING 666</h3>
            </div>
            <nav class="sidebar-nav">
                <a href="#dashboard" class="nav-item active" data-section="dashboard">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
                <a href="#posts" class="nav-item" data-section="posts">
                    <i class="fas fa-file-alt"></i>
                    <span>Kelola Postingan</span>
                </a>
                <a href="#categories" class="nav-item" data-section="categories">
                    <i class="fas fa-tags"></i>
                    <span>Kategori</span>
                </a>
                <a href="#users" class="nav-item" data-section="users">
                    <i class="fas fa-users"></i>
                    <span>Pengguna</span>
                </a>
            </nav>
            <div class="sidebar-footer">
                <a href="../logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Keluar</span>
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <header class="header">
                <div class="header-left">
                    <button class="menu-toggle" onclick="toggleSidebar()">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1 id="page-title">Dashboard</h1>
                </div>
                <div class="header-right">
                    <div class="notifications" onclick="toggleAdminNotifications()">
                        <i class="fas fa-bell"></i>
                        <span class="notification-count" id="adminNotifCount">0</span>
                    </div>
                    <div class="user-profile">
                        <img src="../images/admin-pfp.png" alt="Admin">
                        <span><?php echo sanitize_input($_SESSION['username']); ?></span>
                    </div>
                </div>
            </header>

            <!-- Dashboard Section -->
            <section id="dashboard" class="content-section active">
                <div class="content">
                    <div class="stats-grid">
                        <a href="posts.php" class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <div class="stat-info">
                                <h3><?php echo $total_posts; ?></h3>
                                <p>Total Postingan</p>
                            </div>
                        </a>
                        <a href="analytics.php" class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-eye"></i>
                            </div>
                            <div class="stat-info">
                                <h3><?php echo number_format($total_views); ?></h3>
                                <p>Total Views</p>
                            </div>
                        </a>
                        <a href="users.php" class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="stat-info">
                                <h3><?php echo $total_users; ?></h3>
                                <p>Pengguna Aktif</p>
                            </div>
                        </a>
                        <a href="categories.php" class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-tags"></i>
                            </div>
                            <div class="stat-info">
                                <h3><?php echo $total_categories; ?></h3>
                                <p>Kategori</p>
                            </div>
                        </a>
                    </div>

                    <div class="dashboard-content">
                        <div class="recent-posts">
                            <h3>Postingan Terbaru</h3>
                            <div class="post-list">
                                <?php foreach($recent_posts as $post): ?>
                                    <div class="post-item">
                                        <img src="<?php echo sanitize_input($post['foto'] ?? 'https://via.placeholder.com/60'); ?>" alt="Post">
                                        <div class="post-info">
                                            <h4><?php echo sanitize_input($post['judul']); ?></h4>
                                            <p><?php echo sanitize_input(substr($post['isi'], 0, 50)) . '...'; ?></p>
                                            <small>By <?php echo sanitize_input($post['username']); ?> - <?php echo date('d M Y', strtotime($post['tanggal'])); ?> - <?php echo sanitize_input($post['status']); ?></small>
                                        </div>
                                        <div class="post-actions">
                                            <button class="btn-delete" onclick="deleteArticle(<?php echo $post['id_artikel']; ?>, '<?php echo addslashes($post['judul']); ?>')" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="posts" class="content-section">
                <div class="content">
                    <div class="section-header">
                        <h2>Kelola Postingan</h2>
                        <div class="filter-tabs">
                            <button class="filter-btn active" onclick="filterPosts('all')">Semua</button>
                            <button class="filter-btn" onclick="filterPosts('draft')">Menunggu Persetujuan</button>
                            <button class="filter-btn" onclick="filterPosts('published')">Dipublikasi</button>
                            <button class="filter-btn" onclick="filterPosts('rejected')">Ditolak</button>
                        </div>
                    </div>
                    <div class="posts-table">
                        <table>
                            <thead>
                                <tr>
                                    <th>Judul</th>
                                    <th>Penulis</th>
                                    <th>Kategori</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="postsTableBody">
                                <?php 
                                $stmt = $pdo->query("SELECT a.*, k.nama_kategori, u.username FROM artikel a 
                                                     LEFT JOIN kategori k ON a.id_kategori = k.id_kategori 
                                                     LEFT JOIN users u ON a.id_user = u.id 
                                                     ORDER BY a.tanggal DESC");
                                $all_posts = $stmt->fetchAll();
                                foreach($all_posts as $post): ?>
                                <tr data-status="<?php echo $post['status']; ?>">
                                    <td><?php echo sanitize_input($post['judul']); ?></td>
                                    <td><?php echo sanitize_input($post['username']); ?></td>
                                    <td><?php echo sanitize_input($post['nama_kategori']); ?></td>
                                    <td><?php echo date('d M Y', strtotime($post['tanggal'])); ?></td>
                                    <td><span class="status <?php echo $post['status']; ?>"><?php echo ucfirst($post['status']); ?></span></td>
                                    <td>
                                        <div class="post-actions">
                                            <?php if($post['status'] == 'pending' || $post['status'] == 'draft'): ?>
                                                <button class="btn-approve" onclick="approveArticle(<?php echo $post['id_artikel']; ?>)" title="Setujui">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                                <button class="btn-reject" onclick="rejectArticle(<?php echo $post['id_artikel']; ?>, '<?php echo addslashes($post['judul']); ?>')" title="Tolak">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            <?php endif; ?>
                                            <button class="btn-delete" onclick="deleteArticle(<?php echo $post['id_artikel']; ?>, '<?php echo addslashes($post['judul']); ?>')" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <section id="categories" class="content-section">
                <div class="content">
                    <div class="posts-table">
                        <table>
                            <thead>
                                <tr>
                                    <th>Nama Kategori</th>
                                    <th>Jumlah Artikel</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $stmt = $pdo->query("SELECT k.*, COUNT(a.id_artikel) as artikel_count 
                                                     FROM kategori k 
                                                     LEFT JOIN artikel a ON k.id_kategori = a.id_kategori 
                                                     GROUP BY k.id_kategori");
                                $all_categories = $stmt->fetchAll();
                                foreach($all_categories as $category): ?>
                                <tr>
                                    <td><?php echo sanitize_input($category['nama_kategori']); ?></td>
                                    <td><?php echo $category['artikel_count']; ?> artikel</td>
                                    <td>
                                        <button class="btn-delete" onclick="deleteCategory(<?php echo $category['id_kategori']; ?>)" title="Hapus kategori">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <section id="users" class="content-section">
                <div class="content">
                    <div class="posts-table">
                        <table>
                            <thead>
                                <tr>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Bergabung</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
                                $all_users = $stmt->fetchAll();
                                foreach($all_users as $user): ?>
                                <tr>
                                    <td><?php echo sanitize_input($user['username']); ?></td>
                                    <td><?php echo sanitize_input($user['email']); ?></td>
                                    <td><span class="role <?php echo $user['role']; ?>"><?php echo ucfirst($user['role']); ?></span></td>
                                    <td><?php echo date('d M Y', strtotime($user['created_at'])); ?></td>
                                    <td>
                                        <?php if($user['role'] != 'admin'): ?>
                                            <button class="btn-delete" onclick="deleteUser(<?php echo $user['id']; ?>)" title="Hapus pengguna">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        <?php else: ?>
                                            <span class="admin-badge">Admin</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <!-- Admin Notification Dropdown -->
    <div class="admin-notification-dropdown" id="adminNotifDropdown" style="display: none;">
        <div class="notif-header">
            <h4>Notifikasi Terbaru</h4>
            <button onclick="markAllAdminRead()" class="mark-all-btn">Tandai Semua Dibaca</button>
        </div>
        <div class="notif-list" id="adminNotifList">
            <div class="no-notif">Tidak ada notifikasi</div>
        </div>
    </div>



    <script src="../js/admin-script.js"></script>
    <script src="../js/admin-actions.js"></script>
    <script src="../js/logout-confirmation.js"></script>
    <script>
    // Admin notification system
    function toggleAdminNotifications() {
        const dropdown = document.getElementById('adminNotifDropdown');
        dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
    }
    
    function loadAdminNotifications() {
        fetch('../pages/get_notifications.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateAdminNotifBell(data.unread_count);
                updateAdminNotifList(data.notifications);
            }
        })
        .catch(error => console.log('Could not load admin notifications:', error));
    }
    
    function updateAdminNotifBell(count) {
        const countEl = document.getElementById('adminNotifCount');
        if (countEl) {
            const oldCount = parseInt(countEl.textContent) || 0;
            countEl.textContent = count;
            
            if (count > 0) {
                countEl.style.display = 'flex';
                // Animate if new notification
                if (count > oldCount) {
                    countEl.style.animation = 'bounce 0.6s ease';
                    setTimeout(() => {
                        countEl.style.animation = '';
                    }, 600);
                }
            } else {
                countEl.style.display = 'none';
            }
        }
    }
    
    function updateAdminNotifList(notifications) {
        const listEl = document.getElementById('adminNotifList');
        if (!listEl) return;
        
        if (notifications.length === 0) {
            listEl.innerHTML = '<div class="no-notif">Tidak ada notifikasi</div>';
            return;
        }
        
        let html = '';
        notifications.forEach(notif => {
            const date = new Date(notif.created_at).toLocaleDateString('id-ID', {
                year: 'numeric',
                month: 'short',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
            
            // Enhanced message display for admin
            let displayMessage = notif.message;
            if (notif.article_title && notif.author_name) {
                displayMessage = `${notif.message} (Artikel: "${notif.article_title}" oleh ${notif.author_name})`;
            }
            
            html += `
                <div class="notif-item ${notif.is_read ? 'read' : 'unread'}" onclick="markAdminNotifRead(${notif.id_notification})">
                    <div class="notif-message">${displayMessage}</div>
                    <div class="notif-date">${date}</div>
                </div>
            `;
        });
        
        listEl.innerHTML = html;
    }
    
    function markAdminNotifRead(notifId) {
        fetch('../pages/mark_notification_read.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ notification_id: notifId })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) loadAdminNotifications();
        });
    }
    
    function markAllAdminRead() {
        fetch('../pages/mark_notification_read.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ mark_all: true })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                loadAdminNotifications();
            }
        })
        .catch(error => {
            console.log('Could not mark all notifications as read:', error);
            // Fallback to individual marking
            const unreadItems = document.querySelectorAll('.notif-item.unread');
            unreadItems.forEach(item => {
                const onclick = item.getAttribute('onclick');
                if (onclick) {
                    const notifId = onclick.match(/\d+/)[0];
                    markAdminNotifRead(parseInt(notifId));
                }
            });
        });
    }
    
    // Load notifications on page load and every 10 seconds
    document.addEventListener('DOMContentLoaded', function() {
        loadAdminNotifications();
        setInterval(loadAdminNotifications, 10000);
        
        // Show success message if redirected after action
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('success')) {
            showNotification(decodeURIComponent(urlParams.get('success')), 'success');
            // Clean URL
            window.history.replaceState({}, document.title, window.location.pathname);
        }
        if (urlParams.get('error')) {
            showNotification(decodeURIComponent(urlParams.get('error')), 'error');
            // Clean URL
            window.history.replaceState({}, document.title, window.location.pathname);
        }
    });
    
    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        const dropdown = document.getElementById('adminNotifDropdown');
        const bell = document.querySelector('.notifications');
        
        if (dropdown && bell && !dropdown.contains(e.target) && !bell.contains(e.target)) {
            dropdown.style.display = 'none';
        }
    });
    
    // Fixed admin functionality

    

    

    
    function showNotification(message, type = 'info') {
        const existing = document.querySelector('.notification-toast');
        if (existing) existing.remove();
        
        const notification = document.createElement('div');
        notification.className = `notification-toast notification-${type}`;
        notification.innerHTML = `
            <div style="display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
                <span>${message}</span>
            </div>
        `;
        
        notification.style.cssText = `
            position: fixed; top: 20px; right: 20px; z-index: 10000;
            background: ${type === 'success' ? '#d4edda' : '#f8d7da'};
            color: ${type === 'success' ? '#155724' : '#721c24'};
            padding: 15px 20px; border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            border-left: 4px solid ${type === 'success' ? '#28a745' : '#dc3545'};
            animation: slideInRight 0.3s ease;
        `;
        
        document.body.appendChild(notification);
        setTimeout(() => {
            notification.style.animation = 'slideOutRight 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }
    
    // Add CSS animations
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes slideOutRight {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(100%); opacity: 0; }
        }
    `;
    document.head.appendChild(style);
    

    
    // Edit article function
    function editArticle(articleId) {
        window.location.href = 'edit_post.php?id=' + articleId;
    }
    
    // Filter posts function
    function filterPosts(status) {
        const rows = document.querySelectorAll('#postsTableBody tr');
        const buttons = document.querySelectorAll('.filter-btn');
        
        // Update active button
        buttons.forEach(btn => btn.classList.remove('active'));
        
        // Find and activate the clicked button
        buttons.forEach(btn => {
            if(btn.textContent.includes('Semua') && status === 'all') btn.classList.add('active');
            if(btn.textContent.includes('Menunggu') && status === 'draft') btn.classList.add('active');
            if(btn.textContent.includes('Dipublikasi') && status === 'published') btn.classList.add('active');
            if(btn.textContent.includes('Ditolak') && status === 'rejected') btn.classList.add('active');
        });
        
        // Filter rows
        rows.forEach(row => {
            const rowStatus = row.getAttribute('data-status');
            if (status === 'all' || rowStatus === status) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
    

    

    
    function addCategory() {
        const name = prompt('Masukkan nama kategori baru:');
        if (!name || !name.trim()) {
            alert('Nama kategori harus diisi!');
            return;
        }
        
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'add_category.php';
        form.innerHTML = `<input type="hidden" name="category_name" value="${name.trim()}">`;
        document.body.appendChild(form);
        form.submit();
    }
    
    function editCategory(categoryId, currentName) {
        const newName = prompt('Edit nama kategori:', currentName);
        if (!newName || !newName.trim() || newName.trim() === currentName) {
            return;
        }
        
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'edit_category.php';
        form.innerHTML = `
            <input type="hidden" name="category_id" value="${categoryId}">
            <input type="hidden" name="category_name" value="${newName.trim()}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
    
    function addUser() {
        window.location.href = 'add_user.php';
    }
    
    function editUser(userId) {
        window.location.href = `edit_user.php?id=${userId}`;
    }
    
    function resetPassword(userId) {
        if (!confirm('Reset password pengguna ini ke default (123456)?')) return;
        
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'reset_password.php';
        form.innerHTML = `<input type="hidden" name="user_id" value="${userId}">`;
        document.body.appendChild(form);
        form.submit();
    }
    </script>
</body>
</html>