<?php
session_start();
require_once '../config/database.php';
require_once '../includes/security.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    secure_redirect('../login.php');
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['article_id'])) {
    $article_id = (int)$_POST['article_id'];
    
    if($article_id <= 0) {
        echo "<script>alert('ID artikel tidak valid'); window.history.back();</script>";
        exit;
    }
    
    try {
        // Get article info first
        $stmt = $pdo->prepare("SELECT judul, id_user, status FROM artikel WHERE id_artikel = ?");
        $stmt->execute([$article_id]);
        $article = $stmt->fetch();
        
        if(!$article) {
            echo "<script>alert('Artikel tidak ditemukan'); window.history.back();</script>";
            exit;
        }
        
        if($article['status'] == 'published') {
            echo "<script>alert('Artikel sudah dipublikasi sebelumnya'); window.location.replace('admin.php');</script>";
            exit;
        }
        
        // Update article status
        $stmt = $pdo->prepare("UPDATE artikel SET status = 'published', tanggal = NOW() WHERE id_artikel = ?");
        $result = $stmt->execute([$article_id]);
        
        if($result) {
            echo "<script>alert('Artikel berhasil disetujui dan dipublikasi!'); window.location.replace('admin.php');</script>";
        } else {
            echo "<script>alert('Gagal menyetujui artikel'); window.history.back();</script>";
        }
    } catch(PDOException $e) {
        echo "<script>alert('Terjadi kesalahan sistem'); window.history.back();</script>";
    }
} else {
    echo "<script>alert('Data tidak lengkap'); window.history.back();</script>";
}
?>