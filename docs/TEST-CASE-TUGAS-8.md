# TEST CASE PENGUJIAN TUGAS 8 – SECONDMOVE

## 1. Informasi Pengujian

| Keterangan | Detail |
|---|---|
| Nama aplikasi | SecondMove |
| Modul | Implementasi Tugas 8 |
| Backend | PHP Native |
| Database | MySQL |
| Lingkungan | XAMPP |
| Penguji | Tim SecondMove |
| Status awal | Belum diuji |

## 2. Tujuan Pengujian

Pengujian dilakukan untuk memastikan fitur aplikasi SecondMove berjalan sesuai kebutuhan Tugas 8, meliputi validasi server-side, autentikasi, manajemen session, role-based access control, file upload, dan internal API.

## 3. Test Case Autentikasi dan Pengguna

| ID | Skenario Pengujian | Langkah Pengujian | Hasil yang Diharapkan | Status |
|---|---|---|---|---|
| TC-01 | Login dengan akun valid | Masukkan email dan password yang benar | Pengguna berhasil login | Belum diuji |
| TC-02 | Login dengan password salah | Masukkan email benar dan password salah | Login ditolak | Belum diuji |
| TC-03 | Login dengan email tidak terdaftar | Masukkan email yang belum terdaftar | Login ditolak | Belum diuji |
| TC-04 | Login dengan kolom kosong | Kosongkan email atau password | Sistem menolak input kosong | Belum diuji |
| TC-05 | Registrasi dengan data valid | Isi seluruh data registrasi sesuai ketentuan | Akun berhasil dibuat | Belum diuji |
| TC-06 | Registrasi dengan email tidak valid | Masukkan format email yang salah | Sistem menolak email | Belum diuji |
| TC-07 | Registrasi dengan email duplikat | Gunakan email yang sudah terdaftar | Sistem menolak pendaftaran | Belum diuji |
| TC-08 | Registrasi dengan password tidak memenuhi ketentuan | Masukkan password yang terlalu pendek | Sistem menolak password | Belum diuji |
| TC-09 | Logout | Klik tombol logout | Session pengguna diakhiri | Belum diuji |

## 4. Test Case Hak Akses dan Session

| ID | Skenario Pengujian | Langkah Pengujian | Hasil yang Diharapkan | Status |
|---|---|---|---|---|
| TC-10 | User mengakses halaman yang memerlukan login | Buka halaman terlindungi tanpa login | Pengguna diarahkan ke halaman login | Belum diuji |
| TC-11 | User mengakses halaman admin | Login sebagai user, lalu buka halaman admin | Akses ditolak atau diarahkan sesuai aturan aplikasi | Belum diuji |
| TC-12 | Admin mengakses halaman admin | Login sebagai admin dan buka halaman admin | Admin dapat mengakses halaman sesuai haknya | Belum diuji |
| TC-13 | Session setelah login | Login dan periksa status session | Session pengguna terbentuk | Belum diuji |
| TC-14 | Session setelah logout | Logout kemudian buka halaman terlindungi | Pengguna harus login kembali | Belum diuji |
| TC-15 | Session tidak aktif selama 30 menit | Biarkan session tidak aktif selama 30 menit, kemudian akses halaman terlindungi | Session berakhir dan pengguna harus login kembali | Belum diuji |
| TC-16 | Session ID setelah login | Catat ID session sebelum dan sesudah login | Session ID diperbarui setelah autentikasi berhasil | Belum diuji |

## 5. Test Case Validasi Server-Side dan Database

| ID | Skenario Pengujian | Langkah Pengujian | Hasil yang Diharapkan | Status |
|---|---|---|---|---|
| TC-17 | Input kolom wajib kosong | Kirim formulir dengan kolom wajib kosong | Data ditolak oleh server | Belum diuji |
| TC-18 | Input melebihi batas karakter | Masukkan teks melebihi batas yang ditentukan | Data ditolak atau divalidasi sesuai aturan | Belum diuji |
| TC-19 | Input dengan tipe data tidak sesuai | Kirim nilai yang tidak sesuai tipe data | Server menolak input | Belum diuji |
| TC-20 | Pengujian SQL Injection | Masukkan teks uji seperti `' OR '1'='1` pada kolom input | Input tidak mengubah struktur query atau melewati autentikasi | Belum diuji |
| TC-21 | Pengujian input HTML/JavaScript | Masukkan teks uji `<script>alert(1)</script>` pada kolom teks | Input tidak dieksekusi sebagai JavaScript ketika ditampilkan | Belum diuji |

