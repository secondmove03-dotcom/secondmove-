# Modul 1 — Autentikasi & Pengguna

## Route
- `index.php?page=login` — login pengguna.
- `index.php?page=register` — registrasi pengguna.
- `index.php?page=admin-login` — login khusus Admin.
- `index.php?page=profile` — melihat dan memperbarui profil (wajib login).
- `index.php?page=admin-dashboard` — halaman awal Admin (khusus role admin).
- `index.php?page=logout` — mengakhiri sesi.

## Membuat akun Admin
Akun Admin tidak dibuat melalui formulir registrasi umum. Dari terminal pada folder proyek jalankan:

```bash
php database/create-admin.php
```

Isi nama, email, nomor WhatsApp, dan password ketika diminta. Skrip hanya bisa dijalankan melalui CLI, bukan browser. Jika email sudah ada, akun tersebut diperbarui menjadi Admin dan password di-hash ulang.

## Pengujian
1. Registrasi dengan WhatsApp kosong harus ditolak.
2. Registrasi dengan password minimal 8 karakter berhasil; kolom `password_hash` berisi hash, bukan password asli.
3. Login akun user berhasil dan diarahkan ke profil.
4. User yang belum login membuka `?page=profile` harus diarahkan ke login.
5. Login user melalui `?page=admin-login` harus ditolak.
6. Login Admin melalui halaman Admin berhasil dan diarahkan ke dashboard Admin.
7. User biasa membuka `?page=admin-dashboard` harus mendapat HTTP 403.
8. Ubah nama/email/WhatsApp pada profil lalu simpan; data harus berubah di tabel `users`.
9. Logout lalu buka kembali `?page=profile`; aplikasi harus meminta login kembali.

## Catatan database
Skema Tugas 6 mengizinkan `whatsapp_number` bernilai NULL. Aplikasi ini mewajibkan nomor WhatsApp saat registrasi dan saat memperbarui profil. Data seed lama yang sudah NULL tidak dihapus atau diubah otomatis.
