# 🗑️ Panduan Sistem Delete Artikel

## ✅ Sistem Delete Sudah Aktif!

Sistem untuk menghapus artikel telah berhasil dibuat dan siap digunakan.

## 🎯 Cara Menggunakan

### 1. **Login Terlebih Dahulu**
- Admin: admin@example.com / admin123
- Guru: guru@example.com / guru123  
- Siswa: siswa@example.com / siswa123

### 2. **Lokasi Tombol Delete**

#### **A. Halaman Utama (index.php)**
- Ikon trash kecil (🗑️) di pojok kanan artikel
- Hanya muncul untuk penulis artikel atau admin

#### **B. Halaman Detail Artikel (show_artikel.php)**
- Tombol "Hapus" di bawah artikel
- Hanya muncul untuk penulis artikel atau admin

#### **C. Dashboard Admin (admin.php)**
- Tombol trash di tabel "Kelola Postingan"
- Admin bisa hapus semua artikel

### 3. **Proses Delete**
1. Klik tombol delete/trash
2. Konfirmasi di dialog: "Apakah Anda yakin ingin menghapus artikel...?"
3. Klik "OK" untuk menghapus atau "Cancel" untuk batal
4. Artikel akan terhapus dan redirect ke halaman utama

## 🔒 Permission System

- **Admin**: Bisa menghapus SEMUA artikel
- **Guru**: Hanya bisa menghapus artikel sendiri
- **Siswa**: Hanya bisa menghapus artikel sendiri
- **Pengunjung**: Tidak ada akses delete

## 🛡️ Keamanan

- ✅ **Login Required**: Harus login untuk delete
- ✅ **Permission Check**: Cek izin sebelum delete
- ✅ **Confirmation Dialog**: Konfirmasi sebelum hapus
- ✅ **Cascade Delete**: Likes dan notifications ikut terhapus

## 🔧 File yang Terlibat

- `js/delete-handler.js` - JavaScript untuk konfirmasi
- `pages/delete_artikel_simple.php` - Handler delete
- `index.php` - Tombol delete di card artikel
- `show_artikel.php` - Tombol delete di halaman artikel
- `pages/admin.php` - Tombol delete di dashboard

## 🚀 Test Delete

1. **Buka**: `test-delete-simple.html`
2. **Login** dengan akun yang tersedia
3. **Klik** "Test Delete" atau cari artikel dengan tombol delete
4. **Konfirmasi** delete di dialog

## ⚠️ Catatan Penting

- **Tidak bisa undo**: Artikel yang dihapus tidak bisa dikembalikan
- **Data terkait terhapus**: Likes dan notifications ikut hilang
- **Redirect otomatis**: Setelah delete akan kembali ke halaman utama

---

**Status**: ✅ Sistem delete berfungsi normal!
**Update**: Desember 2024