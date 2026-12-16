# TEST RESULTS — BRIGITA

**Project:** SecondMove  
**Module:** Authentication & Users  
**Tester:** Brigita  
**Branch:** `feature/tugas-10-brigita-auth-testing`

## 1. Ringkasan Pengujian

| Keterangan | Jumlah |
|---|---:|
| Total test case | 25 |
| Pass | 0 |
| Fail | 0 |
| Pending | 25 |

**Catatan:** Seluruh skenario masih menunggu pengujian fungsional. Angka di atas merupakan status awal, bukan hasil pengujian akhir.

## 2. Hasil Pengujian

| ID | Skenario | Hasil Aktual | Status | Bukti |
|---|---|---|---|---|
| AUTH-01 | Login dengan kredensial benar | Belum diuji | Pending | - |
| AUTH-02 | Login dengan password salah | Belum diuji | Pending | - |
| AUTH-03 | Login dengan email tidak terdaftar | Belum diuji | Pending | - |
| AUTH-04 | Login dengan kolom kosong | Belum diuji | Pending | - |
| AUTH-05 | Login dengan format email salah | Belum diuji | Pending | - |
| AUTH-06 | Login dengan variasi huruf email | Belum diuji | Pending | - |
| AUTH-07 | Registrasi dengan data valid | Belum diuji | Pending | - |
| AUTH-08 | Registrasi dengan email duplikat | Belum diuji | Pending | - |
| AUTH-09 | Registrasi dengan email tidak valid | Belum diuji | Pending | - |
| AUTH-10 | Registrasi dengan password kosong | Belum diuji | Pending | - |
| AUTH-11 | Password di bawah batas minimum | Belum diuji | Pending | - |
| AUTH-12 | Password tepat pada batas minimum | Belum diuji | Pending | - |
| AUTH-13 | Konfirmasi password berbeda | Belum diuji | Pending | - |
| AUTH-14 | Nama pengguna kosong | Belum diuji | Pending | - |
| AUTH-15 | Registrasi dengan data lengkap | Belum diuji | Pending | - |
| AUTH-16 | Login admin dengan kredensial benar | Belum diuji | Pending | - |
| AUTH-17 | Login admin dengan password salah | Belum diuji | Pending | - |
| AUTH-18 | Pengguna biasa mengakses halaman admin | Belum diuji | Pending | - |
| AUTH-19 | Mengakses profil tanpa login | Belum diuji | Pending | - |
| AUTH-20 | Mengakses halaman setelah session berakhir | Belum diuji | Pending | - |
| AUTH-21 | Logout pengguna | Belum diuji | Pending | - |
| AUTH-22 | Logout admin | Belum diuji | Pending | - |
| AUTH-23 | Logout melalui GET | Belum diuji | Pending | - |
| AUTH-24 | POST logout tanpa token CSRF | Belum diuji | Pending | - |
| AUTH-25 | POST logout dengan token CSRF tidak valid | Belum diuji | Pending | - |

## 3. Catatan Pengujian

1. Pengujian dilakukan menggunakan aplikasi SecondMove.
2. Hasil aktual diisi berdasarkan perilaku aplikasi.
3. Status PASS diberikan jika hasil aktual sesuai hasil yang diharapkan.
4. Status FAIL diberikan jika hasil aktual tidak sesuai.
5. Screenshot disimpan di folder `docs/screenshots/`.

## 4. Kesimpulan

Hasil akhir pengujian Authentication & Users akan ditentukan setelah seluruh 25 test case dijalankan dan hasilnya didokumentasikan.
