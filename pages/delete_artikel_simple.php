<?php
session_start();
require_once '../config/database.php';
require_once '../includes/security.php';

if(!isset($_SESSION['user_id'])) {
    secure_redirect('../login.php');
}

$artikel_id = (int)($_GET['id'] ?? 0);
if($artikel_id <= 0) {
    echo "<script>alert('ID artikel tidak valid'); window.history.back();</script>";
    exit;
}

$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['role'];

try {
    // Get article info
    $stmt = $pdo->prepare("SELECT id_user, judul, foto FROM artikel WHERE id_artikel = ?");
    $stmt->execute([$artikel_id]);
    $article = $stmt->fetch();
    
    if(!$article) {
        echo "<script>alert('Artikel tidak ditemukan'); window.history.back();</script>";
        exit;
    }
    
    // Check permission
    if($user_role !== 'admin' && $article['id_user'] != $user_id) {
        echo "<script>alert('Tidak memiliki izin untuk menghapus artikel ini'); window.history.back();</script>";
        exit;
    }
    
    // Start transaction
    $pdo->beginTransaction();
    
    // Delete related data first
    $stmt = $pdo->prepare("DELETE FROM likes WHERE id_artikel = ?");
    $stmt->execute([$artikel_id]);
    
    $stmt = $pdo->prepare("DELETE FROM notifications WHERE id_artikel = ?");
    $stmt->execute([$artikel_id]);
    
    // Delete the article
    $stmt = $pdo->prepare("DELETE FROM artikel WHERE id_artikel = ?");
    $result = $stmt->execute([$artikel_id]);
    
    if($result) {
        // Delete image file if exists
        if(!empty($article['foto']) && file_exists('../uploads/' . basename($article['foto']))) {
            unlink('../uploads/' . basename($article['foto']));
        }
        
        $pdo->commit();
        
        // Check where to redirect based on user role
        if($_SESSION['role'] == 'admin') {
            echo "<script>alert('Artikel \"" . addslashes($article['judul']) . "\" berhasil dihapus!'); window.location.replace('admin.php');</script>";
        } else {
            echo "<script>alert('Artikel berhasil dihapus!'); window.location.replace('../index.php');</script>";
        }
    } else {
        $pdo->rollback();
        echo "<script>alert('Gagal menghapus artikel'); window.history.back();</script>";
    }
    
} catch(PDOException $e) {
    if($pdo->inTransaction()) {
        $pdo->rollback();
    }
    log_error('Delete article error: ' . $e->getMessage());
    echo "<script>alert('Terjadi kesalahan sistem saat menghapus artikel'); window.history.back();</script>";
}
?>