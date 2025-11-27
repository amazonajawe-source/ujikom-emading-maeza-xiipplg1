# 🖼️ Setup Logo E-Mading

## 📋 Langkah Setup Logo:

### 1. Copy File Logo
Salin file `baknusniboss (1).jpg` ke folder:
```
c:\xampp\htdocs\MAEZA UJIKOM\images\baknusniboss (1).jpg
```

### 2. Verifikasi File
Pastikan file logo ada di lokasi yang benar:
- Path: `images/baknusniboss (1).jpg`
- Format: JPG/JPEG
- Ukuran: Optimal 200x200px atau lebih

### 3. Test Logo
Buka halaman login untuk melihat logo:
```
http://localhost/MAEZA UJIKOM/login.php
```

## ✅ Perubahan yang Telah Dibuat:

### 🔧 File yang Diupdate:
- `login.php` - Logo di header login
- `pages/admin.php` - Logo di sidebar admin
- `pages/guru.php` - Logo di header guru
- `pages/siswa.php` - Logo di header siswa
- `css/multiuser-login.css` - Styling logo login
- `css/logo-styles.css` - Styling logo dashboard (BARU)

### 🎨 Styling Logo:
- **Login**: 80x80px dengan border-radius dan shadow
- **Admin Sidebar**: 40x40px compact
- **Dashboard Header**: 50x50px dengan hover effect
- **Responsive**: Menyesuaikan ukuran di mobile

### 📱 Responsive Design:
- Desktop: Logo ukuran penuh
- Mobile: Logo diperkecil otomatis
- Hover effect: Scale 1.05x

## 🚨 Troubleshooting:

### Logo Tidak Muncul:
1. Pastikan file `baknusniboss (1).jpg` ada di folder `images/`
2. Cek nama file harus persis sama (termasuk spasi dan tanda kurung)
3. Clear browser cache (Ctrl+F5)

### Logo Terlalu Besar/Kecil:
- Edit file `css/logo-styles.css`
- Ubah nilai `width` dan `height`

---
**Status**: ✅ Logo setup siap, tinggal copy file gambar!