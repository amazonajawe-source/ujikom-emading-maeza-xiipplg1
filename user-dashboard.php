<?php
session_start();
require_once 'config/database.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header('Location: user-login.php');
    exit();
}

// Get posts from database
try {
    $stmt = $pdo->query("SELECT p.*, c.name as category_name, c.slug as category_slug FROM posts p LEFT JOIN categories c ON p.category_id = c.id WHERE p.status = 'published' ORDER BY p.created_at DESC");
    $posts = $stmt->fetchAll();
} catch(PDOException $e) {
    $posts = [];
}

// Get categories
try {
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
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
    <title>Dashboard User - E-Mading</title>
    <link rel="stylesheet" href="css/user-dashboard.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="user-container">
        <!-- Header -->
        <header class="header">
            <div class="header-left">
                <h1><i class="fas fa-newspaper"></i> E-Mading</h1>
            </div>
            <div class="header-right">
                <div class="user-profile">
                    <img src="https://via.placeholder.com/40" alt="User">
                    <span><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    <a href="logout.php" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="main-content">
            <div class="welcome-section">
                <h2>Selamat Datang di E-Mading!</h2>
                <p>Jelajahi postingan terbaru dan informasi penting dari sekolah</p>
            </div>

            <!-- Filter Section -->
            <div class="filter-section">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Cari postingan..." id="searchInput">
                </div>
                <div class="category-filter">
                    <button class="filter-btn active" data-category="all">Semua</button>
                    <?php foreach($categories as $category): ?>
                        <button class="filter-btn" data-category="<?php echo htmlspecialchars($category['slug']); ?>">
                            <?php echo htmlspecialchars($category['name']); ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Posts Grid -->
            <div class="posts-grid" id="postsGrid">
                <?php if(!empty($posts)): ?>
                    <?php foreach($posts as $post): ?>
                        <div class="post-card" data-category="<?php echo htmlspecialchars($post['category_slug'] ?? 'akademik'); ?>">
                            <img src="<?php echo htmlspecialchars($post['image'] ?? 'https://via.placeholder.com/300x200'); ?>" alt="Post Image">
                            <div class="post-content">
                                <div class="post-category"><?php echo htmlspecialchars($post['category_name'] ?? 'Akademik'); ?></div>
                                <h3><?php echo htmlspecialchars($post['title']); ?></h3>
                                <p><?php echo htmlspecialchars(substr($post['content'], 0, 150)) . '...'; ?></p>
                                <div class="post-meta">
                                    <span><i class="fas fa-calendar"></i> <?php echo date('d M Y', strtotime($post['created_at'])); ?></span>
                                    <span><i class="fas fa-eye"></i> <?php echo $post['views'] ?? 0; ?> views</span>
                                </div>
                                <button class="read-more-btn" onclick="openPost(<?php echo $post['id']; ?>)">Baca Selengkapnya</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="no-posts">
                        <p>Belum ada postingan tersedia.</p>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <!-- Modal for Post Detail -->
    <div id="postModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modalTitle">Judul Postingan</h3>
                <span class="close" onclick="closePostModal()">&times;</span>
            </div>
            <div class="modal-body">
                <img id="modalImage" src="" alt="Post Image">
                <div id="modalContent">
                    <p>Konten postingan akan ditampilkan di sini...</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Get posts data for JavaScript
        const posts = <?php echo json_encode($posts); ?>;
        
        // Filter functionality
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                
                const category = this.getAttribute('data-category');
                const postCards = document.querySelectorAll('.post-card');
                
                postCards.forEach(card => {
                    const cardCategory = card.getAttribute('data-category');
                    if (category === 'all' || cardCategory === category) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });

        // Search functionality
        document.getElementById('searchInput').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const postCards = document.querySelectorAll('.post-card');
            
            postCards.forEach(card => {
                const title = card.querySelector('h3').textContent.toLowerCase();
                const content = card.querySelector('p').textContent.toLowerCase();
                
                if (title.includes(searchTerm) || content.includes(searchTerm)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });

        // Open post modal
        function openPost(postId) {
            const post = posts.find(p => p.id == postId);
            if (post) {
                document.getElementById('modalTitle').textContent = post.title;
                document.getElementById('modalImage').src = post.image || 'https://via.placeholder.com/600x300';
                document.getElementById('modalContent').innerHTML = '<p>' + post.content + '</p>';
                document.getElementById('postModal').style.display = 'block';
            }
        }

        // Close post modal
        function closePostModal() {
            document.getElementById('postModal').style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('postModal');
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        };
    </script>
</body>
</html>