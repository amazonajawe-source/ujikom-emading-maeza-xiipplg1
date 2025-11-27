<?php
session_start();
require_once '../config/database.php';

header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['role'] ?? '';

try {
    if($user_role === 'admin') {
        // Admin sees all notifications
        $stmt = $pdo->prepare("SELECT n.*, a.judul as article_title, u.username as author_name 
                              FROM notifications n 
                              LEFT JOIN artikel a ON n.id_artikel = a.id_artikel 
                              LEFT JOIN users u ON a.id_user = u.id 
                              WHERE n.is_read = 0 
                              ORDER BY n.created_at DESC LIMIT 20");
        $stmt->execute();
        $notifications = $stmt->fetchAll();
        
        // Get total unread count for admin
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM notifications WHERE is_read = 0");
        $stmt->execute();
        $unread_count = $stmt->fetch()['count'];
    } else {
        // Regular users see only their notifications
        $stmt = $pdo->prepare("SELECT * FROM notifications WHERE id_user = ? AND is_read = 0 ORDER BY created_at DESC LIMIT 10");
        $stmt->execute([$user_id]);
        $notifications = $stmt->fetchAll();
        
        // Get total unread count
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM notifications WHERE id_user = ? AND is_read = 0");
        $stmt->execute([$user_id]);
        $unread_count = $stmt->fetch()['count'];
    }
    
    echo json_encode([
        'success' => true,
        'notifications' => $notifications,
        'unread_count' => $unread_count
    ]);
    
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
?>