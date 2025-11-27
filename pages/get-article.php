<?php
session_start();
require_once '../config/database.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    http_response_code(403);
    exit();
}

if(!isset($_GET['id'])) {
    http_response_code(400);
    exit();
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT a.*, k.nama_kategori, u.username FROM artikel a 
                      LEFT JOIN kategori k ON a.id_kategori = k.id_kategori 
                      LEFT JOIN users u ON a.id_user = u.id 
                      WHERE a.id_artikel = ?");
$stmt->execute([$id]);
$article = $stmt->fetch();

if(!$article) {
    http_response_code(404);
    exit();
}

header('Content-Type: application/json');
echo json_encode([
    'judul' => $article['judul'],
    'isi' => $article['isi'],
    'tanggal' => date('d M Y', strtotime($article['tanggal'])),
    'username' => $article['username'],
    'nama_kategori' => $article['nama_kategori'],
    'foto' => $article['foto']
]);
?>