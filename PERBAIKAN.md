# Panduan Perbaikan Sistem E-Mading

## 🔧 Langkah-langkah Perbaikan

### 1. Setup Database
```bash
# Pastikan MySQL/MariaDB berjalan di XAMPP
# Import database dengan file setup.sql
mysql -u root -p < setup.sql
```

### 2. Test Koneksi Database
Buka di browser: `http://localhost/MAEZA UJIKOM/test-db.php`

Jika ada error koneksi:
- Pastikan XAMPP MySQL berjalan
- Cek kredensial di `config/database.php`

### 3. Perbaiki Password Hash
Buka di browser: `http://localhost/MAEZA UJIKOM/fix-passwords.php`

### 4. Test Login
Buka: `http://localhost/MAEZA UJIKOM/login.php`

**Kredensial Login:**
- **Admin**: admin@example.com / admin123
- **Guru**: guru@example.com / guru123  
- **Siswa**: siswa@example.com / siswa123

## ✅ Perbaikan yang Telah Dilakukan

1. **Login.php**:
   - Perbaikan error handling
   - Pengecekan koneksi database
   - Pesan error yang lebih spesifik

2. **Admin.php**:
   - Perbaikan redirect URL
   - Query statistik user yang benar

3. **Database**:
   - Script perbaikan password hash
   - File test koneksi database

4. **Logout.php**:
   - Sistem logout yang berfungsi

## 🚨 Troubleshooting

### Error "Connection failed"
- Pastikan MySQL berjalan di XAMPP
- Cek `config/database.php`
- Import ulang `setup.sql`

### Login Gagal
- Jalankan `fix-passwords.php` terlebih dahulu
- Gunakan kredensial yang tepat
- Pastikan role dipilih

### CSS Tidak Load
- Pastikan struktur folder benar
- Clear browser cache

## 📁 File yang Diperbaiki
- `login.php` - Error handling
- `pages/admin.php` - Redirect & query
- `logout.php` - Sistem logout
- `test-db.php` - Test koneksi (baru)
- `fix-passwords.php` - Perbaikan password (baru)

## 🎯 Test Sistem
1. Test koneksi database
2. Perbaiki password hash
3. Test login multiuser
4. Test fitur per role
5. Test logout

---
**Status**: ✅ Sistem telah diperbaiki dan siap digunakan