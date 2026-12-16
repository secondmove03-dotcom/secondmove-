# TEST RESULTS — BRIGITA

**Project:** SecondMove  
**Module:** Authentication & Users  
**Tester:** Brigita  
**Branch:** `feature/tugas-10-brigita-auth-testing`

## 1. Ringkasan Pengujian

| Keterangan | Jumlah |
|---|---:|
| Total test case | 25 |
| Pass | 25 |
| Fail | 0 |
| Pending | 0 |

## 2. Hasil Pengujian

| ID | Skenario | Hasil Aktual | Status |
|---|---|---|---|
| AUTH-01 | Login dengan kredensial benar | Berhasil login dan masuk ke Beranda. | PASS |
| AUTH-02 | Login dengan password salah | Login ditolak. | PASS |
| AUTH-03 | Login dengan email tidak terdaftar | Login ditolak. | PASS |
| AUTH-04 | Login dengan kolom kosong | Sistem menolak input kosong. | PASS |
| AUTH-05 | Login dengan format email salah | Format email tidak valid ditolak. | PASS |
| AUTH-06 | Login dengan variasi huruf email | Login berhasil dengan variasi huruf email. | PASS |
| AUTH-07 | Registrasi dengan data valid | Registrasi berhasil. | PASS |
| AUTH-08 | Registrasi dengan email duplikat | Email yang sudah terdaftar ditolak. | PASS |
| AUTH-09 | Registrasi dengan email tidak valid | Format email tidak valid ditolak. | PASS |
| AUTH-10 | Registrasi dengan password kosong | Registrasi ditolak. | PASS |
| AUTH-11 | Password di bawah batas minimum | Password `123` ditolak. | PASS |
| AUTH-12 | Password tepat pada batas minimum | Password 8 karakter diterima. | PASS |
| AUTH-13 | Konfirmasi password berbeda | Registrasi ditolak. | PASS |
| AUTH-14 | Nama pengguna kosong | Registrasi ditolak. | PASS |
| AUTH-15 | Registrasi dengan data lengkap | Akun berhasil dibuat. | PASS |
| AUTH-16 | Login admin dengan kredensial benar | Berhasil masuk ke Dashboard Admin. | PASS |
| AUTH-17 | Login admin dengan password salah | Login admin ditolak. | PASS |
| AUTH-18 | Pengguna biasa mengakses halaman admin | Akses admin ditolak/dibatasi. | PASS |
| AUTH-19 | Mengakses profil tanpa login | Sistem mengarahkan pengguna ke Login. | PASS |
| AUTH-20 | Mengakses halaman setelah session berakhir | Sistem meminta login kembali setelah sesi tidak aktif. | PASS* |
| AUTH-21 | Logout pengguna | Logout berhasil dan kembali ke Splash. | PASS |
| AUTH-22 | Logout admin | Logout berhasil dan kembali ke Splash. | PASS |
| AUTH-23 | Logout melalui GET | Halaman konfirmasi tampil; tab Beranda tetap dapat diakses setelah refresh. | PASS |
| AUTH-24 | POST logout tanpa token CSRF | Permintaan tanpa token dilaporkan ditolak. | PASS |
| AUTH-25 | POST logout dengan token CSRF tidak valid | Token tidak valid dilaporkan ditolak. | PASS |

## 3. Catatan Pengujian

1. Pengujian dilakukan menggunakan aplikasi SecondMove.
2. AUTH-20 dicatat berdasarkan laporan bahwa aplikasi meminta login kembali setelah sesi tidak aktif. Durasi timeout aktual belum dicatat secara terukur.
3. AUTH-23 memastikan halaman konfirmasi logout melalui GET tidak langsung mengakhiri sesi.
4. AUTH-24 dan AUTH-25 dicatat berdasarkan konfirmasi hasil pengujian dari tester.
5. Pemeriksaan sintaks PHP pada empat file perbaikan logout sebelumnya berhasil.
6. Screenshot pengujian dapat dilampirkan pada folder `docs/screenshots/`.

## 4. Kesimpulan

Berdasarkan hasil pengujian yang dilaporkan, seluruh 25 skenario pengujian modul Authentication & Users dinyatakan PASS. Pengujian regression test dan usability/SUS merupakan dokumentasi terpisah.