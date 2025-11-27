<?php
session_start();
require_once 'config/database.php';

$page_title = 'E-Mading - Electronic Magazine';
$current_page = 'home';

// Get artikel from database with like counts (only published articles)
try {
    $stmt = $pdo->query("SELECT a.*, k.nama_kategori, u.username, 
                        (SELECT COUNT(*) FROM likes l WHERE l.id_artikel = a.id_artikel) as like_count
                        FROM artikel a 
                        LEFT JOIN kategori k ON a.id_kategori = k.id_kategori 
                        LEFT JOIN users u ON a.id_user = u.id 
                        WHERE a.status = 'published'
                        ORDER BY a.tanggal DESC LIMIT 6");
    $posts = $stmt->fetchAll();
} catch(PDOException $e) {
    $posts = [];
}

// Get categories with post count
try {
    $stmt = $pdo->query("SELECT k.*, COUNT(a.id_artikel) as post_count FROM kategori k 
                        LEFT JOIN artikel a ON k.id_kategori = a.id_kategori AND a.status = 'published'
                        GROUP BY k.id_kategori");
    $categories = $stmt->fetchAll();
} catch(PDOException $e) {
    $categories = [];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="css/emading.css">
    <link rel="stylesheet" href="css/home-style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; overflow: hidden; }
        
        .page-navigation {
            position: fixed;
            right: 30px;
            top: 50%;
            transform: translateY(-50%);
            z-index: 1000;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 20px;
        }
        
        .nav-dots {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        
        .dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.5);
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid rgba(255, 255, 255, 0.8);
        }
        
        .dot.active {
            background: #5DADE2;
            transform: scale(1.3);
            box-shadow: 0 0 10px rgba(93, 173, 226, 0.5);
        }
        
        .page-counter {
            background: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .pages-container {
            position: relative;
            height: 100vh;
            overflow: hidden;
        }
        
        .page-section {
            display: none;
            height: 100vh;
            width: 100%;
            position: absolute;
            top: 0;
            left: 0;
            overflow-y: auto;
        }
        
        .page-section.active {
            display: block;
        }
        
        .page-section > div {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 80px 20px;
        }
        
        #page1 > div { background: linear-gradient(135deg, #5DADE2 0%, #3498DB 100%); }
        #page2 > div { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        #page3 > div { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        #page4 > div { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); }
        #page5 > div { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
        #page6 > div { background: linear-gradient(135deg, #5DADE2 0%, #3498DB 100%); }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            width: 100%;
        }
        
        .section-header-modern {
            text-align: center;
            margin-bottom: 50px;
            color: white;
        }
        
        .section-header-modern h2 {
            font-size: 3rem;
            margin-bottom: 15px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }
        
        .hero-content {
            text-align: center;
            color: white;
        }
        
        .hero-badge {
            background: rgba(255,255,255,0.2);
            padding: 10px 20px;
            border-radius: 25px;
            display: inline-block;
            margin-bottom: 30px;
        }
        
        .hero h1 {
            font-size: 4rem;
            margin-bottom: 20px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }
        
        .hero h2 {
            font-size: 2rem;
            margin-bottom: 20px;
            opacity: 0.9;
        }
        
        .cta-btn {
            padding: 15px 30px;
            background: rgba(255,255,255,0.2);
            color: white;
            border: 2px solid white;
            border-radius: 25px;
            cursor: pointer;
            font-size: 16px;
            margin: 20px 0;
            transition: all 0.3s ease;
        }
        
        .cta-btn:hover {
            background: white;
            color: #5DADE2;
        }
        
        .hero-stats {
            display: flex;
            justify-content: center;
            gap: 50px;
            margin-top: 50px;
        }
        
        .stat {
            text-align: center;
        }
        
        .stat .number {
            font-size: 2.5rem;
            font-weight: bold;
            display: block;
        }
        
        .quick-access-grid, .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }
        
        .quick-item, .category-card {
            background: rgba(255,255,255,0.9);
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .quick-item:hover, .category-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }
        
        .quick-item i, .category-card i {
            font-size: 3rem;
            margin-bottom: 20px;
            color: #5DADE2;
        }
        
        .posts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }
        
        .post-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .post-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        
        .post-content {
            padding: 20px;
        }
        
        .stats-overview {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }
        
        .stat-item {
            background: white;
            padding: 40px 30px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .stat-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            background: linear-gradient(135deg, #5DADE2, #3498DB);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
        }
        
        .about-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
        }
        
        .about-text {
            color: white;
        }
        
        .about-text h2 {
            font-size: 3rem;
            margin-bottom: 30px;
        }
        
        .features {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-top: 30px;
        }
        
        .feature {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        @media (max-width: 768px) {
            .hero h1 { font-size: 2.5rem; }
            .hero h2 { font-size: 1.5rem; }
            .section-header-modern h2 { font-size: 2rem; }
            .hero-stats { flex-direction: column; gap: 20px; }
            .about-content { grid-template-columns: 1fr; }
            .quick-access-grid, .category-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<!-- Navigation Dots -->
<div class="page-navigation">
    <div class="nav-dots">
        <span class="dot active" data-page="1"></span>
        <span class="dot" data-page="2"></span>
        <span class="dot" data-page="3"></span>
        <span class="dot" data-page="4"></span>
        <span class="dot" data-page="5"></span>
        <span class="dot" data-page="6"></span>
    </div>
    <div class="page-counter">
        <span id="currentPage">1</span> / 6
    </div>
</div>

<!-- Main Container -->
<div class="pages-container">

<!-- Page 1: Hero Section -->
<section class="page-section active" id="page1">
    <div>
        <div class="container">
            <div class="hero-content">
                <div class="hero-badge">
                    <i class="fas fa-graduation-cap"></i>
                    <span>E-MADING 666</span>
                </div>
                <h1>E-Mading Digital</h1>
                <h2>Platform Informasi Sekolah Modern</h2>
                <p>Akses informasi terkini, berita sekolah, dan pengumuman penting dalam satu platform yang mudah digunakan</p>
                <button class="cta-btn" onclick="goToPage(4)">
                    <i class="fas fa-newspaper"></i>
                    Baca Artikel
                </button>
                <div class="hero-stats">
                    <div class="stat">
                        <span class="number"><?php echo count($posts); ?>+</span>
                        <span class="label">Artikel</span>
                    </div>
                    <div class="stat">
                        <span class="number"><?php echo count($categories); ?></span>
                        <span class="label">Kategori</span>
                    </div>
                    <div class="stat">
                        <span class="number">24/7</span>
                        <span class="label">Online</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Page 2: Quick Access -->
<section class="page-section" id="page2">
    <div>
        <div class="container">
            <div class="section-header-modern">
                <h2>Akses Cepat</h2>
                <p>Navigasi mudah ke berbagai fitur E-Mading</p>
            </div>
            <div class="quick-access-grid">
                <div class="quick-item" onclick="goToPage(4)">
                    <i class="fas fa-newspaper"></i>
                    <h3>Semua Artikel</h3>
                    <p>Baca semua artikel terbaru</p>
                </div>
                <div class="quick-item" onclick="goToPage(3)">
                    <i class="fas fa-th-large"></i>
                    <h3>Kategori</h3>
                    <p>Jelajahi berdasarkan kategori</p>
                </div>
                <div class="quick-item" onclick="goToPage(6)">
                    <i class="fas fa-info-circle"></i>
                    <h3>Tentang Kami</h3>
                    <p>Pelajari lebih lanjut</p>
                </div>
                <div class="quick-item" onclick="window.location.href='login.php'">
                    <i class="fas fa-sign-in-alt"></i>
                    <h3>Login</h3>
                    <p>Akses dashboard Anda</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Page 3: Categories -->
<section class="page-section" id="page3">
    <div>
        <div class="container">
            <div class="section-header-modern">
                <h2>Kategori Populer</h2>
                <p>Temukan artikel berdasarkan minat Anda</p>
            </div>
            <div class="category-grid">
                <?php if(!empty($categories)): ?>
                    <?php foreach($categories as $category): ?>
                        <div class="category-card" onclick="goToPage(4)">
                            <i class="fas fa-folder"></i>
                            <h3><?php echo htmlspecialchars($category['nama_kategori']); ?></h3>
                            <p><?php echo $category['post_count']; ?> artikel</p>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="category-card">
                        <i class="fas fa-graduation-cap"></i>
                        <h3>Akademik</h3>
                        <p>0 artikel</p>
                    </div>
                    <div class="category-card">
                        <i class="fas fa-trophy"></i>
                        <h3>Ekstrakurikuler</h3>
                        <p>0 artikel</p>
                    </div>
                    <div class="category-card">
                        <i class="fas fa-bullhorn"></i>
                        <h3>Pengumuman</h3>
                        <p>0 artikel</p>
                    </div>
                    <div class="category-card">
                        <i class="fas fa-newspaper"></i>
                        <h3>Berita</h3>
                        <p>0 artikel</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Page 4: Posts -->
<section class="page-section" id="page4">
    <div>
        <div class="container">
            <div class="section-header-modern">
                <h2>Artikel Terbaru</h2>
                <p>Informasi dan berita terkini dari sekolah</p>
            </div>
            <div class="posts-grid">
                <?php if(!empty($posts)): ?>
                    <?php foreach($posts as $post): ?>
                        <article class="post-card">
                            <img src="<?php echo $post['foto'] ? htmlspecialchars($post['foto']) : 'https://via.placeholder.com/400x250'; ?>" alt="<?php echo htmlspecialchars($post['judul']); ?>">
                            <div class="post-content">
                                <h3><?php echo htmlspecialchars($post['judul']); ?></h3>
                                <p><?php echo htmlspecialchars(substr($post['isi'], 0, 100)) . '...'; ?></p>
                                <small><?php echo htmlspecialchars($post['username']); ?> - <?php echo date('d M Y', strtotime($post['tanggal'])); ?></small>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="color: white; text-align: center;">Belum ada artikel tersedia.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Page 5: Statistics -->
<section class="page-section" id="page5">
    <div>
        <div class="container">
            <div class="section-header-modern">
                <h2>Statistik E-Mading</h2>
                <p>Data dan informasi sistem secara real-time</p>
            </div>
            <div class="stats-overview">
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <h3><?php echo count($posts); ?></h3>
                    <p>Total Artikel</p>
                </div>
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3><?php 
                    try {
                        $stmt = $pdo->query("SELECT COUNT(*) as total FROM users");
                        echo $stmt->fetch()['total'];
                    } catch(PDOException $e) {
                        echo '0';
                    }
                    ?></h3>
                    <p>Total Pengguna</p>
                </div>
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-tags"></i>
                    </div>
                    <h3><?php echo count($categories); ?></h3>
                    <p>Kategori Aktif</p>
                </div>
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3><?php 
                    try {
                        $stmt = $pdo->query("SELECT COUNT(*) as total FROM likes");
                        echo $stmt->fetch()['total'];
                    } catch(PDOException $e) {
                        echo '0';
                    }
                    ?></h3>
                    <p>Total Likes</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Page 6: About -->
<section class="page-section" id="page6">
    <div>
        <div class="container">
            <div class="about-content">
                <div class="about-text">
                    <h2>Tentang E-Mading 666</h2>
                    <p>E-Mading adalah platform digital yang memungkinkan sekolah untuk berbagi informasi, berita, dan pengumuman secara elektronik. Dengan desain yang modern dan user-friendly, E-Mading memudahkan siswa, guru, dan orang tua untuk mengakses informasi terkini.</p>
                    <div class="features">
                        <div class="feature">
                            <i class="fas fa-mobile-alt"></i>
                            <span>Responsive Design</span>
                        </div>
                        <div class="feature">
                            <i class="fas fa-clock"></i>
                            <span>Update Real-time</span>
                        </div>
                        <div class="feature">
                            <i class="fas fa-search"></i>
                            <span>Pencarian Mudah</span>
                        </div>
                        <div class="feature">
                            <i class="fas fa-users"></i>
                            <span>Multi User</span>
                        </div>
                    </div>
                </div>
                <div class="about-image">
                    <img src="https://via.placeholder.com/500x400/667eea/ffffff?text=E-MADING+666" alt="E-Mading 666" style="width: 100%; border-radius: 15px;">
                </div>
            </div>
        </div>
    </div>
</section>

</div>

<script>
let currentPage = 1;
const totalPages = 6;

function goToPage(pageNumber) {
    if (pageNumber < 1 || pageNumber > totalPages) return;
    
    document.querySelector('.page-section.active').classList.remove('active');
    document.getElementById(`page${pageNumber}`).classList.add('active');
    
    document.querySelector('.dot.active').classList.remove('active');
    document.querySelector(`[data-page="${pageNumber}"]`).classList.add('active');
    
    document.getElementById('currentPage').textContent = pageNumber;
    currentPage = pageNumber;
}

function nextPage() {
    if (currentPage < totalPages) {
        goToPage(currentPage + 1);
    }
}

function prevPage() {
    if (currentPage > 1) {
        goToPage(currentPage - 1);
    }
}

document.addEventListener('DOMContentLoaded', function() {
    // Navigation dots
    document.querySelectorAll('.dot').forEach(dot => {
        dot.addEventListener('click', function() {
            const pageNumber = parseInt(this.getAttribute('data-page'));
            goToPage(pageNumber);
        });
    });
    
    // Keyboard navigation
    document.addEventListener('keydown', function(e) {
        if (e.key === 'ArrowRight' || e.key === ' ') {
            e.preventDefault();
            nextPage();
        } else if (e.key === 'ArrowLeft') {
            e.preventDefault();
            prevPage();
        } else if (e.key >= '1' && e.key <= '6') {
            e.preventDefault();
            goToPage(parseInt(e.key));
        }
    });
    
    // Touch/swipe support
    let startX = 0;
    let endX = 0;
    
    document.addEventListener('touchstart', function(e) {
        startX = e.touches[0].clientX;
    });
    
    document.addEventListener('touchend', function(e) {
        endX = e.changedTouches[0].clientX;
        const threshold = 50;
        const diff = startX - endX;
        
        if (Math.abs(diff) > threshold) {
            if (diff > 0) {
                nextPage();
            } else {
                prevPage();
            }
        }
    });
});
</script>

</body>
</html>