<?php
session_start();
require_once '../config/database.php';

header('Content-Type: application/json');

// Support both logged in and anonymous users
if(!isset($_SESSION['user_id'])) {
    if(!isset($_SESSION['anonymous_id'])) {
        $_SESSION['anonymous_id'] = 'anon_' . uniqid();
    }
    $user_identifier = $_SESSION['anonymous_id'];
    $is_anonymous = true;
} else {
    $user_identifier = $_SESSION['user_id'];
    $is_anonymous = false;
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $artikel_id = (int)$input['artikel_id'];
    
    try {
        if($is_anonymous) {
            // Check for anonymous like
            $stmt = $pdo->prepare("SELECT id_like FROM likes WHERE id_artikel = ? AND anonymous_id = ?");
            $stmt->execute([$artikel_id, $user_identifier]);
        } else {
            // Check for logged in user like
            $stmt = $pdo->prepare("SELECT id_like FROM likes WHERE id_artikel = ? AND id_user = ?");
            $stmt->execute([$artikel_id, $user_identifier]);
        }
        
        $liked = $stmt->fetch() ? true : false;
        
        echo json_encode([
            'success' => true,
            'liked' => $liked,
            'is_anonymous' => $is_anonymous
        ]);
        
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error']);
    }
}
?>