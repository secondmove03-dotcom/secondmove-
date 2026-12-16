# TEST CASE — AUTHENTICATION & USERS

**Project:** SecondMove  
**Tester:** Brigita  
**Module:** Authentication & Users  
**Branch:** `feature/tugas-10-brigita-auth-testing`

## A. Login

| ID | Skenario | Langkah Pengujian | Hasil yang Diharapkan | Jenis |
|---|---|---|---|---|
| AUTH-01 | Login dengan kredensial benar | Masukkan email dan password akun yang sudah terdaftar, kemudian klik Login. | Login berhasil dan pengguna diarahkan ke Beranda. | Normal |
| AUTH-02 | Login dengan password salah | Masukkan email terdaftar dan password yang salah. | Login ditolak dan pesan kesalahan ditampilkan. | Negatif |
| AUTH-03 | Login dengan email tidak terdaftar | Masukkan email yang belum terdaftar dan password sembarang. | Login ditolak dan pengguna tidak dapat masuk. | Negatif |
| AUTH-04 | Login dengan kolom kosong | Kosongkan kolom email dan password, kemudian klik Login. | Validasi kolom wajib ditampilkan. | Negatif |
| AUTH-05 | Login dengan format email salah | Masukkan email dengan format tidak valid, misalnya `andi@@gmail`. | Validasi format email ditampilkan atau login ditolak. | Negatif |
| AUTH-06 | Login dengan variasi huruf email | Masukkan email terdaftar menggunakan variasi huruf besar dan kecil. | Sistem memproses email sesuai aturan yang diterapkan aplikasi. | Boundary |

## B. Registrasi

| ID | Skenario | Langkah Pengujian | Hasil yang Diharapkan | Jenis |
|---|---|---|---|---|
| AUTH-07 | Registrasi dengan data valid | Isi seluruh kolom registrasi menggunakan data valid dan email baru. | Akun berhasil dibuat. | Normal |
| AUTH-08 | Registrasi dengan email duplikat | Isi formulir menggunakan email yang sudah terdaftar. | Registrasi ditolak dan pesan email sudah digunakan ditampilkan. | Negatif |
| AUTH-09 | Registrasi dengan email tidak valid | Masukkan email dengan format tidak benar, kemudian kirim formulir. | Registrasi ditolak dan validasi email ditampilkan. | Negatif |
| AUTH-10 | Registrasi dengan password kosong | Isi data registrasi lainnya, tetapi kosongkan kolom password. | Registrasi ditolak dan validasi password ditampilkan. | Negatif |
| AUTH-11 | Password di bawah batas minimum | Masukkan password yang lebih pendek dari batas minimum aplikasi. | Registrasi ditolak dan validasi panjang password ditampilkan. | Boundary |
| AUTH-12 | Password tepat pada batas minimum | Masukkan password dengan panjang tepat sesuai batas minimum aplikasi. | Password diterima apabila seluruh ketentuan lainnya terpenuhi. | Boundary |
| AUTH-13 | Konfirmasi password berbeda | Masukkan password dan konfirmasi password yang berbeda. | Registrasi ditolak dan pesan ketidaksesuaian password ditampilkan. | Negatif |
| AUTH-14 | Nama pengguna kosong | Kosongkan kolom nama dan isi kolom lainnya dengan data valid. | Registrasi ditolak dan validasi nama wajib ditampilkan. | Negatif |
| AUTH-15 | Registrasi dengan data lengkap | Isi seluruh kolom menggunakan data valid dan email yang belum terdaftar. | Akun berhasil dibuat dan data tersimpan. | Normal |

## C. Login dan Hak Akses Admin

| ID | Skenario | Langkah Pengujian | Hasil yang Diharapkan | Jenis |
|---|---|---|---|---|
| AUTH-16 | Login admin dengan kredensial benar | Masukkan email dan password admin yang valid melalui halaman login admin. | Login berhasil dan admin diarahkan ke Dashboard Admin. | Normal |
| AUTH-17 | Login admin dengan password salah | Masukkan email admin yang benar dengan password yang salah. | Login admin ditolak dan pesan kesalahan ditampilkan. | Negatif |
| AUTH-18 | Pengguna biasa mengakses halaman admin | Login sebagai pengguna biasa, kemudian akses URL Dashboard Admin secara langsung. | Akses ditolak atau pengguna dialihkan ke halaman yang sesuai. | Keamanan |
| AUTH-19 | Mengakses profil tanpa login | Pastikan pengguna sudah logout, kemudian akses URL halaman Profil secara langsung. | Sistem menolak akses dan meminta pengguna login. | Keamanan |
| AUTH-20 | Mengakses halaman setelah session berakhir | Login, biarkan session tidak aktif hingga berakhir sesuai konfigurasi aplikasi, kemudian akses halaman yang dilindungi. | Sistem meminta pengguna login kembali. | Keamanan |

## D. Logout dan Keamanan CSRF

| ID | Skenario | Langkah Pengujian | Hasil yang Diharapkan | Jenis |
|---|---|---|---|---|
| AUTH-21 | Logout pengguna | Login sebagai pengguna biasa, klik Logout, kemudian konfirmasi logout. | Session pengguna berakhir dan sistem mengarahkan ke halaman awal. | Regression |
| AUTH-22 | Logout admin | Login sebagai admin, klik Logout, kemudian konfirmasi logout. | Session admin berakhir dan sistem mengarahkan ke halaman awal. | Regression |
| AUTH-23 | Logout melalui GET | Saat pengguna masih login, akses URL logout menggunakan metode GET melalui tab browser baru. | Halaman konfirmasi logout ditampilkan dan session tidak langsung dihancurkan. | Keamanan |
| AUTH-24 | POST logout tanpa token CSRF | Saat pengguna masih login, kirim permintaan POST ke endpoint logout tanpa menyertakan token CSRF. | Permintaan ditolak dan session pengguna tetap aktif. | Keamanan |
| AUTH-25 | POST logout dengan token CSRF tidak valid | Saat pengguna masih login, kirim permintaan POST ke endpoint logout dengan token CSRF yang salah. | Permintaan ditolak dan session pengguna tetap aktif. | Keamanan |

## Catatan Pengujian

- Total test case: 25 skenario.
- Hasil aktual setiap skenario dicatat pada `brigita-test-results.md`.
- Status PASS, FAIL, atau PENDING ditentukan berdasarkan hasil pengujian yang benar-benar dilakukan.
- Bukti berupa screenshot hasil pengujian disimpan di folder `docs/screenshots/` apabila tersedia.
- Skenario yang tidak sesuai dengan implementasi aplikasi harus dicatat sebagai temuan dan tidak boleh langsung dianggap lulus.
- Pengujian batas session harus mempertimbangkan konfigurasi timeout yang diterapkan aplikasi.
- Pengujian keamanan CSRF dilakukan dengan memastikan permintaan yang tidak valid ditolak dan session tetap aktif.