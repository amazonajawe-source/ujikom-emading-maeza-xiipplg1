<?php
session_start();
require_once '../config/database.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit();
}

// Handle form submissions
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(isset($_POST['add_category'])) {
        $nama = trim($_POST['nama_kategori']);
        if(!empty($nama)) {
            $stmt = $pdo->prepare("INSERT INTO kategori (nama_kategori) VALUES (?)");
            $stmt->execute([$nama]);
            $success = "Kategori berhasil ditambahkan!";
        }
    }
    
    if(isset($_POST['delete_category'])) {
        $id = $_POST['category_id'];
        $stmt = $pdo->prepare("DELETE FROM kategori WHERE id_kategori = ?");
        $stmt->execute([$id]);
        $success = "Kategori berhasil dihapus!";
    }
    
    if(isset($_POST['edit_category'])) {
        $id = $_POST['category_id'];
        $nama = trim($_POST['nama_kategori']);
        if(!empty($nama)) {
            $stmt = $pdo->prepare("UPDATE kategori SET nama_kategori = ? WHERE id_kategori = ?");
            $stmt->execute([$nama, $id]);
            $success = "Kategori berhasil diupdate!";
        }
    }
}

// Get categories
$stmt = $pdo->query("SELECT k.*, COUNT(a.id_artikel) as article_count FROM kategori k LEFT JOIN artikel a ON k.id_kategori = a.id_kategori GROUP BY k.id_kategori ORDER BY k.nama_kategori");
$categories = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori - Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f6fa; }
        
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #5DADE2 0%, #3498DB 100%); color: white; padding: 20px 0; margin-bottom: 30px; }
        .header h1 { text-align: center; }
        .back-btn { display: inline-block; background: rgba(255,255,255,0.2); color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; margin-bottom: 20px; }
        
        .card { background: white; border-radius: 10px; padding: 25px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 600; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; }
        .btn { padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 14px; }
        .btn-primary { background: #5DADE2; color: white; }
        .btn-danger { background: #e74c3c; color: white; }
        .btn-warning { background: #f39c12; color: white; }
        .btn:hover { opacity: 0.9; }
        
        .table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .table th, .table td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        .table th { background: #f8f9fa; font-weight: 600; }
        .table tr:hover { background: #f8f9fa; }
        
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        
        .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); }
        .modal-content { background: white; margin: 15% auto; padding: 20px; border-radius: 10px; width: 90%; max-width: 500px; }
        .close { color: #aaa; float: right; font-size: 28px; font-weight: bold; cursor: pointer; }
        .close:hover { color: black; }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <h1><i class="fas fa-tags"></i> Kelola Kategori E-MADING 666</h1>
        </div>
    </div>

    <div class="container">
        <a href="admin.php" class="back-btn"><i class="fas fa-arrow-left"></i> Kembali ke Dashboard</a>
        
        <?php if(isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <div class="card">
            <h3><i class="fas fa-plus"></i> Tambah Kategori Baru</h3>
            <form method="POST">
                <div class="form-group">
                    <label>Nama Kategori</label>
                    <input type="text" name="nama_kategori" class="form-control" required>
                </div>
                <button type="submit" name="add_category" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Kategori
                </button>
            </form>
        </div>

        <div class="card">
            <h3><i class="fas fa-list"></i> Daftar Kategori</h3>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Kategori</th>
                        <th>Jumlah Artikel</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($categories as $cat): ?>
                    <tr>
                        <td><?php echo $cat['id_kategori']; ?></td>
                        <td><?php echo htmlspecialchars($cat['nama_kategori']); ?></td>
                        <td><?php echo $cat['article_count']; ?> artikel</td>
                        <td>
                            <button onclick="editCategory(<?php echo $cat['id_kategori']; ?>, '<?php echo htmlspecialchars($cat['nama_kategori']); ?>')" class="btn btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <?php if($cat['article_count'] == 0): ?>
                            <button onclick="deleteCategory(<?php echo $cat['id_kategori']; ?>)" class="btn btn-danger">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h3>Edit Kategori</h3>
            <form method="POST">
                <input type="hidden" id="edit_category_id" name="category_id">
                <div class="form-group">
                    <label>Nama Kategori</label>
                    <input type="text" id="edit_nama_kategori" name="nama_kategori" class="form-control" required>
                </div>
                <button type="submit" name="edit_category" class="btn btn-primary">Update</button>
            </form>
        </div>
    </div>

    <script>
        function editCategory(id, nama) {
            document.getElementById('edit_category_id').value = id;
            document.getElementById('edit_nama_kategori').value = nama;
            document.getElementById('editModal').style.display = 'block';
        }

        function deleteCategory(id) {
            if(confirm('Yakin ingin menghapus kategori ini?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `<input type="hidden" name="category_id" value="${id}"><input type="hidden" name="delete_category" value="1">`;
                document.body.appendChild(form);
                form.submit();
            }
        }

        function closeModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        window.onclick = function(event) {
            const modal = document.getElementById('editModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>