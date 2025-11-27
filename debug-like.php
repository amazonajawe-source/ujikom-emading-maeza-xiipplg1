<?php
session_start();
require_once 'config/database.php';

header('Content-Type: application/json');

// Test basic functionality
try {
    // Check if likes table exists and has correct structure
    $stmt = $pdo->query("DESCRIBE likes");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $has_anonymous_id = false;
    foreach($columns as $col) {
        if($col['Field'] === 'anonymous_id') {
            $has_anonymous_id = true;
            break;
        }
    }
    
    if(!$has_anonymous_id) {
        echo json_encode([
            'success' => false, 
            'message' => 'Table structure missing anonymous_id column',
            'columns' => $columns
        ]);
        exit;
    }
    
    // Test anonymous session
    if(!isset($_SESSION['anonymous_id'])) {
        $_SESSION['anonymous_id'] = 'anon_' . uniqid();
    }
    
    // Get a test article
    $stmt = $pdo->query("SELECT id_artikel FROM artikel WHERE status = 'published' LIMIT 1");
    $article = $stmt->fetch();
    
    if(!$article) {
        echo json_encode([
            'success' => false,
            'message' => 'No published articles found'
        ]);
        exit;
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'System ready',
        'anonymous_id' => $_SESSION['anonymous_id'],
        'test_article_id' => $article['id_artikel'],
        'table_structure' => 'OK'
    ]);
    
} catch(PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>