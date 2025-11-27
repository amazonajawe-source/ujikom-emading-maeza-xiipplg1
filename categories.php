<?php
session_start();
require_once 'config/database.php';

$page_title = 'Kategori - E-Mading';
$current_page = 'categories';

// Get categories with post count
try {
    $stmt = $pdo->query("SELECT k.*, COUNT(a.id_artikel) as post_count FROM kategori k 
                        LEFT JOIN artikel a ON k.id_kategori = a.id_kategori AND a.status = 'published'
                        GROUP BY k.id_kategori ORDER BY k.nama_kategori");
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
                <i class="fas fa-th-large"></i>
                <span>Kategori Artikel</span>
            </div>
            <h1 style="font-size: 48px; font-weight: 800; margin-bottom: 20px; background: linear-gradient(45deg, #fff, #ffd700); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Kategori Artikel</h1>
            <p style="font-size: 20px; opacity: 0.9; max-width: 600px; margin: 0 auto 40px;">Temukan artikel berdasarkan kategori yang Anda minati</p>
            <div class="hero-stats" style="display: flex; justify-content: center; gap: 40px; margin-top: 30px;">
                <div class="stat" style="text-align: center;">
                    <span class="number" style="display: block; font-size: 32px; font-weight: 700; color: #ffd700; margin-bottom: 5px;"><?php echo count($categories); ?></span>
                    <span class="label" style="font-size: 14px; opacity: 0.8;">Kategori Tersedia</span>
                </div>
                <div class="stat" style="text-align: center;">
                    <span class="number" style="display: block; font-size: 32px; font-weight: 700; color: #ffd700; margin-bottom: 5px;"><?php echo array_sum(array_column($categories, 'post_count')); ?></span>
                    <span class="label" style="font-size: 14px; opacity: 0.8;">Total Artikel</span>
                </div>
            </div>
        </div>
    </div>
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="%23ffffff" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="%23ffffff" opacity="0.1"/><circle cx="50" cy="10" r="1" fill="%23ffffff" opacity="0.1"/><circle cx="10" cy="90" r="1" fill="%23ffffff" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>'); opacity: 0.3;"></div>
</section>

<!-- Categories Section -->
<section class="categories" style="padding: 60px 0 80px; background: #f8f9fa;">
    <div class="container">
        <div class="section-header-modern" style="text-align: center; margin-bottom: 60px;">
            <h2 style="font-size: 36px; font-weight: 700; color: #2c3e50; margin-bottom: 15px;">Jelajahi Berdasarkan Kategori</h2>
            <p style="font-size: 18px; color: #7f8c8d; max-width: 500px; margin: 0 auto;">Pilih kategori yang menarik untuk menemukan artikel yang sesuai dengan minat Anda</p>
        </div>
        
        <div class="category-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
            <?php if(!empty($categories)): ?>
                <?php foreach($categories as $index => $category): ?>
                    <div class="category-card" data-category="<?php echo strtolower($category['nama_kategori']); ?>" style="background: white; padding: 40px 30px; border-radius: 20px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.1); transition: all 0.4s ease; cursor: pointer; border: 1px solid #f0f0f0; position: relative; overflow: hidden;">
                        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 4px; background: linear-gradient(135deg, #5DADE2, #3498DB);"></div>
                        
                        <div class="category-icon" style="margin-bottom: 25px; position: relative;">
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
                            
                            $colors = ['#5DADE2', '#3498DB', '#f093fb', '#f5576c', '#4facfe', '#00f2fe'];
                            $color = $colors[$index % count($colors)];
                            ?>
                            <div style="width: 80px; height: 80px; background: linear-gradient(135deg, <?php echo $color; ?>, <?php echo $colors[($index + 1) % count($colors)]; ?>); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; box-shadow: 0 10px 25px rgba(93, 173, 226, 0.3);">
                                <i class="<?php echo $icon; ?>" style="font-size: 32px; color: white;"></i>
                            </div>
                        </div>
                        
                        <h3 style="font-size: 24px; margin-bottom: 15px; color: #2c3e50; font-weight: 600;"><?php echo htmlspecialchars($category['nama_kategori']); ?></h3>
                        
                        <div class="post-count" style="background: #f8f9fa; padding: 8px 16px; border-radius: 20px; display: inline-flex; align-items: center; gap: 8px; margin-bottom: 20px; color: #5DADE2; font-weight: 500;">
                            <i class="fas fa-file-alt"></i>
                            <span><?php echo $category['post_count']; ?> artikel</span>
                        </div>
                        
                        <div class="category-description" style="color: #7f8c8d; font-size: 14px; line-height: 1.6; margin-bottom: 25px;">
                            <?php
                            $descriptions = [
                                'Akademik' => 'Informasi seputar kegiatan akademik, pembelajaran, dan prestasi siswa di bidang pendidikan',
                                'Ekstrakurikuler' => 'Kegiatan ekstrakurikuler, kompetisi, dan prestasi siswa di luar jam pelajaran',
                                'Pengumuman' => 'Pengumuman resmi dari sekolah terkait kebijakan dan informasi penting',
                                'Berita' => 'Berita terkini seputar kegiatan sekolah dan perkembangan pendidikan',
                                'Olahraga' => 'Kegiatan olahraga, kompetisi, dan prestasi di bidang atletik',
                                'Teknologi' => 'Informasi teknologi, inovasi, dan perkembangan digital di sekolah'
                            ];
                            echo $descriptions[$category['nama_kategori']] ?? 'Artikel dalam kategori ini';
                            ?>
                        </div>
                        
                        <div class="category-action" style="display: flex; align-items: center; justify-content: center; gap: 8px; color: #5DADE2; font-weight: 500; transition: all 0.3s ease;">
                            <span>Lihat Artikel</span>
                            <i class="fas fa-arrow-right" style="transition: transform 0.3s ease;"></i>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="category-card" style="background: white; padding: 60px 30px; border-radius: 20px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.1); grid-column: 1 / -1;">
                    <div style="width: 80px; height: 80px; background: #f8f9fa; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                        <i class="fas fa-folder-open" style="font-size: 32px; color: #bdc3c7;"></i>
                    </div>
                    <h3 style="color: #2c3e50; margin-bottom: 10px;">Belum Ada Kategori</h3>
                    <p style="color: #7f8c8d;">Kategori akan muncul setelah ada artikel yang dipublikasi</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<style>
.category-card:hover {
    transform: translateY(-15px) scale(1.02);
    box-shadow: 0 25px 50px rgba(0,0,0,0.15) !important;
}

.category-card:hover .category-action {
    color: #3498DB;
}

.category-card:hover .category-action i {
    transform: translateX(5px);
}

.category-card:hover .category-icon div {
    transform: scale(1.1) rotate(5deg);
    box-shadow: 0 15px 35px rgba(93, 173, 226, 0.4) !important;
}

@media (max-width: 768px) {
    .hero-stats {
        gap: 20px !important;
    }
    
    .category-grid {
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)) !important;
        gap: 20px !important;
    }
    
    .category-card {
        padding: 30px 20px !important;
    }
}

.category-card {
    animation: fadeInUp 0.6s ease forwards;
    opacity: 0;
    transform: translateY(30px);
}

@keyframes fadeInUp {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>

<script>
// Add click functionality to category cards with smooth transition
document.querySelectorAll('.category-card').forEach((card, index) => {
    // Stagger animation
    card.style.animationDelay = `${index * 0.1}s`;
    
    card.addEventListener('click', function() {
        if (this.dataset.category) {
            // Add loading effect
            this.style.transform = 'scale(0.95)';
            this.style.opacity = '0.7';
            
            setTimeout(() => {
                const categoryName = this.dataset.category;
                window.location.href = `posts.php?category=${categoryName}`;
            }, 200);
        }
    });
    
    // Add hover sound effect (optional)
    card.addEventListener('mouseenter', function() {
        this.style.transition = 'all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275)';
    });
    
    card.addEventListener('mouseleave', function() {
        this.style.transition = 'all 0.3s ease';
    });
});

// Add scroll reveal animation
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver(function(entries) {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.animationPlayState = 'running';
        }
    });
}, observerOptions);

document.querySelectorAll('.category-card').forEach(card => {
    card.style.animationPlayState = 'paused';
    observer.observe(card);
});
</script>

<?php include 'includes/footer.php'; ?>