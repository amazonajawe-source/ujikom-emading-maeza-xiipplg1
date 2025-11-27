<?php
session_start();
require_once 'config/database.php';

$page_title = 'Semua Postingan - E-Mading';
$current_page = 'posts';

// Get all artikel from database
try {
    $stmt = $pdo->query("SELECT a.*, k.nama_kategori, u.username FROM artikel a 
                        LEFT JOIN kategori k ON a.id_kategori = k.id_kategori 
                        LEFT JOIN users u ON a.id_user = u.id 
                        WHERE a.status = 'published' ORDER BY a.tanggal DESC");
    $posts = $stmt->fetchAll();
} catch(PDOException $e) {
    $posts = [];
}

// Get categories
try {
    $stmt = $pdo->query("SELECT k.*, COUNT(a.id_artikel) as post_count FROM kategori k 
                        LEFT JOIN artikel a ON k.id_kategori = a.id_kategori AND a.status = 'published'
                        GROUP BY k.id_kategori");
    $categories = $stmt->fetchAll();
} catch(PDOException $e) {
    $categories = [];
}

include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero" style="padding: 120px 0 80px; background: linear-gradient(135deg, #5DADE2 0%, #3498DB 100%); position: relative; overflow: hidden;">
    <div class="container" style="position: relative; z-index: 2;">
        <div class="hero-content" style="text-align: center; color: white;">
            <div class="hero-badge" style="display: inline-flex; align-items: center; gap: 8px; background: rgba(255,255,255,0.2); padding: 8px 20px; border-radius: 25px; margin-bottom: 20px; font-size: 14px; backdrop-filter: blur(10px);">
                <i class="fas fa-newspaper"></i>
                <span>Semua Artikel</span>
            </div>
            <h1 style="font-size: 48px; font-weight: 800; margin-bottom: 20px; background: linear-gradient(45deg, #fff, #ffd700); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Semua Postingan</h1>
            <p style="font-size: 20px; opacity: 0.9; max-width: 600px; margin: 0 auto 40px;">Jelajahi semua artikel dan informasi terbaru dari E-Mading</p>
            <div class="hero-stats" style="display: flex; justify-content: center; gap: 40px; margin-top: 30px;">
                <div class="stat" style="text-align: center;">
                    <span class="number" style="display: block; font-size: 32px; font-weight: 700; color: #ffd700; margin-bottom: 5px;"><?php echo count($posts); ?></span>
                    <span class="label" style="font-size: 14px; opacity: 0.8;">Total Artikel</span>
                </div>
                <div class="stat" style="text-align: center;">
                    <span class="number" style="display: block; font-size: 32px; font-weight: 700; color: #ffd700; margin-bottom: 5px;"><?php echo count($categories); ?></span>
                    <span class="label" style="font-size: 14px; opacity: 0.8;">Kategori</span>
                </div>
            </div>
        </div>
    </div>
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="%23ffffff" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="%23ffffff" opacity="0.1"/><circle cx="50" cy="10" r="1" fill="%23ffffff" opacity="0.1"/><circle cx="10" cy="90" r="1" fill="%23ffffff" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>'); opacity: 0.3;"></div>
</section>

<!-- Filter Section -->
<section style="background: white; padding: 40px 0; box-shadow: 0 2px 10px rgba(0,0,0,0.1); position: sticky; top: 80px; z-index: 100;">
    <div class="container">
        <div class="section-header" style="text-align: center;">
            <h2 style="font-size: 28px; margin-bottom: 30px; color: #2c3e50;">Filter Berdasarkan Kategori</h2>
            <div class="filter-tabs" style="display: flex; justify-content: center; gap: 15px; flex-wrap: wrap;">
                <button class="filter-tab active" data-filter="all" style="background: #5DADE2; color: white; border: none; padding: 12px 24px; border-radius: 25px; cursor: pointer; font-weight: 500; transition: all 0.3s ease; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-th-large"></i>
                    Semua (<?php echo count($posts); ?>)
                </button>
                <?php foreach($categories as $category): ?>
                    <button class="filter-tab" data-filter="<?php echo htmlspecialchars(strtolower($category['nama_kategori'])); ?>" style="background: transparent; color: #5DADE2; border: 2px solid #5DADE2; padding: 12px 24px; border-radius: 25px; cursor: pointer; font-weight: 500; transition: all 0.3s ease; display: flex; align-items: center; gap: 8px;">
                        <?php
                        $icons = [
                            'akademik' => 'fas fa-graduation-cap',
                            'ekstrakurikuler' => 'fas fa-trophy',
                            'pengumuman' => 'fas fa-bullhorn',
                            'berita' => 'fas fa-newspaper',
                            'olahraga' => 'fas fa-running',
                            'teknologi' => 'fas fa-laptop-code'
                        ];
                        $icon = $icons[strtolower($category['nama_kategori'])] ?? 'fas fa-folder';
                        ?>
                        <i class="<?php echo $icon; ?>"></i>
                        <?php echo htmlspecialchars($category['nama_kategori']); ?> (<?php echo $category['post_count']; ?>)
                    </button>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Posts Section -->
<section class="posts" style="padding: 60px 0 80px; background: #f8f9fa;">
    <div class="container">
        
        <div class="posts-grid" id="postsGrid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 30px;">
            <?php if(!empty($posts)): ?>
                <?php foreach($posts as $post): ?>
                    <article class="post-card" data-category="<?php echo htmlspecialchars(strtolower($post['nama_kategori'] ?? 'akademik')); ?>" style="background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); transition: all 0.3s ease; border: 1px solid #f0f0f0;">
                        <div style="position: relative; overflow: hidden;">
                            <img src="<?php echo htmlspecialchars($post['foto'] ?? 'https://via.placeholder.com/400x250/667eea/ffffff?text=E-Mading'); ?>" alt="<?php echo htmlspecialchars($post['judul']); ?>" style="width: 100%; height: 250px; object-fit: cover; transition: transform 0.3s ease;">
                            <div style="position: absolute; top: 15px; left: 15px;">
                                <span class="category" style="background: rgba(93, 173, 226, 0.9); color: white; padding: 6px 15px; border-radius: 20px; font-size: 12px; font-weight: 600; backdrop-filter: blur(10px); display: flex; align-items: center; gap: 5px;">
                                    <?php
                                    $icons = [
                                        'akademik' => 'fas fa-graduation-cap',
                                        'ekstrakurikuler' => 'fas fa-trophy',
                                        'pengumuman' => 'fas fa-bullhorn',
                                        'berita' => 'fas fa-newspaper',
                                        'olahraga' => 'fas fa-running',
                                        'teknologi' => 'fas fa-laptop-code'
                                    ];
                                    $icon = $icons[strtolower($post['nama_kategori'] ?? 'akademik')] ?? 'fas fa-folder';
                                    ?>
                                    <i class="<?php echo $icon; ?>"></i>
                                    <?php echo htmlspecialchars($post['nama_kategori'] ?? 'Akademik'); ?>
                                </span>
                            </div>
                        </div>
                        <div class="post-content" style="padding: 25px;">
                            <div class="post-meta" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                                <span class="date" style="color: #7f8c8d; font-size: 14px; display: flex; align-items: center; gap: 5px;">
                                    <i class="fas fa-calendar-alt"></i>
                                    <?php echo date('d M Y', strtotime($post['tanggal'])); ?>
                                </span>
                            </div>
                            <h3 style="font-size: 20px; margin-bottom: 15px; color: #2c3e50; line-height: 1.4; font-weight: 600;"><?php echo htmlspecialchars($post['judul']); ?></h3>
                            <p style="color: #7f8c8d; margin-bottom: 20px; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.6;"><?php echo htmlspecialchars(substr($post['isi'], 0, 150)) . '...'; ?></p>
                            <div class="post-stats" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-top: 15px; border-top: 1px solid #f0f0f0;">
                                <span style="color: #7f8c8d; font-size: 14px; display: flex; align-items: center; gap: 8px;">
                                    <i class="fas fa-user-circle"></i> 
                                    <?php echo htmlspecialchars($post['username']); ?>
                                </span>
                                <span style="color: #7f8c8d; font-size: 14px; display: flex; align-items: center; gap: 5px;">
                                    <i class="fas fa-eye"></i>
                                    <?php echo rand(50, 500); ?>
                                </span>
                            </div>
                            <a href="show_artikel.php?id=<?php echo $post['id_artikel']; ?>" class="read-more" style="background: linear-gradient(135deg, #5DADE2, #3498DB); color: white; border: none; padding: 12px 25px; border-radius: 25px; cursor: pointer; font-weight: 500; transition: all 0.3s ease; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; width: 100%; justify-content: center;">
                                <i class="fas fa-arrow-right"></i>
                                Baca Selengkapnya
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-posts" style="grid-column: 1 / -1; text-align: center; padding: 60px 20px; background: white; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    <i class="fas fa-file-alt" style="font-size: 64px; color: #bdc3c7; margin-bottom: 20px;"></i>
                    <h3 style="color: #2c3e50; margin-bottom: 10px;">Belum Ada Postingan</h3>
                    <p style="color: #7f8c8d;">Postingan akan muncul di sini setelah dipublikasi.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<style>
.post-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15) !important;
}

.post-card:hover img {
    transform: scale(1.05);
}

.filter-tab:hover {
    background: #5DADE2 !important;
    color: white !important;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(93, 173, 226, 0.3);
}

.filter-tab.active {
    background: #5DADE2 !important;
    color: white !important;
    box-shadow: 0 5px 15px rgba(93, 173, 226, 0.3);
}

.read-more:hover {
    background: linear-gradient(135deg, #3498DB, #6a5acd) !important;
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(93, 173, 226, 0.3);
}

@media (max-width: 768px) {
    .hero-stats {
        gap: 20px !important;
    }
    
    .filter-tabs {
        gap: 10px !important;
    }
    
    .filter-tab {
        padding: 10px 16px !important;
        font-size: 14px;
    }
    
    .posts-grid {
        grid-template-columns: 1fr !important;
    }
}
</style>

<script>
// Filter functionality with smooth animations
document.querySelectorAll('.filter-tab').forEach(tab => {
    tab.addEventListener('click', function() {
        // Remove active class from all tabs
        document.querySelectorAll('.filter-tab').forEach(t => {
            t.classList.remove('active');
            t.style.background = 'transparent';
            t.style.color = '#5DADE2';
        });
        
        // Add active class to clicked tab
        this.classList.add('active');
        this.style.background = '#5DADE2';
        this.style.color = 'white';
        
        const filter = this.getAttribute('data-filter');
        const posts = document.querySelectorAll('.post-card');
        
        // Add fade out effect
        posts.forEach(post => {
            post.style.opacity = '0';
            post.style.transform = 'translateY(20px)';
        });
        
        // Filter and fade in after delay
        setTimeout(() => {
            posts.forEach(post => {
                if(filter === 'all' || post.getAttribute('data-category') === filter) {
                    post.style.display = 'block';
                    setTimeout(() => {
                        post.style.opacity = '1';
                        post.style.transform = 'translateY(0)';
                    }, 100);
                } else {
                    post.style.display = 'none';
                }
            });
        }, 200);
    });
});

// Add transition styles
document.querySelectorAll('.post-card').forEach(card => {
    card.style.transition = 'all 0.3s ease, opacity 0.4s ease, transform 0.4s ease';
});

// Check for category parameter in URL
const urlParams = new URLSearchParams(window.location.search);
const categoryParam = urlParams.get('category');
if(categoryParam) {
    const targetTab = document.querySelector(`[data-filter="${categoryParam}"]`);
    if(targetTab) {
        setTimeout(() => targetTab.click(), 500);
    }
}

// Add loading animation on page load
window.addEventListener('load', function() {
    const cards = document.querySelectorAll('.post-card');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        setTimeout(() => {
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });
});
</script>

<?php include 'includes/footer.php'; ?>