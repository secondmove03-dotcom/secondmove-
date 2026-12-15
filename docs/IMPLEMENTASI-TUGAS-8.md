# DOKUMENTASI IMPLEMENTASI TUGAS 8
## Proyek SecondMove

### 1. Identitas Proyek

- **Nama aplikasi:** SecondMove
- **Jenis aplikasi:** Web marketplace barang bekas
- **Backend:** PHP Native
- **Database:** MySQL/MariaDB
- **Frontend:** HTML, CSS, JavaScript, Bootstrap
- **Lingkungan pengembangan:** Visual Studio Code dan XAMPP

### 2. Tujuan Implementasi

Tugas 8 merupakan tahap pengembangan modul lanjutan SecondMove dengan menerapkan validasi server-side, keamanan autentikasi dan otorisasi, pengelolaan unggahan file, serta penyediaan endpoint API internal.

Implementasi tetap mempertahankan struktur aplikasi dan alur yang telah dikembangkan pada tugas sebelumnya.

### 3. Implementasi Validasi Server-Side

Validasi dilakukan pada sisi server sebelum data diproses atau disimpan ke database.

Penerapan validasi meliputi:

- Pemeriksaan field wajib.
- Pemeriksaan format email.
- Pemeriksaan panjang karakter.
- Pemeriksaan tipe dan nilai data.
- Pemeriksaan nomor WhatsApp.
- Pemeriksaan email yang telah digunakan.
- Pemeriksaan pilihan kategori dan kondisi produk.
- Pemeriksaan harga harus berupa angka positif.
- Pemeriksaan token CSRF pada formulir yang menggunakan proteksi tersebut.

Validasi dilakukan pada controller sebelum model menjalankan operasi database.

### 4. Implementasi Keamanan Database

SecondMove menggunakan PDO untuk mengakses database MySQL/MariaDB.

Penerapan keamanan meliputi:

- Prepared statement untuk query yang menerima input pengguna.
- Parameter binding untuk menghindari penyisipan input langsung ke SQL.
- Pemeriksaan kepemilikan produk berdasarkan ID pengguna yang sedang login.
- Password disimpan menggunakan `password_hash()`.
- Verifikasi password menggunakan `password_verify()`.

### 5. Implementasi Autentikasi dan Role-Based Access Control

Aplikasi memiliki dua role:

1. **User**
   - Login pengguna.
   - Registrasi pengguna.
   - Pengelolaan profil.
   - Pengelolaan produk milik sendiri.
   - Akses katalog.

2. **Admin**
   - Login khusus admin.
   - Dashboard administrasi.
   - Manajemen pengguna.
   - Manajemen produk.

Pemeriksaan role dilakukan pada server melalui mekanisme authentication guard di `public/index.php`.

Pengguna dengan status akun selain `active` tidak dapat melakukan login.

Password tidak disimpan dalam bentuk teks biasa.

### 6. Implementasi Session Security

Pengamanan session dilakukan melalui `app/core/bootstrap.php`.

Penerapan meliputi:

- Session strict mode.
- Session hanya menggunakan cookie.
- Cookie HttpOnly.
- SameSite Lax.
- Cookie Secure ketika menggunakan HTTPS.
- Regenerasi session ID setelah login.
- Batas waktu tidak aktif selama 30 menit.
- Penghapusan session dan cookie ketika logout.

### 7. Implementasi File Upload

Fitur upload gambar produk terdapat pada:

`modules/catalog/controllers/CatalogController.php`

Ketentuan upload:

| Ketentuan | Implementasi |
|---|---|
| Format | JPG, PNG, WEBP |
| Ukuran maksimal | 2 MB per gambar |
| Jumlah maksimal | 5 gambar per produk |
| Pemeriksaan MIME | Menggunakan finfo |
| Pemeriksaan file upload | is_uploaded_file() |
| Nama file | Random menggunakan random_bytes() |
| Penyimpanan | public/assets/uploads/products |
| Metadata | Disimpan pada tabel product_images |

Nama file dibuat secara acak untuk mengurangi risiko benturan nama dan penggunaan nama file dari pengguna secara langsung.

### 8. Implementasi Internal API

Endpoint API katalog:

`public/index.php?page=api-products`

File implementasi:

`modules/catalog/controllers/ProductApiController.php`

Fitur endpoint:

- Mengambil data katalog dari database.
- Mendukung pencarian berdasarkan kata kunci.
- Mendukung filter kategori.
- Mendukung pengurutan produk.
- Memerlukan autentikasi pengguna.
- Membatasi hasil maksimal 20 produk.
- Mengembalikan response JSON.
- Menggunakan HTTP status code sesuai kondisi request.

Contoh struktur response berhasil:

```json
{
  "success": true,
  "message": "Data katalog berhasil diambil.",
  "data": {
    "total": 1,
    "limit": 20,
    "filters": {
      "category": null,
      "keyword": "",
      "sort": "newest"
    },
    "products": []
  }
}
```

HTTP status yang digunakan:

