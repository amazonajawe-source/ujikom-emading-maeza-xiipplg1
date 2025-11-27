<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') : 'E-Mading'; ?></title>
    <link rel="stylesheet" href="css/emading.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="css/login-common.css">
    <link rel="stylesheet" href="css/home-style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="js/like-handler.js" defer></script>
    <style>
    /* Force update <?php echo time(); ?> */
    .header .nav-actions {
        display: flex !important;
        align-items: center !important;
        gap: 0px !important;
        justify-content: flex-end !important;
    }
    .header .search-btn {
        margin: 0 !important;
        padding: 10px 8px !important;
        border-top-right-radius: 0 !important;
        border-bottom-right-radius: 0 !important;
    }
    .header .login-btn {
        margin: 0 !important;
        padding: 10px 15px !important;
        border-top-left-radius: 0 !important;
        border-bottom-left-radius: 0 !important;
        margin-left: -1px !important;
    }
    </style>
    <?php if(isset($additional_css)): ?>
        <?php foreach($additional_css as $css): ?>
            <link rel="stylesheet" href="<?php echo htmlspecialchars($css, ENT_QUOTES, 'UTF-8'); ?>">
        <?php endforeach; ?>
    <?php endif; ?>
</head>
<body>
    
    <header class="header">
        <div class="container">
            <div class="nav-brand">
                <img src="logo.png" alt="Logo Baknus" style="width: 70px">
                <h1><a href="index.php" style="color: white; text-decoration: none;">E-Mading</a></h1>
            </div>
            <nav class="nav-menu">
                <a href="index.php" class="nav-link <?php echo ($current_page == 'home') ? 'active' : ''; ?>">Beranda</a>
                <a href="posts.php" class="nav-link <?php echo ($current_page == 'posts') ? 'active' : ''; ?>">Postingan</a>
                <a href="categories.php" class="nav-link <?php echo ($current_page == 'categories') ? 'active' : ''; ?>">Kategori</a>
                <a href="about.php" class="nav-link <?php echo ($current_page == 'about') ? 'active' : ''; ?>">Tentang</a>
            </nav>
            <div class="nav-actions">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <button class="search-btn" onclick="toggleSearch()">
                        <i class="fas fa-search"></i>
                    </button>
                    <div class="user-menu">
                        <div class="notification-bell" onclick="toggleNotifications()">
                            <i class="fas fa-bell"></i>
                            <span class="notification-count" id="notificationCount" style="display: none;">0</span>
                        </div>
                        <span>Hi, <?php echo $_SESSION['username']; ?> (<?php echo ucfirst($_SESSION['role']); ?>)</span>
                        <?php 
                        $dashboard_url = '';
                        switch($_SESSION['role']) {
                            case 'admin': $dashboard_url = 'pages/admin.php'; break;
                            case 'guru': $dashboard_url = 'pages/guru.php'; break;
                            case 'siswa': $dashboard_url = 'pages/siswa.php'; break;
                        }
                        ?>
                        <a href="<?php echo $dashboard_url; ?>" class="login-btn">
                            <i class="fas fa-tachometer-alt"></i>
                            Dashboard
                        </a>
                        <a href="logout.php" class="login-btn">
                            <i class="fas fa-sign-out-alt"></i>
                            Logout
                        </a>
                    </div>
                <?php else: ?>
                    <button class="search-btn" onclick="toggleSearch()">
                        <i class="fas fa-search"></i>
                    </button>
                    <button class="login-btn" onclick="showLoginModal()">
                        <i class="fas fa-sign-in-alt"></i>
                        Login
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <div class="search-overlay" id="searchOverlay" style="display: none;">
        <div class="search-container">
            <div class="search-header">
                <i class="fas fa-search search-icon"></i>
                <h3>Cari Artikel</h3>
                <button class="close-btn" onclick="closeSearch()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="search-body">
                <div class="search-input-group">
                    <input type="text" placeholder="Masukkan kata kunci artikel..." id="searchInput">
                    <button class="search-btn" onclick="performSearch()">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
                <div class="search-tags">
                    <span class="tag" onclick="quickSearch('teknologi')">Teknologi</span>
                    <span class="tag" onclick="quickSearch('pendidikan')">Pendidikan</span>
                    <span class="tag" onclick="quickSearch('sekolah')">Sekolah</span>
                    <span class="tag" onclick="quickSearch('berita')">Berita</span>
                </div>
                <div class="search-results" id="searchResults" style="display: none;">
                    <div class="results-header">
                        <span id="resultsCount">0</span> artikel ditemukan
                    </div>
                    <div class="results-list" id="resultsList"></div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Notification Dropdown -->
    <div class="notification-dropdown" id="notificationDropdown" style="display: none;">
        <div class="notification-header">
            <h4>Notifikasi</h4>
            <button onclick="markAllAsRead()" class="mark-all-read">Tandai Semua Dibaca</button>
        </div>
        <div class="notification-list" id="notificationList">
            <div class="no-notifications">Tidak ada notifikasi</div>
        </div>
    </div>