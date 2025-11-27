<?php
session_start();
require_once '../includes/security.php';
require_once '../config/database.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    secure_redirect('../login.php');
}

$id = (int)($_GET['id'] ?? 0);
$error = '';
$success = '';

// Get post data
try {
    $stmt = $pdo->prepare("SELECT a.*, k.nama_kategori FROM artikel a LEFT JOIN kategori k ON a.id_kategori = k.id_kategori WHERE a.id_artikel = ?");
    $stmt->execute([$id]);
    $post = $stmt->fetch();
    
    if (!$post) {
        secure_redirect('admin.php');
    }
} catch(PDOException $e) {
    secure_redirect('admin.php');
}

// Get categories
$stmt = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori");
$categories = $stmt->fetchAll();

// Handle form submission
if($_POST) {
    $judul = sanitize_input($_POST['judul'] ?? '');
    $isi = sanitize_input($_POST['isi'] ?? '');
    $kategori = (int)($_POST['kategori'] ?? 0);
    $status = sanitize_input($_POST['status'] ?? 'draft');
    
    if($judul && $isi && $kategori) {
        try {
            $stmt = $pdo->prepare("UPDATE artikel SET judul = ?, isi = ?, id_kategori = ?, status = ? WHERE id_artikel = ?");
            $result = $stmt->execute([$judul, $isi, $kategori, $status, $id]);
            
            if($result) {
                $success = 'Artikel berhasil diupdate!';
                // Refresh data
                $stmt = $pdo->prepare("SELECT a.*, k.nama_kategori FROM artikel a LEFT JOIN kategori k ON a.id_kategori = k.id_kategori WHERE a.id_artikel = ?");
                $stmt->execute([$id]);
                $post = $stmt->fetch();
            } else {
                $error = 'Gagal mengupdate artikel';
            }
        } catch(PDOException $e) {
            $error = 'Database error';
        }
    } else {
        $error = 'Semua field harus diisi';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Artikel - Admin</title>
    <link rel="stylesheet" href="../css/admin-style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="admin-container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <h3>Admin SMK</h3>
            </div>
            <nav class="sidebar-nav">
                <a href="admin.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                <a href="admin.php" class="active"><i class="fas fa-file-alt"></i> Kelola Postingan</a>
            </nav>
        </aside>

        <main class="main-content">
            <header class="header">
                <h1>Edit Artikel</h1>
            </header>

            <div class="content">
                <?php if($error): ?>
                    <div class="alert error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <?php if($success): ?>
                    <div class="alert success"><?php echo $success; ?></div>
                <?php endif; ?>

                <form method="POST" class="edit-form">
                    <div class="form-group">
                        <label>Judul Artikel</label>
                        <input type="text" name="judul" value="<?php echo htmlspecialchars($post['judul']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="kategori" required>
                            <?php foreach($categories as $cat): ?>
                                <option value="<?php echo $cat['id_kategori']; ?>" <?php echo ($cat['id_kategori'] == $post['id_kategori']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['nama_kategori']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" required>
                            <option value="draft" <?php echo ($post['status'] == 'draft') ? 'selected' : ''; ?>>Draft</option>
                            <option value="published" <?php echo ($post['status'] == 'published') ? 'selected' : ''; ?>>Published</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Isi Artikel</label>
                        <textarea name="isi" rows="10" required><?php echo htmlspecialchars($post['isi']); ?></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn-save">Update Artikel</button>
                        <a href="admin.php" class="btn-cancel">Batal</a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>