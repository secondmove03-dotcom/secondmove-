# SecondMove

Platform katalog dan penghubung jual-beli barang bekas di lingkungan kampus/kos UNMER Malang. Transaksi dan kesepakatan COD dilakukan oleh pembeli dan penjual melalui WhatsApp di luar sistem.

## Teknologi
- PHP Native (MVC sederhana)
- MySQL dan PDO
- HTML, CSS, JavaScript, Bootstrap
- Apache/XAMPP

## Struktur
- `app/`: konfigurasi, komponen inti, middleware, helper bersama.
- `modules/`: modul yang dikerjakan anggota; setiap modul memisahkan controller, model, dan view.
- `public/`: front controller dan aset publik.
- `pages/`: halaman umum yang bukan bagian dari CRUD modul.
- `routes/`: pemetaan URL ke controller.
- `database/`: skema dan data contoh.
- `storage/`: unggahan dan log; jangan menyimpan rahasia di sini.
- `docs/`: dokumen rancangan, screenshot, dan laporan.
- `tests/`: skenario dan catatan pengujian.

## Modul rancangan
1. `auth`: autentikasi dan pengguna.
2. `products`: pengelolaan produk penjual.
3. `catalog`: katalog, pencarian, filter, dan detail produk.
4. `orders`: keranjang, pesanan, dan alur WhatsApp/COD.
5. `admin`: administrasi dan laporan.

## Menjalankan (akan dilengkapi setelah konfigurasi aplikasi dibuat)
1. Pasang XAMPP dan jalankan Apache serta MySQL.
2. Buat database `secondmove`.
3. Import `database/schema.sql`, lalu `database/seed.sql` jika sudah tersedia.
4. Salin `.env.example` menjadi `.env`, lalu sesuaikan konfigurasi lokal.
5. Buka `http://localhost/secondmove/public`.

## Kontribusi Git
- `main`: versi stabil.
- `dev`: integrasi.
- Gunakan branch fitur, misalnya `feature/auth-users`.
- Gabungkan ke `dev` melalui Pull Request dan review anggota lain.
- Jangan commit `.env`, password, token, atau data pribadi.

## Catatan
Folder ini adalah kerangka awal. Nama kolom, relasi, route, validasi, dan query harus disesuaikan dengan DDL final Tugas 6 sebelum implementasi.


## Modul 1 — Autentikasi & Pengguna
Lihat `docs/MODUL-1-AUTH.md` untuk route, pembuatan akun Admin melalui CLI, dan skenario pengujian.