| Status | Keterangan |
|---|---|
| 200 | Request berhasil |
| 400 | Parameter request tidak valid |
| 401 | Pengguna belum login |
| 405 | Metode request tidak diizinkan |
| 422 | Validasi parameter gagal |
| 500 | Kesalahan server |

### 9. Hasil Pengujian yang Telah Dilakukan

#### 9.1 Pemeriksaan Sintaks PHP

Pemeriksaan dilakukan melalui PHP bawaan XAMPP.

Perintah:

```powershell
& "C:\xampp\php\php.exe" -l modules/catalog/controllers/ProductApiController.php

& "C:\xampp\php\php.exe" -l public/index.php

& "C:\xampp\php\php.exe" -l app/core/bootstrap.php
```

Hasil:

| File | Hasil |
|---|---|
| ProductApiController.php | No syntax errors detected |
| public/index.php | No syntax errors detected |
| bootstrap.php | No syntax errors detected |

Kesimpulan: ketiga file berhasil melewati pemeriksaan sintaks PHP.

#### 9.2 Pengujian Endpoint API

Pengujian endpoint API telah dilakukan oleh pengembang melalui browser.

Catatan pengujian:

- Endpoint katalog telah diuji.
- Pengujian parameter kategori tidak valid telah dilakukan pada tahap pengujian sebelumnya.
- Pengujian autentikasi endpoint telah dilakukan sebelumnya.

Bukti berupa screenshot hasil response perlu dilampirkan pada folder dokumentasi pengujian.

### 10. Pengujian Lanjutan

Pengujian berikut tetap perlu dilakukan dan dicatat hasil aktualnya.

| No. | Skenario | Hasil yang diharapkan | Status |
|---|---|---|---|
| 1 | Login menggunakan akun user aktif | Login berhasil | Perlu bukti |
| 2 | Login menggunakan password salah | Login ditolak | Perlu bukti |
| 3 | Login menggunakan akun nonaktif | Login ditolak | Perlu bukti |
| 4 | Login menggunakan akun admin | Masuk dashboard admin | Perlu bukti |
| 5 | User membuka halaman khusus admin | Akses ditolak | Perlu bukti |
| 6 | User mengakses produk milik user lain | Akses ditolak | Perlu bukti |
| 7 | Upload gambar JPG valid | Upload berhasil | Perlu bukti |
| 8 | Upload gambar PNG valid | Upload berhasil | Perlu bukti |
| 9 | Upload gambar WEBP valid | Upload berhasil | Perlu bukti |
| 10 | Upload file melebihi 2 MB | Upload ditolak | Perlu bukti |
| 11 | Upload file dengan MIME tidak sesuai | Upload ditolak | Perlu bukti |
| 12 | Upload lebih dari 5 gambar | Upload ditolak | Perlu bukti |
| 13 | Session tidak aktif lebih dari 30 menit | Session berakhir | Perlu bukti |
| 14 | Request API tanpa login | HTTP 401 | Perlu bukti |
| 15 | Request API dengan kategori tidak valid | HTTP 422 | Perlu bukti |
| 16 | Request API menggunakan POST | HTTP 405 | Perlu bukti |
| 17 | Request API dengan pencarian valid | JSON katalog ditampilkan | Perlu bukti |
| 18 | Request API dengan sortir harga | JSON katalog terurut | Perlu bukti |

**Catatan:** status pengujian lanjutan tidak boleh diubah menjadi berhasil sebelum benar-benar diuji.

### 11. Struktur File Implementasi

```text
secondmove/
│
├── app/
│   ├── core/
│   │   ├── bootstrap.php
│   │   └── helpers.php
│   │
│   └── config/
│       └── database.php
│
├── modules/
│   ├── auth/
│   │   ├── controllers/
│   │   │   └── AuthController.php
│   │   └── models/
│   │       └── UserModel.php
│   │
│   └── catalog/
│       ├── controllers/
│       │   ├── CatalogController.php
│       │   └── ProductApiController.php
│       └── models/
│           └── ProductModel.php
│
├── public/
│   └── index.php
│
└── docs/
    └── IMPLEMENTASI-TUGAS-8.md
```

### 12. Kesimpulan

Implementasi Tugas 8 SecondMove mencakup penguatan validasi server-side, penggunaan prepared statement, autentikasi berdasarkan role, pengamanan session, validasi upload gambar, serta penyediaan endpoint API internal berbasis JSON.

Pemeriksaan sintaks pada tiga file yang diperbarui telah berhasil dilakukan. Pengujian fungsional, keamanan, dan dokumentasi bukti lanjutan tetap harus diselesaikan sebelum seluruh persyaratan Tugas 8 dinyatakan terpenuhi.

### 13. Catatan Penggunaan AI

Pengembangan kode dan dokumentasi dibantu menggunakan AI. Seluruh kode harus dipahami, ditinjau, diuji, dan dapat dijelaskan kembali oleh anggota kelompok sesuai ketentuan penggunaan AI dalam tugas perkuliahan.
