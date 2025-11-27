<?php
session_start();
require_once '../config/database.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    die('Unauthorized');
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    $article_id = (int)($_POST['article_id'] ?? 0);
    
    try {
        switch($action) {
            case 'approve':
                $stmt = $pdo->prepare("UPDATE artikel SET status = 'published' WHERE id_artikel = ?");
                $stmt->execute([$article_id]);
                echo "<script>alert('Artikel berhasil disetujui!'); window.history.back();</script>";
                break;
                
            case 'reject':
                $comment = $_POST['comment'] ?? '';
                $stmt = $pdo->prepare("UPDATE artikel SET status = 'rejected' WHERE id_artikel = ?");
                $stmt->execute([$article_id]);
                echo "<script>alert('Artikel berhasil ditolak!'); window.history.back();</script>";
                break;
                
            case 'delete':
                $stmt = $pdo->prepare("DELETE FROM artikel WHERE id_artikel = ?");
                $stmt->execute([$article_id]);
                echo "<script>alert('Artikel berhasil dihapus!'); window.history.back();</script>";
                break;
                
            default:
                echo "<script>alert('Aksi tidak valid!'); window.history.back();</script>";
        }
    } catch(Exception $e) {
        echo "<script>alert('Terjadi kesalahan!'); window.history.back();</script>";
    }
} else {
    echo "<script>alert('Method tidak valid!'); window.history.back();</script>";
}
?>