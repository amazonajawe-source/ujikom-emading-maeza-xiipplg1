<?php
session_start();
require_once 'config/database.php';

$page_title = 'E-Mading - Electronic Magazine';
$current_page = 'home';

// Clear any cache and get fresh data
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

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
    
    // Debug: Check if we have any articles
    if(empty($posts)) {
        error_log('No published articles found in database');
    }
} catch(PDOException $e) {
    error_log('Error fetching articles: ' . $e->getMessage());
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

include 'includes/header.php';
?>

<!-- Hero Section -->
<section id="home" class="hero">
    <div class="hero-content">
        <div class="hero-badge">
            <i class="fas fa-graduation-cap"></i>
            <span>SMK BAKTI NUSANTARA 666</span>
        </div>
        <h1>E-Mading Digital</h1>
        <h2>Platform Informasi Sekolah Modern</h2>
        <p>Informasi dan berita terkini dari sekolah</p>
        <div class="hero-buttons">
            <button class="cta-btn primary" onclick="scrollToSection('posts')">
                <i class="fas fa-newspaper"></i>
                Baca Artikel
            </button>
        </div>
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
</section>

<!-- Quick Access Section -->
<section class="quick-access">
    <div class="container">
        <div class="quick-access-grid">
            <div class="quick-item" onclick="window.location.href='posts.php'">
                <i class="fas fa-newspaper"></i>
                <h3>Semua Artikel</h3>
                <p>Baca semua artikel terbaru</p>
            </div>
            <div class="quick-item" onclick="window.location.href='categories.php'">
                <i class="fas fa-th-large"></i>
                <h3>Kategori</h3>
                <p>Jelajahi berdasarkan kategori</p>
            </div>
            <div class="quick-item" onclick="window.location.href='about.php'">
                <i class="fas fa-info-circle"></i>
                <h3>Tentang Kami</h3>
                <p>Pelajari lebih lanjut</p>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section id="categories" class="categories">
    <div class="container">
        <div class="section-header-modern">
            <h2>Kategori Populer</h2>
            <p>Temukan artikel berdasarkan minat Anda</p>
        </div>
        <div class="category-grid">
            <?php if(!empty($categories)): ?>
                <?php foreach($categories as $category): ?>
                    <div class="category-card" data-category="<?php echo htmlspecialchars(strtolower($category['nama_kategori'])); ?>">
                        <i class="fas fa-folder"></i>
                        <h3><?php echo htmlspecialchars($category['nama_kategori']); ?></h3>
                        <p><?php echo $category['post_count']; ?> artikel</p>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="category-card" data-category="akademik">
                    <i class="fas fa-graduation-cap"></i>
                    <h3>Akademik</h3>
                    <p>0 postingan</p>
                </div>
                <div class="category-card" data-category="ekstrakurikuler">
                    <i class="fas fa-trophy"></i>
                    <h3>Ekstrakurikuler</h3>
                    <p>0 postingan</p>
                </div>
                <div class="category-card" data-category="pengumuman">
                    <i class="fas fa-bullhorn"></i>
                    <h3>Pengumuman</h3>
                    <p>0 postingan</p>
                </div>
                <div class="category-card" data-category="berita">
                    <i class="fas fa-newspaper"></i>
                    <h3>Berita</h3>
                    <p>0 postingan</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Posts Section -->
<section id="posts" class="posts">
    <div class="container">

        <div class="section-header-modern">
            <h2>Artikel Terbaru</h2>
            <p>Informasi dan berita terkini dari sekolah</p>
        </div>
        
        <div class="posts-grid" id="postsGrid">
            <?php if(!empty($posts)): ?>
                <?php foreach($posts as $post): ?>
                    <article class="post-card" data-category="<?php echo htmlspecialchars(strtolower($post['nama_kategori'] ?? 'akademik')); ?>" data-title="<?php echo htmlspecialchars(strtolower($post['judul'])); ?>">
                        <img src="<?php echo $post['foto'] ? htmlspecialchars($post['foto']) : 'https://via.placeholder.com/400x250'; ?>" alt="<?php echo htmlspecialchars($post['judul']); ?>">
                        <div class="post-content">
                            <div class="post-meta">
                                <span class="category"><?php echo htmlspecialchars($post['nama_kategori'] ?? 'Akademik'); ?></span>
                                <span class="date"><?php echo date('d M Y', strtotime($post['tanggal'])); ?></span>
                            </div>
                            <h3><?php echo htmlspecialchars($post['judul']); ?></h3>
                            <p><?php echo htmlspecialchars(substr($post['isi'], 0, 150)) . '...'; ?></p>
                            <div class="post-stats">
                                <span><i class="fas fa-user"></i> <?php echo htmlspecialchars($post['username']); ?></span>
                                <span class="like-section">
                                    <button class="like-btn" data-artikel-id="<?php echo $post['id_artikel']; ?>">
                                        <i class="fas fa-heart"></i>
                                        <span class="like-count"><?php echo $post['like_count']; ?></span>
                                    </button>
                                </span>
                                <?php if(isset($_SESSION['user_id']) && (($_SESSION['role'] === 'admin') || ($_SESSION['user_id'] == $post['id_user']))): ?>
                                <span class="delete-section">
                                    <button class="delete-btn-small" onclick="deleteArticle(<?php echo $post['id_artikel']; ?>, '<?php echo addslashes($post['judul']); ?>')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </span>
                                <?php endif; ?>
                            </div>
                            <a href="show_artikel.php?id=<?php echo $post['id_artikel']; ?>" class="read-more">Baca Selengkapnya</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-posts">
                    <p>Belum ada postingan tersedia.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- About Section -->
<section id="about" class="about">
    <div class="container">
        <div class="about-content">
            <div class="about-text">
                <h2>Tentang E-Mading</h2>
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
                </div>
            </div>
            <div class="about-image">
                <img src="https://via.placeholder.com/500x400" alt="E-Mading">
            </div>
        </div>
    </div>
</section>

<!-- Post Detail Modal -->
<div id="postModal" class="modal">
    <div class="modal-content post-modal">
        <div class="modal-header">
            <h3 id="postTitle">Judul Postingan</h3>
            <span class="close" onclick="closePostModal()">&times;</span>
        </div>
        <div class="modal-body">
            <img id="postImage" src="" alt="Post Image">
            <div class="post-detail-content">
                <div class="post-detail-meta">
                    <span class="category" id="postCategory">Kategori</span>
                    <span class="date" id="postDate">Tanggal</span>
                </div>
                <div id="postContent">
                    <p>Konten postingan akan ditampilkan di sini...</p>
                </div>
                <div class="post-actions">
                    <button class="action-btn like-btn">
                        <i class="fas fa-heart"></i>
                        <span>45</span>
                    </button>
                    <button class="action-btn share-btn">
                        <i class="fas fa-share"></i>
                        <span>Bagikan</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Smooth scrolling
function scrollToSection(sectionId) {
    document.getElementById(sectionId).scrollIntoView({
        behavior: 'smooth'
    });
}

// Show all posts function
function showAllPosts() {
    const posts = document.querySelectorAll('.post-card');
    posts.forEach(post => {
        post.style.display = 'block';
        post.style.opacity = '1';
        post.style.transform = 'translateY(0)';
    });
    updateSearchInfo(posts.length, false);
}

// Search functionality
function searchArticles(searchTerm) {
    const posts = document.querySelectorAll('.post-card');
    const activeFilter = document.querySelector('.filter-tab.active').getAttribute('data-filter');
    let visibleCount = 0;
    
    posts.forEach(post => {
        const title = post.getAttribute('data-title');
        const category = post.getAttribute('data-category');
        const matchesSearch = title.includes(searchTerm.toLowerCase());
        const matchesFilter = activeFilter === 'all' || category === activeFilter;
        
        if (matchesSearch && matchesFilter) {
            post.style.display = 'block';
            post.style.opacity = '1';
            post.style.transform = 'translateY(0)';
            visibleCount++;
        } else {
            post.style.display = 'none';
            post.style.opacity = '0';
        }
    });
    
    updateSearchInfo(visibleCount, searchTerm.length > 0);
    return visibleCount;
}

// Update search info
function updateSearchInfo(count, isSearching) {
    const searchInfo = document.getElementById('searchInfo');
    const searchResultsCount = document.getElementById('searchResultsCount');
    
    if (isSearching) {
        searchResultsCount.textContent = count;
        searchInfo.style.display = 'block';
    } else {
        searchInfo.style.display = 'none';
    }
}

// Clear search
function clearSearch() {
    const searchInput = document.getElementById('articleSearch');
    const clearBtn = document.getElementById('clearSearch');
    
    searchInput.value = '';
    clearBtn.style.display = 'none';
    
    // Apply current filter
    const activeFilter = document.querySelector('.filter-tab.active').getAttribute('data-filter');
    filterPosts(activeFilter);
}

// Filter posts function
function filterPosts(filter) {
    const posts = document.querySelectorAll('.post-card');
    const searchTerm = document.getElementById('articleSearch').value;
    let visibleCount = 0;
    
    posts.forEach(post => {
        const category = post.getAttribute('data-category');
        const title = post.getAttribute('data-title');
        const matchesFilter = filter === 'all' || category === filter;
        const matchesSearch = searchTerm === '' || title.includes(searchTerm.toLowerCase());
        
        if (matchesFilter && matchesSearch) {
            post.style.display = 'block';
            post.style.opacity = '1';
            post.style.transform = 'translateY(0)';
            visibleCount++;
        } else {
            post.style.display = 'none';
            post.style.opacity = '0';
        }
    });
    
    updateSearchInfo(visibleCount, searchTerm.length > 0);
}

// Initialize page
document.addEventListener('DOMContentLoaded', function() {
    // Check if article was deleted
    const urlParams = new URLSearchParams(window.location.search);
    if(urlParams.get('deleted') === '1') {
        // Remove the deleted parameter from URL
        window.history.replaceState({}, document.title, window.location.pathname);
        // Force refresh to update article list
        setTimeout(() => {
            window.location.reload();
        }, 100);
        return;
    }
    
    // Show all posts immediately
    showAllPosts();
    
    // Set up search functionality
    const searchInput = document.getElementById('articleSearch');
    const clearBtn = document.getElementById('clearSearch');
    
    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.trim();
        
        if (searchTerm.length > 0) {
            clearBtn.style.display = 'block';
            searchArticles(searchTerm);
        } else {
            clearBtn.style.display = 'none';
            const activeFilter = document.querySelector('.filter-tab.active').getAttribute('data-filter');
            filterPosts(activeFilter);
        }
    });
    
    clearBtn.addEventListener('click', clearSearch);
    
    // Set up filter functionality
    document.querySelectorAll('.filter-tab').forEach(tab => {
        tab.addEventListener('click', function() {
            // Update active tab
            document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            
            const filter = this.getAttribute('data-filter');
            filterPosts(filter);
        });
    });
    
    // Animate quick items on load
    const quickItems = document.querySelectorAll('.quick-item');
    quickItems.forEach((item, index) => {
        item.style.opacity = '0';
        item.style.transform = 'translateY(50px)';
        item.style.transition = 'all 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275)';
        
        setTimeout(() => {
            item.style.opacity = '1';
            item.style.transform = 'translateY(0)';
        }, 200 + (index * 150));
    });
    
    // Animate other elements on scroll
    const animateElements = document.querySelectorAll('.category-card');
    animateElements.forEach(element => {
        element.style.opacity = '0';
        element.style.transform = 'translateY(30px)';
        element.style.transition = 'all 0.6s ease';
    });
    
    function animateOnScroll() {
        animateElements.forEach(element => {
            const elementTop = element.getBoundingClientRect().top;
            const elementVisible = 150;
            
            if (elementTop < window.innerHeight - elementVisible) {
                element.style.opacity = '1';
                element.style.transform = 'translateY(0)';
            }
        });
    }
    
    window.addEventListener('scroll', animateOnScroll);
    animateOnScroll(); // Initial check
});

