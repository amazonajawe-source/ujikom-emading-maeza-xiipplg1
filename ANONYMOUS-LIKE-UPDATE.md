# Update: Like Tanpa Login

## 🎯 Perubahan

Sistem like sekarang **TIDAK MEMERLUKAN LOGIN**. User bisa langsung klik tombol like tanpa harus login terlebih dahulu.

## 🚀 Cara Setup

### 1. Update Database
```
http://localhost/MAEZA UJIKOM/update-likes-table.php
```

### 2. Test Sistem
```
http://localhost/MAEZA UJIKOM/test-anonymous-like.php
```

### 3. Gunakan Sistem
```
http://localhost/MAEZA UJIKOM/index.php
```

## ✅ Fitur Baru

- **Anonymous Like**: User bisa like tanpa login
- **Session Tracking**: Like disimpan dalam session browser
- **LocalStorage Backup**: Like juga disimpan di localStorage
- **Persistent Likes**: Like tetap ada saat refresh halaman
- **Mixed Users**: Support user login dan anonymous bersamaan

## 🔧 Cara Kerja

1. **User Anonymous**: 
   - Otomatis dapat ID anonymous unik
   - Like disimpan dengan anonymous_id
   - Status like tersimpan di localStorage

2. **User Login**: 
   - Like disimpan dengan user_id seperti biasa
   - Tetap bisa akses fitur lain yang perlu login

## 📊 Database Changes

Tabel `likes` sekarang memiliki:
- `id_user` (nullable) - untuk user login
- `anonymous_id` (nullable) - untuk user anonymous
- Constraint: salah satu harus diisi

## 🎉 Hasil

Sekarang semua visitor bisa langsung like artikel tanpa hambatan login!