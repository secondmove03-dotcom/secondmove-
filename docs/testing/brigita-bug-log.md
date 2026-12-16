# Bug Log — Brigita

**Project:** SecondMove  
**Module:** Authentication & Users  
**Branch:** `feature/tugas-10-brigita-auth-testing`

---

## BUG-001 — Logout Tidak Menggunakan Validasi CSRF

| Atribut | Keterangan |
|---|---|
| ID | BUG-001 |
| Modul | Authentication & Users |
| Prioritas | High |
| Status | Fixed — Verified |
| Penanggung jawab | Brigita |

### 1. Deskripsi Bug

Proses logout sebelumnya dapat dipanggil melalui metode GET tanpa validasi token CSRF. Kondisi tersebut berpotensi menyebabkan pengguna logout tanpa tindakan yang disengaja.

### 2. Perbaikan

Perbaikan yang telah diterapkan:

- Logout diwajibkan menggunakan metode POST.
- Token CSRF diperiksa sebelum session dihancurkan.
- Permintaan tanpa token CSRF ditolak.
- Permintaan dengan token CSRF tidak valid ditolak.
- Halaman konfirmasi logout ditambahkan untuk pengguna.
- Halaman konfirmasi logout admin diperbaiki agar menggunakan mekanisme POST.

### 3. File yang Diubah

1. `modules/auth/controllers/AuthController.php`
2. `public/index.php`
3. `modules/screens/views/admin-logout-confirm.php`
4. `modules/auth/views/logout-confirm.php`

### 4. Bukti Perbaikan

**Commit:** `ea15fed`

Pemeriksaan sintaks PHP:

| File | Hasil |
|---|---|
| AuthController.php | PASS |
| public/index.php | PASS |
| admin-logout-confirm.php | PASS |
| logout-confirm.php | PASS |

### 5. Hasil Pengujian Verifikasi

| No. | Skenario Pengujian | Hasil |
|---|---|---|
| 1 | Mengakses halaman logout melalui GET hanya menampilkan halaman konfirmasi dan tidak mengakhiri sesi pengguna. | PASS |
| 2 | Mengirim permintaan POST logout tanpa token CSRF. Permintaan berhasil ditolak dan sesi tetap aktif. | PASS |
| 3 | Mengirim permintaan POST logout dengan token CSRF tidak valid. Permintaan berhasil ditolak dan sesi tetap aktif. | PASS |

### 6. Kesimpulan

BUG-001 berhasil diperbaiki dengan menerapkan metode POST dan validasi token CSRF pada proses logout.

Berdasarkan tiga skenario pengujian verifikasi, seluruh hasil menunjukkan PASS. Dengan demikian, perbaikan BUG-001 dinyatakan berhasil dan telah terverifikasi.

### 7. Status Akhir

**Fixed — Verified**

Seluruh skenario pengujian verifikasi BUG-001 berhasil dijalankan sesuai hasil yang diharapkan.