// Enhanced search functions
function toggleSearch() {
    const overlay = document.getElementById('searchOverlay');
    overlay.style.display = 'flex';
    document.getElementById('searchInput').focus();
    document.getElementById('searchResults').style.display = 'none';
}

function closeSearch() {
    document.getElementById('searchOverlay').style.display = 'none';
    document.getElementById('searchInput').value = '';
    document.getElementById('searchResults').style.display = 'none';
}

function performSearch() {
    const query = document.getElementById('searchInput').value.trim();
    if (query.length < 2) {
        alert('Masukkan minimal 2 karakter untuk pencarian');
        return;
    }
    searchArticles(query);
}

function quickSearch(keyword) {
    document.getElementById('searchInput').value = keyword;
    searchArticles(keyword);
}

function searchArticles(query) {
    const resultsDiv = document.getElementById('searchResults');
    const countSpan = document.getElementById('resultsCount');
    const listDiv = document.getElementById('resultsList');
    
    // Show loading
    resultsDiv.style.display = 'block';
    listDiv.innerHTML = '<div style="text-align: center; padding: 20px; color: #7f8c8d;">Mencari artikel...</div>';
    
    // Get actual articles from the page
    setTimeout(() => {
        const posts = document.querySelectorAll('.post-card');
        const results = [];
        
        posts.forEach(post => {
            const title = post.querySelector('h3').textContent.trim();
            const excerpt = post.querySelector('p').textContent.trim();
            const category = post.querySelector('.category').textContent.trim();
            const date = post.querySelector('.date').textContent.trim();
            const readMoreLink = post.querySelector('.read-more');
            let articleId = null;
            
            if (readMoreLink) {
                const href = readMoreLink.getAttribute('href');
                const match = href.match(/id=(\d+)/);
                if (match) {
                    articleId = match[1];
                }
            }
            
            // Check if matches search query
            if (title.toLowerCase().includes(query.toLowerCase()) ||
                excerpt.toLowerCase().includes(query.toLowerCase()) ||
                category.toLowerCase().includes(query.toLowerCase())) {
                results.push({
                    id: articleId,
                    title: title,
                    excerpt: excerpt,
                    date: date,
                    category: category
                });
            }
        });
        
        countSpan.textContent = results.length;
        
        if (results.length > 0) {
            listDiv.innerHTML = results.map(item => `
                <div class="result-item" onclick="openArticle('${item.title}', ${item.id})">
                    <div class="result-title">${item.title}</div>
                    <div class="result-excerpt">${item.excerpt}</div>
                    <div class="result-meta">${item.category} • ${item.date}</div>
                </div>
            `).join('');
        } else {
            listDiv.innerHTML = '<div style="text-align: center; padding: 20px; color: #7f8c8d;">Tidak ada artikel yang ditemukan</div>';
        }
    }, 500);
}

