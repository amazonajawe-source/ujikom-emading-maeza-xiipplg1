-- Setup Database E-Mading Multiuser (Corrected)
CREATE DATABASE IF NOT EXISTS maeza_ujikom;
USE maeza_ujikom;

-- Drop existing tables if exist
DROP TABLE IF EXISTS likes;
DROP TABLE IF EXISTS notifications;
DROP TABLE IF EXISTS artikel;
DROP TABLE IF EXISTS kategori;
DROP TABLE IF EXISTS users;

-- Users table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    nip_nis VARCHAR(20),
    kelas VARCHAR(10),
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'guru', 'siswa') DEFAULT 'siswa',
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Categories table (Indonesian: kategori)
CREATE TABLE kategori (
    id_kategori INT PRIMARY KEY AUTO_INCREMENT,
    nama_kategori VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE,
    icon VARCHAR(50) DEFAULT 'fas fa-folder',
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Articles table (Indonesian: artikel)
CREATE TABLE artikel (
    id_artikel INT PRIMARY KEY AUTO_INCREMENT,
    judul VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE,
    isi TEXT NOT NULL,
    excerpt TEXT,
    foto VARCHAR(255),
    id_kategori INT,
    id_user INT,
    status ENUM('draft', 'published', 'pending', 'rejected') DEFAULT 'draft',
    views INT DEFAULT 0,
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori) ON DELETE SET NULL,
    FOREIGN KEY (id_user) REFERENCES users(id) ON DELETE CASCADE
);

-- Likes table
CREATE TABLE likes (
    id_like INT PRIMARY KEY AUTO_INCREMENT,
    id_artikel INT,
    id_user INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_artikel) REFERENCES artikel(id_artikel) ON DELETE CASCADE,
    FOREIGN KEY (id_user) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_like (id_artikel, id_user)
);

-- Notifications table
CREATE TABLE notifications (
    id_notification INT PRIMARY KEY AUTO_INCREMENT,
    id_user INT,
    id_artikel INT,
    message TEXT NOT NULL,
    type ENUM('article_approved', 'article_rejected', 'new_article') DEFAULT 'new_article',
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (id_artikel) REFERENCES artikel(id_artikel) ON DELETE CASCADE
);

-- Insert users (password: admin123, guru123, siswa123)
INSERT INTO users (username, email, nip_nis, kelas, password, role) VALUES 
('Administrator', 'admin@example.com', 'ADM001', NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Budi Santoso', 'guru@example.com', '196501011990031001', NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'guru'),
('Siti Nurhaliza', 'siti.guru@example.com', '197203151995122001', NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'guru'),
('Ahmad Rizki', 'siswa@example.com', '2024001', 'XII-A', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'siswa'),
('Dewi Sartika', 'dewi.siswa@example.com', '2024002', 'XII-B', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'siswa'),
('Randi Pratama', 'randi.siswa@example.com', '2024003', 'XI-A', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'siswa');

-- Insert categories
INSERT INTO kategori (nama_kategori, slug, icon, description) VALUES 
('Akademik', 'akademik', 'fas fa-graduation-cap', 'Informasi akademik dan pembelajaran'),
('Ekstrakurikuler', 'ekstrakurikuler', 'fas fa-trophy', 'Kegiatan ekstrakurikuler dan prestasi'),
('Pengumuman', 'pengumuman', 'fas fa-bullhorn', 'Pengumuman resmi sekolah'),
('Berita', 'berita', 'fas fa-newspaper', 'Berita dan informasi terkini');

-- Insert sample articles
INSERT INTO artikel (judul, slug, isi, excerpt, foto, id_kategori, id_user, status, views, tanggal) VALUES 
(
    'Pengumuman Ujian Semester Genap 2024',
    'pengumuman-ujian-semester-genap-2024',
    'Jadwal ujian semester genap 2024 akan dimulai pada tanggal 20 Januari 2024. Semua siswa diharapkan mempersiapkan diri dengan baik untuk menghadapi ujian ini.\n\nJadwal Ujian:\n- 20-22 Januari 2024: Ujian Teori untuk semua mata pelajaran\n- 23-25 Januari 2024: Ujian Praktik untuk mata pelajaran yang memerlukan\n- 26 Januari 2024: Ujian Susulan bagi siswa yang berhalangan\n\nKetentuan Ujian:\n- Siswa wajib hadir 15 menit sebelum ujian dimulai\n- Membawa alat tulis lengkap\n- Memakai seragam sekolah yang rapi\n- Tidak diperbolehkan membawa HP atau alat elektronik lainnya',
    'Jadwal ujian semester genap akan dimulai pada tanggal 20 Januari 2024. Semua siswa diharapkan mempersiapkan diri dengan baik...',
    'https://via.placeholder.com/400x250',
    3,
    1,
    'published',
    234,
    '2024-01-15 10:00:00'
),
(
    'Lomba Karya Tulis Ilmiah 2024',
    'lomba-karya-tulis-ilmiah-2024',
    'Pendaftaran lomba karya tulis ilmiah tingkat sekolah dibuka hingga 30 Januari 2024 dengan tema besar "Teknologi untuk Masa Depan". Lomba ini terbuka untuk seluruh siswa kelas X, XI, dan XII.',
    'Pendaftaran lomba karya tulis ilmiah tingkat sekolah dibuka hingga 30 Januari 2024 dengan tema "Teknologi untuk Masa Depan"...',
    'https://via.placeholder.com/400x250',
    2,
    2,
    'published',
    156,
    '2024-01-14 14:30:00'
),
(
    'Artikel Siswa - Teknologi AI di Pendidikan',
    'artikel-siswa-teknologi-ai-di-pendidikan',
    'Artificial Intelligence (AI) telah menjadi bagian penting dalam dunia pendidikan modern. Teknologi ini membantu proses pembelajaran menjadi lebih efektif dan personal.',
    'Artificial Intelligence (AI) telah menjadi bagian penting dalam dunia pendidikan modern...',
    'https://via.placeholder.com/400x250',
    1,
    4,
    'draft',
    0,
    '2024-01-16 09:15:00'
),
(
    'Artikel Siswa Ditolak - Contoh',
    'artikel-siswa-ditolak-contoh',
    'Ini adalah contoh artikel yang ditolak untuk testing purposes.',
    'Ini adalah contoh artikel yang ditolak untuk testing purposes...',
    'https://via.placeholder.com/400x250',
    1,
    5,
    'rejected',
    0,
    '2024-01-16 11:00:00'
);

SELECT 'Database setup completed successfully with correct table names!' as message;