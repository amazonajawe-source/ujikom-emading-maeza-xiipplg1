<?php
session_start();
require_once '../config/database.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit();
}

if(!isset($_GET['id'])) {
    header('Location: posts.php');
    exit();
}

$id = $_GET['id'];

// Handle form submission
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = trim($_POST['judul']);
    $isi = trim($_POST['isi']);
    $kategori = $_POST['kategori'];
    $status = $_POST['status'];
    $foto = trim($_POST['foto']);
    
    if(!empty($judul) && !empty($isi)) {
        $stmt = $pdo->prepare("UPDATE artikel SET judul = ?, isi = ?, id_kategori = ?, status = ?, foto = ? WHERE id_artikel = ?");
        $stmt->execute([$judul, $isi, $kategori, $status, $foto, $id]);
        
        header('Location: view-post.php?id=' . $id);
        exit();
    } else {
        $error = "Judul dan isi artikel harus diisi!";
    }
}

// Get post data
$stmt = $pdo->prepare("SELECT * FROM artikel WHERE id_artikel = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if(!$post) {
    header('Location: posts.php');
    exit();
}

// Get categories
$stmt = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori");
$categories = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Artikel - Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f8f9fa; }
        
        .container { max-width: 900px; margin: 0 auto; padding: 20px; }
        .back-btn { display: inline-block; background: #5DADE2; color: white; padding: 12px 20px; border-radius: 8px; text-decoration: none; margin-bottom: 30px; transition: all 0.3s; }
        .back-btn:hover { background: #3498DB; transform: translateY(-1px); }
        
        .edit-container { background: white; border-radius: 15px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .edit-header { margin-bottom: 30px; }
        .edit-header h1 { color: #333; font-size: 2rem; margin-bottom: 10px; }
        .edit-header p { color: #666; }
        
        .form-group { margin-bottom: 25px; }
        .form-label { display: block; margin-bottom: 8px; font-weight: 600; color: #333; }
        .form-control { width: 100%; padding: 12px 15px; border: 2px solid #e1e5e9; border-radius: 8px; font-size: 16px; transition: all 0.3s; }
        .form-control:focus { outline: none; border-color: #5DADE2; box-shadow: 0 0 0 3px rgba(93, 173, 226, 0.1); }
        
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        
        textarea.form-control { min-height: 200px; resize: vertical; font-family: inherit; }
        
        .btn { padding: 12px 25px; border: none; border-radius: 8px; cursor: pointer; font-size: 16px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; transition: all 0.3s; }
        .btn-primary { background: #5DADE2; color: white; }
        .btn-secondary { background: #6c757d; color: white; }
        .btn:hover { transform: translateY(-1px); opacity: 0.9; }
        
        .button-group { display: flex; gap: 15px; margin-top: 30px; }
        
        .alert { padding: 15px 20px; margin-bottom: 25px; border-radius: 8px; }
        .alert-danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        
        .preview-image { max-width: 300px; max-height: 200px; object-fit: cover; border-radius: 8px; margin-top: 10px; }
        
        @media (max-width: 768px) {
            .container { padding: 15px; }
            .edit-container { padding: 25px; }
            .form-row { grid-template-columns: 1fr; }
            .button-group { flex-direction: column; }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="view-post.php?id=<?php echo $id; ?>" class="back-btn">
            <i class="fas fa-arrow-left"></i> Kembali ke Artikel
        </a>
        
        <div class="edit-container">
            <div class="edit-header">
                <h1><i class="fas fa-edit"></i> Edit Artikel</h1>
                <p>Ubah konten artikel sesuai kebutuhan</p>
            </div>
            
            <?php if(isset($error)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label class="form-label">Judul Artikel</label>
                    <input type="text" name="judul" class="form-control" value="<?php echo htmlspecialchars($post['judul']); ?>" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Kategori</label>
                        <select name="kategori" class="form-control" required>
                            <?php foreach($categories as $cat): ?>
                                <option value="<?php echo $cat['id_kategori']; ?>" <?php echo ($cat['id_kategori'] == $post['id_kategori']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['nama_kategori']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control" required>
                            <option value="draft" <?php echo ($post['status'] == 'draft') ? 'selected' : ''; ?>>Draft</option>
                            <option value="published" <?php echo ($post['status'] == 'published') ? 'selected' : ''; ?>>Published</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">URL Gambar (Opsional)</label>
                    <input type="url" name="foto" class="form-control" value="<?php echo htmlspecialchars($post['foto']); ?>" placeholder="https://example.com/image.jpg" onchange="previewImage(this.value)">
                    <?php if($post['foto']): ?>
                        <img src="<?php echo htmlspecialchars($post['foto']); ?>" alt="Preview" class="preview-image" id="imagePreview">
                    <?php else: ?>
                        <img src="" alt="Preview" class="preview-image" id="imagePreview" style="display: none;">
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Isi Artikel</label>
                    <textarea name="isi" class="form-control" required placeholder="Tulis konten artikel di sini..."><?php echo htmlspecialchars($post['isi']); ?></textarea>
                </div>
                
                <div class="button-group">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                    <a href="view-post.php?id=<?php echo $id; ?>" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function previewImage(url) {
            const preview = document.getElementById('imagePreview');
            if(url && url.trim() !== '') {
                preview.src = url;
                preview.style.display = 'block';
            } else {
                preview.style.display = 'none';
            }
        }
        
        // Auto-resize textarea
        const textarea = document.querySelector('textarea');
        textarea.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = this.scrollHeight + 'px';
        });
    </script>
</body>
</html>