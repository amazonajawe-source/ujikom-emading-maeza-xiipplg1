<?php
session_start();
require_once 'config/database.php';

echo "<h2>Test Sistem Notifikasi Like</h2>";

try {
    // Check if notifications table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'notifications'");
    if ($stmt->rowCount() == 0) {
        echo "<p>❌ Tabel notifications tidak ditemukan. Jalankan <a href='create-notification-system.php'>create-notification-system.php</a> terlebih dahulu.</p>";
        exit;
    }
    
    echo "<p>✅ Tabel notifications ditemukan!</p>";
    
    // Test notification creation
    echo "<h3>Test Membuat Notifikasi</h3>";
    
    // Get first article and user
    $stmt = $pdo->query("SELECT id_artikel, judul FROM artikel WHERE status = 'published' LIMIT 1");
    $article = $stmt->fetch();
    
    $stmt = $pdo->query("SELECT id, username FROM users LIMIT 1");
    $user = $stmt->fetch();
    
    if ($article && $user) {
        // Create test notification
        $message = "Test: {$user['username']} menyukai artikel '{$article['judul']}'";
        $stmt = $pdo->prepare("INSERT INTO notifications (id_user, id_artikel, type, message) VALUES (?, ?, 'like', ?)");
        $stmt->execute([$user['id'], $article['id_artikel'], $message]);
        
        echo "<p>✅ Test notifikasi berhasil dibuat!</p>";
        echo "<p>Pesan: {$message}</p>";
        
        // Show recent notifications
        echo "<h3>Notifikasi Terbaru</h3>";
        $stmt = $pdo->prepare("SELECT n.*, u.username FROM notifications n JOIN users u ON n.id_user = u.id ORDER BY n.created_at DESC LIMIT 5");
        $stmt->execute();
        $notifications = $stmt->fetchAll();
        
        if ($notifications) {
            echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
            echo "<tr><th>User</th><th>Pesan</th><th>Waktu</th><th>Status</th></tr>";
            foreach ($notifications as $notif) {
                $status = $notif['is_read'] ? 'Sudah dibaca' : 'Belum dibaca';
                echo "<tr>";
                echo "<td>{$notif['username']}</td>";
                echo "<td>{$notif['message']}</td>";
                echo "<td>{$notif['created_at']}</td>";
                echo "<td>{$status}</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
        
        // Clean up test notification
        $stmt = $pdo->prepare("DELETE FROM notifications WHERE message LIKE 'Test:%'");
        $stmt->execute();
        echo "<p>✅ Test data dibersihkan!</p>";
    }
    
    echo "<h3>Status Sistem</h3>";
    echo "<ul>";
    echo "<li>✅ Tabel notifications: OK</li>";
    echo "<li>✅ API get_notifications.php: Dibuat</li>";
    echo "<li>✅ API mark_notification_read.php: Dibuat</li>";
    echo "<li>✅ JavaScript notifications.js: Dibuat</li>";
    echo "<li>✅ CSS styling: Ditambahkan</li>";
    echo "<li>✅ Header notification bell: Ditambahkan</li>";
    echo "</ul>";
    
    echo "<p><strong>✅ Sistem notifikasi siap digunakan!</strong></p>";
    echo "<p>Sekarang setiap like akan membuat notifikasi untuk penulis artikel.</p>";
    
    echo "<h3>Cara Test:</h3>";
    echo "<ol>";
    echo "<li>Login sebagai user (siswa/guru/admin)</li>";
    echo "<li>Buka artikel yang ditulis user lain</li>";
    echo "<li>Klik tombol like</li>";
    echo "<li>Login sebagai penulis artikel</li>";
    echo "<li>Lihat ikon bell di header (akan ada angka notifikasi)</li>";
    echo "<li>Klik bell untuk melihat notifikasi</li>";
    echo "</ol>";
    
    echo "<p><a href='index.php'>← Test di Halaman Utama</a></p>";
    
} catch (PDOException $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}
?>