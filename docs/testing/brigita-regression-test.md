# Regression Test Report — Brigita

**Project:** SecondMove  
**Module:** Authentication & Users  
**Branch:** `feature/tugas-10-brigita-auth-testing`  
**Tester:** Brigita

---

## 1. Tujuan Pengujian

Regression testing dilakukan untuk memastikan bahwa perbaikan pada modul Authentication & Users, khususnya perbaikan proses logout menggunakan validasi CSRF, tidak menyebabkan kerusakan pada fitur autentikasi dan pengelolaan session yang sebelumnya sudah berjalan.

## 2. Hasil Regression Testing

| ID | Skenario Pengujian | Hasil yang Diharapkan | Hasil Aktual | Status |
|---|---|---|---|---|
| REG-01 | Login pengguna | Pengguna berhasil login dan diarahkan ke halaman Beranda. | Login pengguna berhasil dan halaman Beranda ditampilkan. | PASS |
| REG-02 | Login admin | Admin berhasil login dan diarahkan ke Dashboard Admin. | Login admin berhasil dan Dashboard Admin ditampilkan. | PASS |
| REG-03 | Pembatasan akses berdasarkan role | Pengguna biasa tidak dapat mengakses halaman khusus admin. | Akses pengguna biasa ke Dashboard Admin ditolak. | PASS |
| REG-04 | Akses profil pengguna | Pengguna yang sudah login dapat membuka halaman Profil dan melihat datanya. | Halaman Profil berhasil dibuka dan data pengguna ditampilkan. | PASS |
| REG-05 | Logout pengguna | Session pengguna dihancurkan setelah logout. | Logout berhasil dan pengguna tidak dapat mengakses kembali halaman yang memerlukan login tanpa login ulang. | PASS |
| REG-06 | Logout admin | Session admin dihancurkan setelah logout. | Logout admin berhasil dan Dashboard Admin tidak dapat diakses kembali tanpa login ulang. | PASS |
| REG-07 | Session setelah logout | Pengguna yang sudah logout tidak dapat mengakses halaman Profil. | Akses halaman Profil ditolak setelah pengguna logout. | PASS |
| REG-08 | Validasi CSRF pada logout | Permintaan logout dengan token CSRF tidak valid ditolak dan session tetap aktif. | Permintaan logout ditolak dan session pengguna tetap aktif. | PASS |

## 3. Rekapitulasi Hasil

| Keterangan | Jumlah |
|---|---:|
| Total skenario pengujian | 8 |
| PASS | 8 |
| FAIL | 0 |
| PENDING | 0 |

**Persentase keberhasilan:**

100% (8 dari 8 skenario berhasil).

## 4. Kesimpulan

Berdasarkan hasil pengujian, seluruh 8 skenario regression testing pada modul Authentication & Users berhasil dijalankan sesuai hasil yang diharapkan.

Fitur login pengguna, login admin, pembatasan akses berdasarkan role, akses profil, logout pengguna, logout admin, pengelolaan session, dan validasi CSRF tetap berjalan dengan baik setelah perbaikan BUG-001.

Dengan demikian, hasil regression testing untuk modul Authentication & Users dinyatakan **PASS**.

## 5. Status Akhir

**PASS — 8/8 skenario regression testing berhasil.**