<?php
session_start();

// Simulasi admin session
$_SESSION['user_id'] = 1;
$_SESSION['role'] = 'admin';
$_SESSION['username'] = 'Admin Test';

// Handle POST actions
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(isset($_POST['approve_article'])) {
        echo "<script>alert('APPROVE BERHASIL - Artikel ID: " . $_POST['article_id'] . "'); window.location.href = window.location.href;</script>";
        exit;
    }
    
    if(isset($_POST['reject_article'])) {
        echo "<script>alert('REJECT BERHASIL - Artikel ID: " . $_POST['article_id'] . " - Alasan: " . $_POST['reject_comment'] . "'); window.location.href = window.location.href;</script>";
        exit;
    }
    
    if(isset($_POST['delete_article'])) {
        echo "<script>alert('DELETE BERHASIL - Artikel ID: " . $_POST['article_id'] . "'); window.location.href = window.location.href;</script>";
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Test Tombol Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; }
        .btn { padding: 10px 15px; margin: 5px; border: none; border-radius: 5px; cursor: pointer; }
        .btn-approve { background: #28a745; color: white; }
        .btn-reject { background: #ffc107; color: black; }
        .btn-delete { background: #dc3545; color: white; }
        .test-row { padding: 15px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; display: flex; justify-content: space-between; align-items: center; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🧪 Test Tombol Admin</h1>
        <p>Test implementasi baru dengan PHP handler langsung</p>
        
        <div class="test-row">
            <div>
                <strong>Artikel Test 1</strong><br>
                <small>Status: Draft - Perlu persetujuan</small>
            </div>
            <div>
                <!-- APPROVE -->
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="article_id" value="123">
                    <input type="hidden" name="approve_article" value="1">
                    <button type="submit" class="btn btn-approve" onclick="return confirm('Setujui artikel ini?')">
                        <i class="fas fa-check"></i> Approve
                    </button>
                </form>
                
                <!-- REJECT -->
                <form method="POST" style="display:inline;" onsubmit="return handleReject(this, 123)">
                    <input type="hidden" name="article_id" value="123">
                    <input type="hidden" name="reject_article" value="1">
                    <input type="hidden" name="reject_comment" value="">
                    <button type="submit" class="btn btn-reject">
                        <i class="fas fa-times"></i> Reject
                    </button>
                </form>
                
                <!-- DELETE -->
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="article_id" value="123">
                    <input type="hidden" name="delete_article" value="1">
                    <button type="submit" class="btn btn-delete" onclick="return confirm('Hapus artikel ini?')">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </form>
            </div>
        </div>
        
        <div class="test-row">
            <div>
                <strong>Artikel Test 2</strong><br>
                <small>Status: Pending - Menunggu review</small>
            </div>
            <div>
                <!-- APPROVE -->
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="article_id" value="456">
                    <input type="hidden" name="approve_article" value="1">
                    <button type="submit" class="btn btn-approve" onclick="return confirm('Setujui artikel ini?')">
                        <i class="fas fa-check"></i> Approve
                    </button>
                </form>
                
                <!-- REJECT -->
                <form method="POST" style="display:inline;" onsubmit="return handleReject(this, 456)">
                    <input type="hidden" name="article_id" value="456">
                    <input type="hidden" name="reject_article" value="1">
                    <input type="hidden" name="reject_comment" value="">
                    <button type="submit" class="btn btn-reject">
                        <i class="fas fa-times"></i> Reject
                    </button>
                </form>
                
                <!-- DELETE -->
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="article_id" value="456">
                    <input type="hidden" name="delete_article" value="1">
                    <button type="submit" class="btn btn-delete" onclick="return confirm('Hapus artikel ini?')">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </form>
            </div>
        </div>
        
        <div style="margin-top: 30px; padding: 20px; background: #e7f3ff; border-radius: 5px;">
            <h3>📋 Cara Test:</h3>
            <ol>
                <li><strong>Approve:</strong> Klik tombol hijau → Konfirmasi → Lihat alert sukses</li>
                <li><strong>Reject:</strong> Klik tombol kuning → Isi alasan → Konfirmasi → Lihat alert sukses</li>
                <li><strong>Delete:</strong> Klik tombol merah → Konfirmasi → Lihat alert sukses</li>
            </ol>
        </div>
    </div>

    <script>
        function handleReject(form, articleId) {
            const comment = prompt('Alasan penolakan:');
            if(!comment || !comment.trim()) {
                alert('Alasan harus diisi!');
                return false;
            }
            form.querySelector('input[name="reject_comment"]').value = comment.trim();
            return true;
        }
    </script>
</body>
</html>