## 6. Test Case File Upload

| ID | Skenario Pengujian | Langkah Pengujian | Hasil yang Diharapkan | Status |
|---|---|---|---|---|
| TC-22 | Upload gambar JPG valid | Unggah gambar JPG berukuran maksimal 2 MB | Gambar diterima | Belum diuji |
| TC-23 | Upload gambar PNG valid | Unggah gambar PNG berukuran maksimal 2 MB | Gambar diterima | Belum diuji |
| TC-24 | Upload gambar WEBP valid | Unggah gambar WEBP berukuran maksimal 2 MB | Gambar diterima | Belum diuji |
| TC-25 | Upload file dengan ekstensi tidak diizinkan | Unggah file PDF atau TXT | File ditolak | Belum diuji |
| TC-26 | Upload file melebihi batas ukuran | Unggah gambar lebih dari 2 MB | File ditolak | Belum diuji |
| TC-27 | Upload lebih dari lima gambar | Pilih enam gambar dalam satu proses unggah | Sistem menolak jumlah gambar yang melebihi batas | Belum diuji |
| TC-28 | Pemeriksaan MIME file | Uji file yang ekstensi namanya diubah menjadi JPG tetapi isinya bukan gambar | File ditolak berdasarkan pemeriksaan MIME | Belum diuji |
| TC-29 | Pemeriksaan nama file hasil upload | Unggah gambar dan periksa nama file yang disimpan | Nama file menggunakan nama acak, bukan nama asli pengguna | Belum diuji |

## 7. Test Case Internal API

Endpoint pengujian:

`http://localhost/secondmove/public/index.php?page=api-products`

| ID | Skenario Pengujian | Langkah Pengujian | Hasil yang Diharapkan | Status |
|---|---|---|---|---|
| TC-30 | API tanpa autentikasi | Akses endpoint tanpa login | API mengembalikan JSON yang meminta login | Sudah diuji |
| TC-31 | API dengan autentikasi user | Login sebagai user lalu akses endpoint | API mengembalikan data produk dalam JSON | Sudah diuji |
| TC-32 | API dengan kategori tidak valid | Tambahkan parameter `category=abc` | API mengembalikan pesan kategori tidak valid | Sudah diuji |
| TC-33 | API dengan parameter pencarian | Akses endpoint dengan parameter pencarian `q` | API memproses pencarian sesuai ketentuan | Belum diuji |
| TC-34 | API dengan parameter sort valid | Uji nilai `newest`, `cheapest`, `expensive`, dan `area` | API menerima pilihan pengurutan yang valid | Belum diuji |
| TC-35 | API dengan metode HTTP selain GET | Akses endpoint menggunakan metode POST | API mengembalikan status HTTP 405 | Belum diuji |

## 8. Rekapitulasi Pengujian

| Kategori | Jumlah Test Case |
|---|---:|
| Autentikasi dan pengguna | 9 |
| Hak akses dan session | 7 |
| Validasi server-side dan database | 5 |
| File upload | 8 |
| Internal API | 6 |
| **Total** | **35** |

## 9. Petunjuk Pengisian Hasil Pengujian

Setelah setiap skenario benar-benar dijalankan, ubah kolom status menjadi salah satu dari:

- **Berhasil:** Hasil aktual sesuai hasil yang diharapkan.
- **Gagal:** Hasil aktual tidak sesuai hasil yang diharapkan.
- **Belum diuji:** Skenario belum dijalankan.

Jika pengujian gagal, catat hasil aktual dan bukti berupa screenshot pada bagian dokumentasi pengujian.

Simpan bukti pengujian di folder:

`docs/testing/`

Folder tersebut dapat dibuat di dalam `docs` jika belum tersedia.

## 10. Kesimpulan

Dokumen ini berisi 35 skenario pengujian untuk implementasi Tugas 8 SecondMove. Pengujian mencakup autentikasi, hak akses, session, validasi server-side, keamanan input, file upload, dan internal API.

Hasil pengujian harus diisi berdasarkan pelaksanaan pengujian secara langsung. Status berhasil tidak boleh diberikan sebelum fitur terkait benar-benar diuji.