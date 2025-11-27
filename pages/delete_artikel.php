<?php
session_start();
require_once '../config/database.php';

header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $artikel_id = (int)$input['artikel_id'];
    $user_id = $_SESSION['user_id'];
    $user_role = $_SESSION['role'];
    
    try {
        // Get article info
        $stmt = $pdo->prepare("SELECT id_user, judul FROM artikel WHERE id_artikel = ?");
        $stmt->execute([$artikel_id]);
        $article = $stmt->fetch();
        
        if(!$article) {
            echo json_encode(['success' => false, 'message' => 'Artikel tidak ditemukan']);
            exit;
        }
        
        // Check permission: admin can delete any article, others can only delete their own
        if($user_role !== 'admin' && $article['id_user'] != $user_id) {
            echo json_encode(['success' => false, 'message' => 'Tidak memiliki izin untuk menghapus artikel ini']);
            exit;
        }
        
        // Delete related data first (likes, notifications)
        $stmt = $pdo->prepare("DELETE FROM likes WHERE id_artikel = ?");
        $stmt->execute([$artikel_id]);
        
        $stmt = $pdo->prepare("DELETE FROM notifications WHERE id_artikel = ?");
        $stmt->execute([$artikel_id]);
        
        // Delete the article
        $stmt = $pdo->prepare("DELETE FROM artikel WHERE id_artikel = ?");
        $stmt->execute([$artikel_id]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Artikel berhasil dihapus'
        ]);
        
    } catch(PDOException $e) {
        error_log('Delete article error: ' . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Database error']);
    }
}
?>