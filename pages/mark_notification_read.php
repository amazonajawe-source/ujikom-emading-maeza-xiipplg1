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
    $user_id = $_SESSION['user_id'];
    $user_role = $_SESSION['role'] ?? '';
    
    try {
        if(isset($input['mark_all']) && $input['mark_all'] === true) {
            // Mark all notifications as read
            if($user_role === 'admin') {
                $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE is_read = 0");
                $stmt->execute();
            } else {
                $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE id_user = ? AND is_read = 0");
                $stmt->execute([$user_id]);
            }
        } else {
            // Mark single notification as read
            $notification_id = (int)$input['notification_id'];
            
            if($user_role === 'admin') {
                // Admin can mark any notification as read
                $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE id_notification = ?");
                $stmt->execute([$notification_id]);
            } else {
                // Regular users can only mark their own notifications
                $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE id_notification = ? AND id_user = ?");
                $stmt->execute([$notification_id, $user_id]);
            }
        }
        
        echo json_encode(['success' => true]);
        
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error']);
    }
}
?>