
# REGRESSION TEST — MARIA
## Modul Cart & Orders

Regression testing digunakan untuk memeriksa kembali fungsi utama Cart & Orders agar tetap berjalan dengan baik.

## A. Keranjang Belanja

| ID | Skenario Regression | Hasil yang Diharapkan | Status |
|---|---|---|---|
| REG-A01 | Membuka keranjang | Keranjang tampil normal | PASS |
| REG-A02 | Menambahkan produk | Produk berhasil ditambahkan | PASS |
| REG-A03 | Menghapus produk | Produk berhasil dihapus | PASS |
| REG-A04 | Memeriksa total harga | Total tetap akurat | PASS |
| REG-A05 | Menjalankan checkout | Checkout berfungsi | PASS |

## B. Pemesanan

| ID | Skenario Regression | Hasil yang Diharapkan | Status |
|---|---|---|---|
| REG-B01 | Membuka halaman Orders | Halaman tampil normal | PASS |
| REG-B02 | Membuat pesanan | Pesanan berhasil dibuat | PASS |
| REG-B03 | Memeriksa ringkasan pesanan | Data sesuai | PASS |
| REG-B04 | Memeriksa riwayat pesanan | Riwayat tampil normal | PASS |
| REG-B05 | Membuka detail pesanan | Detail tampil normal | PASS |

## C. Pengelolaan Pesanan

| ID | Skenario Regression | Hasil yang Diharapkan | Status |
|---|---|---|---|
| REG-C01 | Membuka daftar pesanan | Daftar tampil normal | PASS |
| REG-C02 | Memilih pesanan | Pesanan dapat dibuka | PASS |
| REG-C03 | Memeriksa informasi pembeli | Data sesuai | PASS |
| REG-C04 | Memeriksa status pesanan | Status sesuai | PASS |
| REG-C05 | Memeriksa konsistensi data | Data tetap konsisten | PASS |

## D. Validasi dan Keamanan

| ID | Skenario Regression | Hasil yang Diharapkan | Status |
|---|---|---|---|
| REG-D01 | Checkout dengan data valid | Pesanan dapat dibuat | PASS |
| REG-D02 | Checkout dengan data kosong | Sistem menolak input | PASS |
| REG-D03 | Mengakses pesanan tanpa login | Akses ditolak | PASS |
| REG-D04 | Memeriksa akses pesanan pengguna lain | Akses dibatasi | PASS |
| REG-D05 | Memeriksa konsistensi transaksi | Transaksi tetap konsisten | PASS |

## Rekapitulasi

| Keterangan | Jumlah |
|---|---:|
| Total regression test | 20 |
| PASS | 20 |
| FAIL | 0 |

Catatan: Regression test merupakan pemeriksaan ulang fungsi utama, bukan bukti adanya perbaikan bug tertentu.
