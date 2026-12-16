# Bug Log — Brigita
**Project:** SecondMove  
**Module:** Authentication & Users  
**Branch:** `feature/tugas-10-brigita-auth-testing`

## BUG-001 — Logout Tidak Menggunakan Validasi CSRF

| Atribut | Keterangan |
|---|---|
| ID | BUG-001 |
| Modul | Authentication & Users |
| Prioritas | High |
| Status | Fixed — menunggu verifikasi pengujian |
| Penanggung jawab | Brigita |

### Deskripsi
Proses logout sebelumnya dapat dipanggil melalui metode GET tanpa validasi token CSRF.

### Perbaikan
- Logout diwajibkan menggunakan metode POST.
- Token CSRF diperiksa sebelum session dihancurkan.
- Permintaan tanpa token atau dengan token tidak valid ditolak.
- Halaman konfirmasi logout ditambahkan untuk pengguna dan diperbaiki untuk admin.

### File yang Diubah
1. `modules/auth/controllers/AuthController.php`
2. `public/index.php`
3. `modules/screens/views/admin-logout-confirm.php`
4. `modules/auth/views/logout-confirm.php`

### Bukti Perbaikan
Commit: `ea15fed`

Pemeriksaan sintaks PHP:
- AuthController.php — PASS
- public/index.php — PASS
- admin-logout-confirm.php — PASS
- logout-confirm.php — PASS

### Hasil Pengujian
Belum diverifikasi melalui pengujian fungsional. Hasil akan diperbarui setelah regression test dilakukan.
