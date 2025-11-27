<?php
session_start();
require_once '../config/database.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit;
}

// Handle actions
if(isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = (int)$_GET['id'];
    
    try {
        switch($action) {
            case 'approve':
                $stmt = $pdo->prepare("UPDATE artikel SET status = 'published' WHERE id_artikel = ?");
                $stmt->execute([$id]);
                echo "<script>alert('Artikel berhasil disetujui!'); window.location='admin_simple.php';</script>";
                break;
                
            case 'delete':
                $stmt = $pdo->prepare("DELETE FROM artikel WHERE id_artikel = ?");
                $stmt->execute([$id]);
                echo "<script>alert('Artikel berhasil dihapus!'); window.location='admin_simple.php';</script>";
                break;
        }
    } catch(Exception $e) {
        echo "<script>alert('Error: " . $e->getMessage() . "'); window.location='admin_simple.php';</script>";
    }
}

if(isset($_POST['reject_id']) && isset($_POST['comment'])) {
    $id = (int)$_POST['reject_id'];
    $comment = $_POST['comment'];
    
    try {
        $stmt = $pdo->prepare("UPDATE artikel SET status = 'rejected' WHERE id_artikel = ?");
        $stmt->execute([$id]);
        echo "<script>alert('Artikel berhasil ditolak!'); window.location='admin_simple.php';</script>";
    } catch(Exception $e) {
        echo "<script>alert('Error: " . $e->getMessage() . "'); window.location='admin_simple.php';</script>";
    }
}

// Get articles
$stmt = $pdo->query("SELECT a.*, u.username FROM artikel a LEFT JOIN users u ON a.id_user = u.id ORDER BY a.tanggal DESC");
$articles = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background: #f4f4f4; }
        .btn { padding: 8px 12px; margin: 2px; border: none; border-radius: 4px; cursor: pointer; color: white; }
        .btn-approve { background: #28a745; }
        .btn-reject { background: #ffc107; color: black; }
        .btn-delete { background: #dc3545; }
        .btn:hover { opacity: 0.8; }
        .status { padding: 4px 8px; border-radius: 12px; font-size: 12px; }
        .status.published { background: #d4edda; color: #155724; }
        .status.pending { background: #fff3cd; color: #856404; }
        .status.draft { background: #fff3cd; color: #856404; }
        .status.rejected { background: #f8d7da; color: #721c24; }
        .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); }
        .modal-content { background: white; margin: 15% auto; padding: 20px; border-radius: 8px; width: 400px; }
        .modal textarea { width: 100%; height: 80px; margin: 10px 0; }
        .modal button { margin: 5px; }
    </style>
</head>
<body>
    <h1>Admin Dashboard - E-Mading</h1>
    
    <table>
        <thead>
            <tr>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($articles as $article): ?>
            <tr>
                <td><?php echo htmlspecialchars($article['judul']); ?></td>
                <td><?php echo htmlspecialchars($article['username']); ?></td>
                <td><?php echo date('d M Y', strtotime($article['tanggal'])); ?></td>
                <td><span class="status <?php echo $article['status']; ?>"><?php echo ucfirst($article['status']); ?></span></td>
                <td>
                    <?php if($article['status'] == 'pending' || $article['status'] == 'draft'): ?>
                        <a href="?action=approve&id=<?php echo $article['id_artikel']; ?>" 
                           onclick="return confirm('Setujui artikel ini?')" 
                           class="btn btn-approve">
                            <i class="fas fa-check"></i> Approve
                        </a>
                        <button onclick="openRejectModal(<?php echo $article['id_artikel']; ?>)" 
                                class="btn btn-reject">
                            <i class="fas fa-times"></i> Reject
                        </button>
                    <?php endif; ?>
                    <a href="?action=delete&id=<?php echo $article['id_artikel']; ?>" 
                       onclick="return confirm('Yakin hapus artikel ini?')" 
                       class="btn btn-delete">
                        <i class="fas fa-trash"></i> Delete
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Reject Modal -->
    <div id="rejectModal" class="modal">
        <div class="modal-content">
            <h3>Tolak Artikel</h3>
            <form method="POST">
                <input type="hidden" id="rejectId" name="reject_id" value="">
                <textarea name="comment" placeholder="Alasan penolakan..." required></textarea><br>
                <button type="submit" class="btn btn-reject">Tolak</button>
                <button type="button" onclick="closeRejectModal()" class="btn" style="background: #6c757d;">Batal</button>
            </form>
        </div>
    </div>

    <script>
        function openRejectModal(id) {
            document.getElementById('rejectId').value = id;
            document.getElementById('rejectModal').style.display = 'block';
        }
        
        function closeRejectModal() {
            document.getElementById('rejectModal').style.display = 'none';
        }
        
        window.onclick = function(event) {
            const modal = document.getElementById('rejectModal');
            if (event.target == modal) {
                closeRejectModal();
            }
        }
    </script>
</body>
</html>