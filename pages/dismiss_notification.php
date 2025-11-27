<?php
session_start();
require_once '../config/database.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'siswa') {
    http_response_code(403);
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);
$article_id = (int)($input['article_id'] ?? 0);

if($article_id > 0) {
    // Clear rejection message from session
    $rejection_key = 'rejection_' . $_SESSION['user_id'] . '_' . $article_id;
    if(isset($_SESSION[$rejection_key])) {
        unset($_SESSION[$rejection_key]);
    }
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false]);
}
?>