-- Database E-Mading Multiuser
CREATE DATABASE IF NOT EXISTS maeza_ujikom;
USE maeza_ujikom;

-- Drop existing tables
DROP TABLE IF EXISTS log_aktifitas;
DROP TABLE IF EXISTS likes;
DROP TABLE IF EXISTS artikel;
DROP TABLE IF EXISTS kategori;
DROP TABLE IF EXISTS users;

-- Users table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'guru', 'siswa') DEFAULT 'siswa',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Categories table
CREATE TABLE kategori (
    id_kategori int(11) not null AUTO_INCREMENT,
    nama_kategori varchar(255) not null,
    primary key (id_kategori)
);  

-- Artikel table
CREATE TABLE artikel (
    id_artikel int(11) not null AUTO_INCREMENT,
    judul varchar(255) not null,
    isi text not null,
    tanggal date not null,
    id_user int(11) not null,
    id_kategori int(11) not null,
    foto varchar(255),
    status enum('draft','published') DEFAULT 'draft',
    foreign key (id_user) references users(id),
    foreign key (id_kategori) references kategori(id_kategori),
    primary key (id_artikel)
);

create table likes (
    id_like bigint(15) not null auto_increment,
    id_artikel int(11) not null,
    id_user int(11) not null,
    primary key (id_like),
    foreign key (id_artikel) references artikel(id_artikel),
    foreign key (id_user) references users(id)
);

create table log_aktifitas (
    id_log bigint(20) not null auto_increment,
    id_user int(11) not null,
    aksi varchar(255) not null,
    waktu datetime not null,
    primary key (id_log),
    foreign key (id_user) references users(id)
);

-- Insert Users
INSERT INTO users (username, email, password, role) VALUES 
('Administrator', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Budi Santoso', 'guru@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'guru'),
('Ahmad Rizki', 'siswa@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'siswa');

-- Insert Kategori
INSERT INTO kategori (nama_kategori) VALUES 
('Akademik'),
('Ekstrakurikuler'),
('Pengumuman'),
('Berita'),
('Olahraga'),
('Teknologi');

-- Insert Sample Artikel
INSERT INTO artikel (judul, isi, tanggal, id_user, id_kategori, foto, status) VALUES 
('Pembukaan Tahun Ajaran Baru 2024/2025', 'Selamat datang di tahun ajaran baru 2024/2025. Kami mengundang seluruh siswa, guru, dan orang tua untuk menghadiri acara pembukaan yang akan dilaksanakan pada hari Senin, 15 Juli 2024. Acara ini akan dimulai pukul 07.00 WIB di aula sekolah. Mari kita sambut tahun ajaran baru dengan semangat dan tekad yang kuat untuk meraih prestasi terbaik.', '2024-01-15', 2, 3, 'https://via.placeholder.com/400x250/4CAF50/white?text=Pembukaan+TA', 'published'),
('Prestasi Siswa dalam Olimpiade Matematika', 'Selamat kepada tim olimpiade matematika SMK Bakti Nusantara 666 yang berhasil meraih juara 2 dalam kompetisi tingkat provinsi. Tim yang terdiri dari Ahmad Rizki, Sari Dewi, dan Budi Pratama telah menunjukkan dedikasi dan kerja keras yang luar biasa. Prestasi ini membanggakan dan menjadi motivasi bagi siswa lainnya.', '2024-01-10', 2, 1, 'https://via.placeholder.com/400x250/2196F3/white?text=Olimpiade+Math', 'published'),
('Kegiatan Ekstrakurikuler Pramuka', 'Kegiatan pramuka akan dimulai setiap hari Jumat pukul 14.00-16.00 WIB. Kegiatan ini wajib diikuti oleh seluruh siswa kelas X. Pramuka merupakan kegiatan yang dapat membentuk karakter, kedisiplinan, dan jiwa kepemimpinan siswa. Silakan mendaftar di ruang OSIS untuk mendapatkan seragam pramuka.', '2024-01-08', 2, 2, 'https://via.placeholder.com/400x250/FF9800/white?text=Pramuka', 'published'),
('Pengumuman Ujian Tengah Semester', 'Ujian Tengah Semester (UTS) akan dilaksanakan mulai tanggal 20-25 Februari 2024. Seluruh siswa diharapkan mempersiapkan diri dengan baik. Jadwal ujian akan diumumkan melalui papan pengumuman dan website sekolah. Pastikan untuk membawa alat tulis lengkap dan kartu ujian pada saat pelaksanaan.', '2024-01-05', 1, 3, 'https://via.placeholder.com/400x250/F44336/white?text=UTS', 'published'),
('Workshop Teknologi AI untuk Guru', 'Sekolah mengadakan workshop tentang penerapan teknologi AI dalam pembelajaran. Workshop ini ditujukan untuk seluruh guru dan akan dilaksanakan pada hari Sabtu, 10 Februari 2024. Materi workshop meliputi penggunaan ChatGPT untuk pendidikan, tools AI untuk membuat materi pembelajaran, dan etika penggunaan AI di sekolah.', '2024-01-03', 1, 6, 'https://via.placeholder.com/400x250/9C27B0/white?text=AI+Workshop', 'published'),
('Turnamen Futsal Antar Kelas', 'Turnamen futsal antar kelas akan segera dimulai! Pendaftaran dibuka untuk seluruh kelas dari tanggal 1-10 Februari 2024. Biaya pendaftaran Rp 50.000 per tim. Juara 1 akan mendapat piala dan uang pembinaan Rp 500.000. Daftarkan tim kalian sekarang di ruang OSIS!', '2024-01-01', 2, 5, 'https://via.placeholder.com/400x250/4CAF50/white?text=Futsal+Tournament', 'published');

-- Insert Sample Likes
INSERT INTO likes (id_artikel, id_user) VALUES 
(1, 1), (1, 2), (1, 3),
(2, 1), (2, 3),
(3, 2), (3, 3),
(4, 1),
(5, 1), (5, 2),
(6, 2), (6, 3);

