<?php
$host = 'localhost';
$username = 'root';
$password = '';

try {
    // Koneksi ke MySQL
    $pdo = new PDO("mysql:host=$host;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h2>🚀 Setup Lengkap E-Mading</h2>";
    
    // Buat database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS maeza_ujikom");
    $pdo->exec("USE maeza_ujikom");
    echo "✅ Database 'maeza_ujikom' dibuat<br>";
    
    // Drop tabel lama
    $pdo->exec("DROP TABLE IF EXISTS posts");
    $pdo->exec("DROP TABLE IF EXISTS categories");
    $pdo->exec("DROP TABLE IF EXISTS users");
    
    // Buat tabel users
    $pdo->exec("CREATE TABLE users (
        id INT PRIMARY KEY AUTO_INCREMENT,
        username VARCHAR(50) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        nip_nis VARCHAR(20),
        kelas VARCHAR(10),
        password VARCHAR(255) NOT NULL,
        role ENUM('admin', 'guru', 'siswa') DEFAULT 'siswa',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    echo "✅ Tabel users dibuat<br>";
    
    // Buat tabel categories
    $pdo->exec("CREATE TABLE categories (
        id INT PRIMARY KEY AUTO_INCREMENT,
        name VARCHAR(100) NOT NULL,
        slug VARCHAR(100) UNIQUE NOT NULL,
        icon VARCHAR(50) DEFAULT 'fas fa-folder',
        description TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    echo "✅ Tabel categories dibuat<br>";
    
    // Buat tabel posts
    $pdo->exec("CREATE TABLE posts (
        id INT PRIMARY KEY AUTO_INCREMENT,
        title VARCHAR(255) NOT NULL,
        slug VARCHAR(255) UNIQUE NOT NULL,
        content TEXT NOT NULL,
        excerpt TEXT,
        image VARCHAR(255),
        category_id INT,
        author_id INT,
        author_role ENUM('admin', 'guru', 'siswa'),
        status ENUM('draft', 'published') DEFAULT 'draft',
        views INT DEFAULT 0,
        likes INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
        FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE CASCADE
    )");
    echo "✅ Tabel posts dibuat<br>";
    
    // Insert users dengan password hash yang benar
    $users = [
        ['Administrator', 'admin@example.com', 'ADM001', null, 'admin123', 'admin'],
        ['Budi Santoso', 'guru@example.com', '196501011990031001', null, 'guru123', 'guru'],
        ['Ahmad Rizki', 'siswa@example.com', '2024001', 'XII-A', 'siswa123', 'siswa']
    ];
    
    $stmt = $pdo->prepare("INSERT INTO users (username, email, nip_nis, kelas, password, role) VALUES (?, ?, ?, ?, ?, ?)");
    
    foreach($users as $user) {
        $hashedPassword = password_hash($user[4], PASSWORD_DEFAULT);
        $stmt->execute([$user[0], $user[1], $user[2], $user[3], $hashedPassword, $user[5]]);
        echo "✅ User {$user[1]} / {$user[4]} dibuat<br>";
    }
    
    // Insert categories
    $categories = [
        ['Akademik', 'akademik', 'fas fa-graduation-cap', 'Informasi akademik dan pembelajaran'],
        ['Ekstrakurikuler', 'ekstrakurikuler', 'fas fa-trophy', 'Kegiatan ekstrakurikuler dan prestasi'],
        ['Pengumuman', 'pengumuman', 'fas fa-bullhorn', 'Pengumuman resmi sekolah'],
        ['Berita', 'berita', 'fas fa-newspaper', 'Berita dan informasi terkini']
    ];
    
    $stmt = $pdo->prepare("INSERT INTO categories (name, slug, icon, description) VALUES (?, ?, ?, ?)");
    foreach($categories as $cat) {
        $stmt->execute($cat);
    }
    echo "✅ 4 Kategori dibuat<br>";
    
    // Insert sample posts
    $posts = [
        ['Pengumuman Ujian Semester', 'pengumuman-ujian-semester', 'Jadwal ujian semester akan dimulai pada tanggal 20 Januari 2024.', 'Jadwal ujian semester akan dimulai...', 3, 1, 'admin', 'published', 150],
        ['Lomba Karya Tulis Ilmiah', 'lomba-karya-tulis-ilmiah', 'Pendaftaran lomba karya tulis ilmiah dibuka hingga 30 Januari 2024.', 'Pendaftaran lomba karya tulis...', 2, 2, 'guru', 'published', 89],
        ['Artikel Siswa - Teknologi AI', 'artikel-siswa-teknologi-ai', 'AI telah menjadi bagian penting dalam pendidikan modern.', 'AI telah menjadi bagian penting...', 1, 3, 'siswa', 'draft', 0]
    ];
    
    $stmt = $pdo->prepare("INSERT INTO posts (title, slug, content, excerpt, category_id, author_id, author_role, status, views) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    foreach($posts as $post) {
        $stmt->execute($post);
    }
    echo "✅ 3 Sample posts dibuat<br>";
    
    echo "<br><div style='background: #d4edda; padding: 20px; border-radius: 10px; border: 1px solid #c3e6cb;'>";
    echo "<h3>🎉 Setup Berhasil!</h3>";
    echo "<h4>📋 Kredensial Login:</h4>";
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr style='background: #f8f9fa;'><th style='padding: 10px;'>Role</th><th style='padding: 10px;'>Email</th><th style='padding: 10px;'>Password</th></tr>";
    echo "<tr><td style='padding: 10px; color: #dc3545;'><strong>ADMIN</strong></td><td style='padding: 10px;'>admin@example.com</td><td style='padding: 10px; background: #fff3cd;'><strong>admin123</strong></td></tr>";
    echo "<tr><td style='padding: 10px; color: #28a745;'><strong>GURU</strong></td><td style='padding: 10px;'>guru@example.com</td><td style='padding: 10px; background: #fff3cd;'><strong>guru123</strong></td></tr>";
    echo "<tr><td style='padding: 10px; color: #007bff;'><strong>SISWA</strong></td><td style='padding: 10px;'>siswa@example.com</td><td style='padding: 10px; background: #fff3cd;'><strong>siswa123</strong></td></tr>";
    echo "</table>";
    echo "</div>";
    
    echo "<br><p><a href='login.php' style='background: #007bff; color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; font-size: 16px;'>🔗 LOGIN SEKARANG</a></p>";
    
} catch(Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>