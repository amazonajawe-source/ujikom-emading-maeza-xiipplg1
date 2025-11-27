<?php
session_start();
require_once 'includes/security.php';

try {
    require_once 'config/database.php';
} catch(Exception $e) {
    die('Sistem sedang dalam perbaikan.');
}

$id = (int)($_GET['id'] ?? 0);
if($id <= 0) {
    header('Location: index.php');
    exit();
}

// Get artikel with like count
try {
    $stmt = $pdo->prepare("SELECT a.*, k.nama_kategori, u.username,
                          (SELECT COUNT(*) FROM likes l WHERE l.id_artikel = a.id_artikel) as like_count
                          FROM artikel a 
                          LEFT JOIN kategori k ON a.id_kategori = k.id_kategori 
                          LEFT JOIN users u ON a.id_user = u.id 
                          WHERE a.id_artikel = ? AND a.status = 'published'");
    $stmt->execute([$id]);
    $artikel = $stmt->fetch();
    
    if(!$artikel) {
        header('Location: index.php');
        exit();
    }
    
    // Check if current user can delete this article
    $can_delete = false;
    if(isset($_SESSION['user_id'])) {
        $can_delete = ($_SESSION['role'] === 'admin') || ($_SESSION['user_id'] == $artikel['id_user']);
    }
} catch(PDOException $e) {
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($artikel['judul']); ?> - E-Mading</title>
    <link rel="stylesheet" href="css/show-artikel.css">
    <link rel="stylesheet" href="css/emading.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="js/like-handler.js" defer></script>
</head>
<body>
    <div class="container">
        <header class="header">
            <a href="index.php" class="back-btn">
                <i class="fas fa-arrow-left"></i>
                Kembali
            </a>
        </header>

        <article class="artikel-content">
            <div class="artikel-header">
                <span class="kategori"><?php echo htmlspecialchars($artikel['nama_kategori']); ?></span>
                <h1><?php echo htmlspecialchars($artikel['judul']); ?></h1>
                <div class="artikel-meta">
                    <span><i class="fas fa-user"></i> <?php echo htmlspecialchars($artikel['username']); ?></span>
                    <span><i class="fas fa-calendar"></i> <?php echo date('d M Y', strtotime($artikel['tanggal'])); ?></span>
                </div>
            </div>

            <?php if($artikel['foto']): ?>
                <div class="artikel-image">
                    <img src="<?php echo htmlspecialchars($artikel['foto']); ?>" alt="<?php echo htmlspecialchars($artikel['judul']); ?>">
                </div>
            <?php endif; ?>

            <div class="artikel-body">
                <?php echo nl2br(htmlspecialchars($artikel['isi'])); ?>
            </div>
            
            <div class="artikel-actions">
                <button class="like-btn" data-artikel-id="<?php echo $artikel['id_artikel']; ?>">
                    <i class="fas fa-heart"></i>
                    <span class="like-count"><?php echo $artikel['like_count']; ?></span>
                    <span class="like-text">Suka</span>
                </button>
                <button class="share-btn" onclick="shareArticle()">
                    <i class="fas fa-share"></i>
                    <span>Bagikan</span>
                </button>
                <?php if($can_delete): ?>
                <button class="delete-btn" onclick="deleteArticle(<?php echo $artikel['id_artikel']; ?>, '<?php echo addslashes($artikel['judul']); ?>')">
                    <i class="fas fa-trash"></i>
                    <span>Hapus</span>
                </button>
                <?php endif; ?>
            </div>
        </article>
    </div>
    
    <script>
    function shareArticle() {
        if (navigator.share) {
            navigator.share({
                title: '<?php echo addslashes($artikel['judul']); ?>',
                text: '<?php echo addslashes(substr($artikel['isi'], 0, 100)); ?>...',
                url: window.location.href
            });
        } else {
            // Fallback: copy to clipboard
            navigator.clipboard.writeText(window.location.href).then(() => {
                alert('Link artikel berhasil disalin!');
            });
        }
    }
    </script>
</body>
</html>