<?php
session_start();
require_once '../config/database.php';
require_once '../includes/security.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    secure_redirect('../login.php');
}

$category_id = (int)($_GET['id'] ?? 0);
if($category_id <= 0) {
    echo "<script>alert('ID kategori tidak valid'); window.history.back();</script>";
    exit;
}

try {
    // Get category info
    $stmt = $pdo->prepare("SELECT nama_kategori FROM kategori WHERE id_kategori = ?");
    $stmt->execute([$category_id]);
    $category = $stmt->fetch();
    
    if(!$category) {
        echo "<script>alert('Kategori tidak ditemukan'); window.history.back();</script>";
        exit;
    }
    
    // Check if category has articles
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM artikel WHERE id_kategori = ?");
    $stmt->execute([$category_id]);
    $count = $stmt->fetch()['count'];
    
    if($count > 0) {
        echo "<script>alert('Tidak dapat menghapus kategori \"" . addslashes($category['nama_kategori']) . "\" karena masih memiliki " . $count . " artikel'); window.history.back();</script>";
        exit;
    }
    
    // Delete category
    $stmt = $pdo->prepare("DELETE FROM kategori WHERE id_kategori = ?");
    $result = $stmt->execute([$category_id]);
    
    if($result) {
        echo "<script>alert('Kategori \"" . addslashes($category['nama_kategori']) . "\" berhasil dihapus!'); window.location.replace('admin.php');</script>";
    } else {
        echo "<script>alert('Gagal menghapus kategori'); window.history.back();</script>";
    }
    
} catch(PDOException $e) {
    echo "<script>alert('Terjadi kesalahan sistem saat menghapus kategori'); window.history.back();</script>";
}
?>