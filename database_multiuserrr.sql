-- Update database untuk multiuser
USE maeza_ujikom;

-- Update users table untuk 3 role
ALTER TABLE users MODIFY role ENUM('admin', 'guru', 'siswa') DEFAULT 'siswa';

-- Tambah kolom untuk data tambahan
ALTER TABLE users ADD COLUMN nip_nis VARCHAR(20) AFTER email;
ALTER TABLE users ADD COLUMN kelas VARCHAR(10) AFTER nip_nis;
ALTER TABLE users ADD COLUMN status ENUM('active', 'inactive') DEFAULT 'active' AFTER role;

-- Update posts table untuk author tracking
ALTER TABLE posts ADD COLUMN author_role ENUM('admin', 'guru', 'siswa') AFTER author_id;

-- Insert users dengan 3 role
DELETE FROM users;

-- Admin (password: admin123)
INSERT INTO users (username, email, nip_nis, password, role, status) VALUES 
('Administrator', 'admin@example.com', 'ADM001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'active');

-- Guru (password: guru123)
INSERT INTO users (username, email, nip_nis, password, role, status) VALUES 
('Budi Santoso', 'guru@example.com', '196501011990031001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'guru', 'active'),
('Siti Nurhaliza', 'siti.guru@example.com', '197203151995122001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'guru', 'active');

-- Siswa (password: siswa123)
INSERT INTO users (username, email, nip_nis, kelas, password, role, status) VALUES 
('Ahmad Rizki', 'siswa@example.com', '2024001', 'XII-A', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'siswa', 'active'),
('Dewi Sartika', 'dewi.siswa@example.com', '2024002', 'XII-B', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'siswa', 'active'),
('Randi Pratama', 'randi.siswa@example.com', '2024003', 'XI-A', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'siswa', 'active');

-- Update posts dengan author_role
UPDATE posts SET author_role = 'admin' WHERE author_id = 1;