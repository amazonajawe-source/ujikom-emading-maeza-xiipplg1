<?php
require_once '../config/database.php';

if(isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    // Direct update
    $pdo->query("UPDATE artikel SET status = 'rejected' WHERE id_artikel = $id");
    
    echo "<script>
        alert('Artikel berhasil ditolak!');
        window.location.href = 'admin.php';
    </script>";
}
?>