function openArticle(title, articleId = null) {
    // If articleId is not provided, try to find it
    if (!articleId) {
        const posts = document.querySelectorAll('.post-card');
        posts.forEach(post => {
            const postTitle = post.querySelector('h3').textContent.trim();
            if (postTitle === title) {
                const readMoreLink = post.querySelector('.read-more');
                if (readMoreLink) {
                    const href = readMoreLink.getAttribute('href');
                    const match = href.match(/id=(\d+)/);
                    if (match) {
                        articleId = match[1];
                    }
                }
            }
        });
    }
    
    if (articleId) {
        // Show confirmation and redirect
        if (confirm('Membuka artikel: ' + title)) {
            window.location.href = 'show_artikel.php?id=' + articleId;
        }
    } else {
        alert('Artikel tidak ditemukan');
    }
    closeSearch();
}

// Enter key search
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                performSearch();
            }
        });
    }
});

// Header search integration
window.addEventListener('DOMContentLoaded', function() {
    const headerSearchInput = document.getElementById('searchInput');
    const articleSearchInput = document.getElementById('articleSearch');
    
    if (headerSearchInput && articleSearchInput) {
        headerSearchInput.addEventListener('input', function() {
            articleSearchInput.value = this.value;
            
            // Go to posts page if searching
            if (this.value.trim().length > 0) {
                goToPage(4);
                setTimeout(() => {
                    articleSearchInput.dispatchEvent(new Event('input'));
                    toggleSearch(); // Close header search
                }, 500);
            }
        });
        
        headerSearchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                if (this.value.trim().length > 0) {
                    goToPage(4);
                    setTimeout(() => {
                        articleSearchInput.value = this.value;
                        articleSearchInput.dispatchEvent(new Event('input'));
                        toggleSearch();
                    }, 500);
                }
            }
        });
    }
});
</script>

