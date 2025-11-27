# E-Mading Multiuser System

Sistem E-Mading dengan login multiuser (Admin, Guru, Siswa) dan hak akses berbeda.

## 🚀 Setup & Installation

### 1. Database Setup
```bash
# Import database
mysql -u root -p < setup.sql
```

### 2. Konfigurasi Database
Edit `config/database.php`:
```php
$host = 'localhost';
$dbname = 'maeza_ujikom';
$username = 'root';     // Sesuaikan
$password = '';         // Sesuaikan
```

### 3. Web Server
- XAMPP: Letakkan di `htdocs/MAEZA UJIKOM`
- WAMP: Letakkan di `www/MAEZA UJIKOM`
- LAMP: Letakkan di `/var/www/html/MAEZA UJIKOM`

## 🔗 URL Akses

### Halaman Utama
```
http://localhost/MAEZA UJIKOM/index.php
```

### Login Multiuser
```
http://localhost/MAEZA UJIKOM/login.php
```

## 🔑 Demo Credentials

### Admin (Mengelola Sistem)
- **Email**: admin@example.com
- **Password**: admin123
- **Akses**: Dashboard admin lengkap

### Guru (Tulis Artikel Langsung Publish)
- **Email**: guru@example.com
- **Password**: guru123
- **Akses**: Tulis artikel, kelola artikel sendiri

### Siswa (Tulis Artikel Perlu Approval)
- **Email**: siswa@example.com
- **Password**: siswa123
- **Akses**: Tulis artikel (draft), lihat status

## 👥 Fitur per Role

### 🛡️ Admin
- ✅ Statistik lengkap sistem
- ✅ Manajemen semua postingan
- ✅ Approve artikel siswa
- ✅ Manajemen user dan kategori

### 👨🏫 Guru
- ✅ Tulis artikel (langsung publish)
- ✅ Kelola artikel sendiri
- ✅ Statistik artikel dan views

### 🎓 Siswa
- ✅ Tulis artikel (status draft)
- ✅ Lihat status artikel (Published/Pending)
- ✅ Statistik artikel sendiri

## 📁 Struktur File

```
MAEZA UJIKOM/
├── config/
│   └── database.php          # Koneksi database
├── includes/
│   ├── header.php           # Header layout
│   └── footer.php           # Footer layout
├── pages/
│   ├── admin.php            # Dashboard admin
│   ├── guru.php             # Dashboard guru
│   └── siswa.php            # Dashboard siswa
├── css/                     # File CSS
├── js/                      # File JavaScript
├── index.php                # Halaman utama
├── login.php                # Login multiuser
├── logout.php               # Logout handler
├── setup.sql                # Setup database
└── README.md                # Dokumentasi
```

## 🎯 Cara Testing

### 1. Test Login Multiuser
1. Buka `login.php`
2. Pilih role (Admin/Guru/Siswa)
3. Masukkan kredensial
4. Otomatis redirect ke dashboard sesuai role

### 2. Test Fitur Guru
1. Login sebagai guru
2. Tulis artikel baru
3. Artikel langsung published
4. Lihat di "Artikel Saya"

### 3. Test Fitur Siswa
1. Login sebagai siswa
2. Tulis artikel baru
3. Artikel masuk status "Menunggu Persetujuan"
4. Lihat statistik artikel

### 4. Test Fitur Admin
1. Login sebagai admin
2. Lihat statistik lengkap
3. Kelola semua postingan
4. Approve artikel siswa

## 🛠️ Troubleshooting

### Database Error
- Pastikan MySQL running
- Cek kredensial di `config/database.php`
- Import ulang `setup.sql`

### CSS/JS Tidak Load
- Pastikan struktur folder benar
- Clear browser cache

### Login Gagal
- Gunakan kredensial yang tepat
- Pastikan database ter-setup dengan benar

## 🔒 Security Features

- ✅ Role-based Access Control
- ✅ Enhanced Session Management
- ✅ Secure Logout with Confirmation
- ✅ Password Hashing
- ✅ SQL Injection Protection
- ✅ XSS Protection
- ✅ CSRF Protection

## 📱 Responsive Design

- ✅ Desktop optimized
- ✅ Tablet friendly
- ✅ Mobile responsive
- ✅ Cross-browser compatible

---

**Developed by**: Maeza Ujikom Team
**Version**: 1.0.0
**License**: MIT