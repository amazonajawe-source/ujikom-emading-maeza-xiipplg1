<?php
session_start();
require_once '../config/database.php';
require_once '../includes/security.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    secure_redirect('../login.php');
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['category_name'])) {
    $category_name = trim($_POST['category_name']);
    
    if(empty($category_name)) {
        echo "<script>alert('Nama kategori harus diisi'); window.history.back();</script>";
        exit;
    }
    
    try {
        // Check if category already exists
        $stmt = $pdo->prepare("SELECT id_kategori FROM kategori WHERE nama_kategori = ?");
        $stmt->execute([$category_name]);
        
        if($stmt->fetch()) {
            echo "<script>alert('Kategori dengan nama \"" . addslashes($category_name) . "\" sudah ada'); window.history.back();</script>";
            exit;
        }
        
        // Add new category
        $stmt = $pdo->prepare("INSERT INTO kategori (nama_kategori, created_at) VALUES (?, NOW())");
        $result = $stmt->execute([$category_name]);
        
        if($result) {
            echo "<script>alert('Kategori \"" . addslashes($category_name) . "\" berhasil ditambahkan!'); window.location.replace('admin.php#categories');</script>";
        } else {
            echo "<script>alert('Gagal menambahkan kategori'); window.history.back();</script>";
        }
    } catch(PDOException $e) {
        echo "<script>alert('Terjadi kesalahan sistem'); window.history.back();</script>";
    }
} else {
    echo "<script>alert('Data tidak lengkap'); window.history.back();</script>";
}
?>