<style>
/* Remove page navigation styles */

/* Normal section layout */
.hero, .quick-access, .categories, .posts, .about {
    padding: 80px 0;
}

.hero {
    background: linear-gradient(135deg, #5DADE2 0%, #3498DB 100%);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Statistics Page Styles - already defined above */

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
    transition: all 0.3s ease;
}

.stat-item:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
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

.stat-item h3 {
    font-size: 3rem;
    font-weight: bold;
    color: #333;
    margin-bottom: 10px;
}

.stat-item p {
    color: #666;
    font-size: 1.1rem;
    font-weight: 500;
}

/* Contact Info Styles */
.contact-info {
    margin-top: 40px;
    padding: 30px;
    background: rgba(93, 173, 226, 0.1);
    border-radius: 15px;
}

.contact-info h3 {
    color: #5DADE2;
    margin-bottom: 20px;
}

.contact-info p {
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.contact-info i {
    color: #5DADE2;
    width: 20px;
}

/* Normal layout - remove page restrictions */
body {
    overflow: auto;
}

.header {
    display: block;
}

/* Ensure content fits in viewport */
.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
    height: 100%;
}

/* Section specific adjustments */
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

.section-header-modern p {
    font-size: 1.2rem;
    opacity: 0.9;
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .page-navigation {
        right: 15px;
        gap: 15px;
    }
    
    .nav-dots {
        gap: 8px;
    }
    
    .dot {
        width: 10px;
        height: 10px;
    }
    
    .stats-overview {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .stat-item {
        padding: 30px 20px;
    }
    
    .stat-item h3 {
        font-size: 2.5rem;
    }
    
    .section-header-modern h2 {
        font-size: 2rem;
    }
    
    .hero h1 {
        font-size: 2.5rem;
    }
    
    .hero h2 {
        font-size: 1.5rem;
    }
}
/* Quick Access Modern Styling */
.quick-access {
    padding: 100px 0 !important;
    background: linear-gradient(135deg, #5DADE2 0%, #3498DB 100%) !important;
    margin-top: -50px !important;
}

.quick-access-grid {
    display: grid !important;
    grid-template-columns: repeat(3, 1fr) !important;
    gap: 40px !important;
    max-width: 1000px !important;
    margin: 0 auto !important;
}

.quick-item {
    background: rgba(255, 255, 255, 0.95) !important;
    padding: 50px 30px !important;
    border-radius: 25px !important;
    text-align: center !important;
    box-shadow: 0 15px 35px rgba(0,0,0,0.2) !important;
    transition: all 0.4s ease !important;
    cursor: pointer !important;
    border: 2px solid rgba(255,255,255,0.3) !important;
}

.quick-item:hover {
    transform: translateY(-15px) scale(1.05) !important;
    box-shadow: 0 25px 50px rgba(0,0,0,0.3) !important;
    background: rgba(255, 255, 255, 1) !important;
}

.quick-item i {
    font-size: 64px !important;
    background: linear-gradient(135deg, #5DADE2, #3498DB) !important;
    -webkit-background-clip: text !important;
    -webkit-text-fill-color: transparent !important;
    margin-bottom: 25px !important;
    display: block !important;
}

.quick-item h3 {
    font-size: 24px !important;
    margin-bottom: 15px !important;
    color: #2c3e50 !important;
    font-weight: 700 !important;
}

.quick-item p {
    color: #7f8c8d !important;
    font-size: 16px !important;
}

@media (max-width: 768px) {
    .quick-access-grid {
        grid-template-columns: 1fr !important;
        gap: 25px !important;
        padding: 0 20px !important;
    }
}
</style>

<?php include 'includes/footer.php'; ?>