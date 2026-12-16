# TEST CASE — AUTHENTICATION & USERS

**Project:** SecondMove  
**Tester:** Brigita  
**Module:** Authentication & Users  
**Branch:** `feature/tugas-10-brigita-auth-testing`

## A. Login

| ID | Skenario | Langkah Pengujian | Hasil yang Diharapkan | Jenis |
|---|---|---|---|---|
| AUTH-01 | Login dengan kredensial benar | Masukkan email dan password terdaftar, lalu klik Login. | Berhasil masuk ke Beranda. | Normal |
| AUTH-02 | Login dengan password salah | Masukkan email benar dan password salah. | Login ditolak dan pesan kesalahan muncul. | Negatif |
| AUTH-03 | Login dengan email tidak terdaftar | Masukkan email yang belum terdaftar. | Login ditolak. | Negatif |
| AUTH-04 | Login dengan kolom kosong | Kosongkan email dan password, lalu klik Login. | Validasi kolom wajib muncul. | Negatif |
| AUTH-05 | Login dengan format email salah | Masukkan email dengan format tidak valid. | Validasi format email muncul. | Negatif |
| AUTH-06 | Login dengan variasi huruf email | Masukkan email dengan variasi huruf besar/kecil. | Sistem memproses sesuai aturan email aplikasi. | Boundary |

## B. Registrasi

| ID | Skenario | Langkah Pengujian | Hasil yang Diharapkan | Jenis |
|---|---|---|---|---|
| AUTH-07 | Registrasi dengan data valid | Isi seluruh kolom dengan data valid. | Akun berhasil dibuat. | Normal |
| AUTH-08 | Registrasi dengan email duplikat | Gunakan email yang sudah terdaftar. | Registrasi ditolak. | Negatif |
| AUTH-09 | Registrasi dengan email tidak valid | Masukkan email tanpa format yang benar. | Validasi email muncul. | Negatif |
| AUTH-10 | Registrasi dengan password kosong | Kosongkan kolom password. | Registrasi ditolak. | Negatif |
| AUTH-11 | Password di bawah batas minimum | Masukkan password lebih pendek dari ketentuan. | Validasi panjang password muncul. | Boundary |
| AUTH-12 | Password tepat pada batas minimum | Masukkan password dengan panjang minimum yang diizinkan. | Sistem menerima jika ketentuan lain terpenuhi. | Boundary |
| AUTH-13 | Konfirmasi password berbeda | Masukkan password dan konfirmasi yang berbeda. | Registrasi ditolak. | Negatif |
| AUTH-14 | Nama pengguna kosong | Kosongkan kolom nama. | Validasi nama wajib muncul. | Negatif |
| AUTH-15 | Registrasi dengan data lengkap | Isi seluruh kolom dengan data valid dan email baru. | Akun berhasil dibuat dan tersimpan. | Normal |

## C. Login dan Hak Akses Admin

| ID | Skenario | Langkah Pengujian | Hasil yang Diharapkan | Jenis |
|---|---|---|---|---|
| AUTH-16 | Login admin dengan kredensial benar | Masukkan kredensial admin yang valid. | Berhasil masuk ke Dashboard Admin. | Normal |
| AUTH-17 | Login admin dengan password salah | Masukkan password admin yang salah. | Login ditolak. | Negatif |
| AUTH-18 | Pengguna biasa mengakses halaman admin | Login sebagai pengguna biasa, lalu akses URL admin. | Akses ditolak atau dialihkan. | Keamanan |
| AUTH-19 | Mengakses profil tanpa login | Logout, kemudian buka URL profil. | Sistem meminta login. | Keamanan |
| AUTH-20 | Mengakses halaman setelah session berakhir | Biarkan session berakhir, lalu akses halaman terlindungi. | Sistem meminta login kembali. | Keamanan |

## D. Logout dan Keamanan CSRF

| ID | Skenario | Langkah Pengujian | Hasil yang Diharapkan | Jenis |
|---|---|---|---|---|
| AUTH-21 | Logout pengguna | Login sebagai pengguna, klik Logout, lalu konfirmasi. | Session pengguna berakhir. | Regression |
| AUTH-22 | Logout admin | Login sebagai admin, klik Logout, lalu konfirmasi. | Session admin berakhir. | Regression |
| AUTH-23 | Logout melalui GET | Akses URL logout menggunakan GET. | Session tidak langsung dihancurkan dan konfirmasi ditampilkan. | Keamanan |
| AUTH-24 | POST logout tanpa token CSRF | Kirim permintaan POST logout tanpa token. | Permintaan ditolak. | Keamanan |
| AUTH-25 | POST logout dengan token CSRF tidak valid | Kirim POST logout menggunakan token yang salah. | Permintaan ditolak dan session tetap aktif. | Keamanan |

## Catatan Pengujian

- Total test case: 25.
- Hasil aktual setiap pengujian dicatat pada `brigita-test-results.md`.
- Status Pass atau Fail ditentukan setelah pengujian dilakukan.
- Screenshot hasil pengujian disimpan di folder `docs/screenshots/`.
- Skenario yang tidak sesuai dengan implementasi aplikasi harus dicatat sebagai temuan, bukan langsung dianggap lulus.
