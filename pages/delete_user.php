<?php
session_start();
require_once '../config/database.php';
require_once '../includes/security.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    secure_redirect('../login.php');
}

$user_id = (int)($_GET['id'] ?? 0);
if($user_id <= 0) {
    echo "<script>alert('ID pengguna tidak valid'); window.history.back();</script>";
    exit;
}

// Prevent admin from deleting themselves
if($user_id == $_SESSION['user_id']) {
    echo "<script>alert('Tidak dapat menghapus akun sendiri'); window.history.back();</script>";
    exit;
}

try {
    // Get user info
    $stmt = $pdo->prepare("SELECT username, role FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
    
    if(!$user) {
        echo "<script>alert('Pengguna tidak ditemukan'); window.history.back();</script>";
        exit;
    }
    
    // Prevent deleting other admins
    if($user['role'] == 'admin') {
        echo "<script>alert('Tidak dapat menghapus pengguna admin lain'); window.history.back();</script>";
        exit;
    }
    
    // Start transaction
    $pdo->beginTransaction();
    
    // Delete user's articles first
    $stmt = $pdo->prepare("DELETE FROM artikel WHERE id_user = ?");
    $stmt->execute([$user_id]);
    
    // Delete user's likes
    $stmt = $pdo->prepare("DELETE FROM likes WHERE id_user = ?");
    $stmt->execute([$user_id]);
    
    // Delete user's notifications
    $stmt = $pdo->prepare("DELETE FROM notifications WHERE id_user = ?");
    $stmt->execute([$user_id]);
    
    // Delete user
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $result = $stmt->execute([$user_id]);
    
    if($result) {
        $pdo->commit();
        echo "<script>alert('Pengguna \"" . addslashes($user['username']) . "\" berhasil dihapus!'); window.location.replace('admin.php');</script>";
    } else {
        $pdo->rollback();
        echo "<script>alert('Gagal menghapus pengguna'); window.history.back();</script>";
    }
    
} catch(PDOException $e) {
    if($pdo->inTransaction()) {
        $pdo->rollback();
    }
    echo "<script>alert('Terjadi kesalahan sistem saat menghapus pengguna'); window.history.back();</script>";
}
?>