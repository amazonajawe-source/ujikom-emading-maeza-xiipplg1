<?php
session_start();
require_once '../config/database.php';

header('Content-Type: application/json');

// Allow anonymous likes using session or IP-based tracking
if(!isset($_SESSION['user_id'])) {
    // For anonymous users, use session-based tracking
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
            // For anonymous users, use a separate table or field
            $stmt = $pdo->prepare("SELECT id_like FROM likes WHERE id_artikel = ? AND anonymous_id = ?");
            $stmt->execute([$artikel_id, $user_identifier]);
            $existing_like = $stmt->fetch();
            
            if($existing_like) {
                // Unlike - remove like
                $stmt = $pdo->prepare("DELETE FROM likes WHERE id_artikel = ? AND anonymous_id = ?");
                $stmt->execute([$artikel_id, $user_identifier]);
                $liked = false;
            } else {
                // Like - add like
                $stmt = $pdo->prepare("INSERT INTO likes (id_artikel, anonymous_id) VALUES (?, ?)");
                $stmt->execute([$artikel_id, $user_identifier]);
                $liked = true;
                
                // Create notification for article author
                createLikeNotification($pdo, $artikel_id, 'Pengunjung');
            }
        } else {
            // For logged in users
            $stmt = $pdo->prepare("SELECT id_like FROM likes WHERE id_artikel = ? AND id_user = ?");
            $stmt->execute([$artikel_id, $user_identifier]);
            $existing_like = $stmt->fetch();
            
            if($existing_like) {
                // Unlike - remove like
                $stmt = $pdo->prepare("DELETE FROM likes WHERE id_artikel = ? AND id_user = ?");
                $stmt->execute([$artikel_id, $user_identifier]);
                $liked = false;
            } else {
                // Like - add like
                $stmt = $pdo->prepare("INSERT INTO likes (id_artikel, id_user) VALUES (?, ?)");
                $stmt->execute([$artikel_id, $user_identifier]);
                $liked = true;
                
                // Get liker username
                $stmt = $pdo->prepare("SELECT username FROM users WHERE id = ?");
                $stmt->execute([$user_identifier]);
                $liker = $stmt->fetch();
                $liker_name = $liker ? $liker['username'] : 'Someone';
                
                // Create notification for article author
                createLikeNotification($pdo, $artikel_id, $liker_name);
            }
        }
        
        // Get total likes count
        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM likes WHERE id_artikel = ?");
        $stmt->execute([$artikel_id]);
        $total_likes = $stmt->fetch()['total'];
        
        echo json_encode([
            'success' => true,
            'liked' => $liked,
            'total_likes' => $total_likes,
            'is_anonymous' => $is_anonymous
        ]);
        
    } catch(PDOException $e) {
        error_log('Like handler error: ' . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
}

// Function to create like notification
function createLikeNotification($pdo, $artikel_id, $liker_name) {
    try {
        // Get article author
        $stmt = $pdo->prepare("SELECT id_user, judul FROM artikel WHERE id_artikel = ?");
        $stmt->execute([$artikel_id]);
        $article = $stmt->fetch();
        
        if($article && $article['id_user']) {
            $author_id = $article['id_user'];
            $article_title = $article['judul'];
            
            // Create notification message
            $message = "{$liker_name} menyukai artikel Anda: '{$article_title}'";
            
            // Insert notification
            $stmt = $pdo->prepare("INSERT INTO notifications (id_user, id_artikel, type, message) VALUES (?, ?, 'like', ?)");
            $stmt->execute([$author_id, $artikel_id, $message]);
        }
    } catch(PDOException $e) {
        error_log('Notification error: ' . $e->getMessage());
    }
}
?>