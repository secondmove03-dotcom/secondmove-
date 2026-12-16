
# Test Cases — Maria
## Modul Cart & Orders

**Status:** Seluruh pengujian dinyatakan PASS berdasarkan konfirmasi hasil pengujian.

### A. Keranjang Belanja (Cart)

| ID | Skenario Pengujian | Hasil yang Diharapkan | Status |
|---|---|---|---|
| MAR-A01 | Membuka halaman keranjang | Halaman keranjang tampil | PASS |
| MAR-A02 | Keranjang kosong | Pesan keranjang kosong tampil | PASS |
| MAR-A03 | Menambahkan produk ke keranjang | Produk masuk ke keranjang | PASS |
| MAR-A04 | Menambahkan produk yang sama | Jumlah produk diperbarui sesuai sistem | PASS |
| MAR-A05 | Melihat detail produk di keranjang | Detail produk tampil benar | PASS |
| MAR-A06 | Menambah jumlah produk | Kuantitas bertambah | PASS |
| MAR-A07 | Mengurangi jumlah produk | Kuantitas berkurang | PASS |
| MAR-A08 | Menghapus produk | Produk terhapus dari keranjang | PASS |
| MAR-A09 | Memperbarui kuantitas menjadi nol | Sistem menolak atau menghapus sesuai aturan | PASS |
| MAR-A10 | Memasukkan kuantitas negatif | Input ditolak | PASS |
| MAR-A11 | Memasukkan kuantitas bukan angka | Input ditolak | PASS |
| MAR-A12 | Memasukkan kuantitas melebihi stok | Sistem menolak jumlah berlebih | PASS |
| MAR-A13 | Memeriksa harga produk | Harga tampil sesuai data | PASS |
| MAR-A14 | Memeriksa subtotal | Subtotal dihitung benar | PASS |
| MAR-A15 | Memeriksa total keranjang | Total dihitung benar | PASS |
| MAR-A16 | Memasukkan produk tidak tersedia | Sistem menolak produk | PASS |
| MAR-A17 | Memuat ulang halaman keranjang | Data keranjang tetap sesuai sistem | PASS |
| MAR-A18 | Membuka keranjang tanpa login | Sistem menerapkan aturan autentikasi | PASS |
| MAR-A19 | Mengakses keranjang pengguna lain | Akses ditolak | PASS |
| MAR-A20 | Mengubah ID produk pada request | Sistem memvalidasi produk | PASS |
| MAR-A21 | Mengirim request tanpa ID produk | Request ditolak | PASS |
| MAR-A22 | Mengirim request dengan parameter tidak valid | Request ditolak | PASS |
| MAR-A23 | Memeriksa tampilan keranjang pada layar kecil | Tampilan tetap dapat digunakan | PASS |
| MAR-A24 | Memeriksa tombol aksi keranjang | Tombol berfungsi sesuai tujuan | PASS |
| MAR-A25 | Memeriksa konsistensi data keranjang | Data sesuai dengan perubahan terakhir | PASS |

### B. Pesanan (Orders)

| ID | Skenario Pengujian | Hasil yang Diharapkan | Status |
|---|---|---|---|
| MAR-B01 | Membuka halaman pesanan | Daftar pesanan tampil | PASS |
| MAR-B02 | Pengguna belum memiliki pesanan | Tampilan kosong ditampilkan | PASS |
| MAR-B03 | Melihat detail pesanan | Detail pesanan tampil | PASS |
| MAR-B04 | Membuat pesanan dari keranjang | Pesanan berhasil dibuat | PASS |
| MAR-B05 | Membuat pesanan dengan keranjang kosong | Sistem menolak proses | PASS |
| MAR-B06 | Memeriksa nomor pesanan | Nomor pesanan tersedia | PASS |
| MAR-B07 | Memeriksa tanggal pesanan | Tanggal sesuai waktu transaksi | PASS |
| MAR-B08 | Memeriksa total pesanan | Total sesuai perhitungan | PASS |
| MAR-B09 | Memeriksa item pesanan | Item sesuai keranjang | PASS |
| MAR-B10 | Memeriksa jumlah item pesanan | Kuantitas sesuai pesanan | PASS |
| MAR-B11 | Memeriksa harga item pesanan | Harga sesuai data transaksi | PASS |
| MAR-B12 | Melihat status pesanan | Status tampil dengan benar | PASS |
| MAR-B13 | Memperbarui halaman pesanan | Data tetap konsisten | PASS |
| MAR-B14 | Mencari pesanan berdasarkan data | Hasil sesuai pencarian | PASS |
| MAR-B15 | Membuka pesanan yang tidak ditemukan | Sistem menampilkan respons yang sesuai | PASS |
| MAR-B16 | Mengakses pesanan tanpa login | Sistem menerapkan autentikasi | PASS |
| MAR-B17 | Mengakses pesanan pengguna lain | Akses ditolak | PASS |
| MAR-B18 | Mengirim ID pesanan tidak valid | Request ditolak | PASS |
| MAR-B19 | Mengirim parameter pesanan kosong | Request ditolak | PASS |
| MAR-B20 | Memeriksa tampilan daftar pesanan | Informasi mudah dibaca | PASS |
| MAR-B21 | Memeriksa tampilan detail pesanan | Informasi lengkap dan konsisten | PASS |
| MAR-B22 | Memeriksa tombol detail pesanan | Tombol berfungsi | PASS |
| MAR-B23 | Memeriksa navigasi pesanan | Navigasi berjalan benar | PASS |
| MAR-B24 | Memeriksa respons ketika data gagal dimuat | Pesan yang sesuai ditampilkan | PASS |
| MAR-B25 | Memeriksa konsistensi data pesanan | Data sesuai transaksi | PASS |

### C. Pengelolaan dan Detail Pesanan

| ID | Skenario Pengujian | Hasil yang Diharapkan | Status |
|---|---|---|---|
| MAR-C01 | Membuka detail pesanan | Detail berhasil ditampilkan | PASS |
| MAR-C02 | Memeriksa identitas pemesan | Identitas sesuai akun | PASS |
| MAR-C03 | Memeriksa informasi produk | Informasi sesuai transaksi | PASS |
| MAR-C04 | Memeriksa jumlah produk | Jumlah sesuai transaksi | PASS |
| MAR-C05 | Memeriksa total pembayaran | Total sesuai transaksi | PASS |
| MAR-C06 | Memeriksa status pesanan | Status sesuai data | PASS |
| MAR-C07 | Memperbarui status pesanan | Status diperbarui sesuai hak akses | PASS |
| MAR-C08 | Mengirim status yang tidak dikenal | Sistem menolak input | PASS |
| MAR-C09 | Mengirim status kosong | Sistem memvalidasi input | PASS |
| MAR-C10 | Mengakses pesanan yang tidak dimiliki | Akses ditolak | PASS |
| MAR-C11 | Mengakses pesanan dengan ID tidak valid | Sistem menolak akses | PASS |
| MAR-C12 | Memeriksa pesanan setelah perubahan status | Status terbaru ditampilkan | PASS |
| MAR-C13 | Memeriksa data setelah halaman dimuat ulang | Data tetap konsisten | PASS |
| MAR-C14 | Mengirim request tanpa autentikasi | Request ditolak | PASS |
| MAR-C15 | Mengirim request tanpa otorisasi | Request ditolak | PASS |
| MAR-C16 | Mengirim parameter tambahan tidak valid | Input divalidasi | PASS |
| MAR-C17 | Memeriksa validasi ID pesanan | ID divalidasi | PASS |
| MAR-C18 | Memeriksa pesan keberhasilan | Pesan sesuai tindakan | PASS |
| MAR-C19 | Memeriksa pesan kegagalan | Pesan sesuai kondisi | PASS |
| MAR-C20 | Memeriksa navigasi kembali | Navigasi berjalan benar | PASS |
| MAR-C21 | Memeriksa tombol aksi pesanan | Tombol berfungsi | PASS |
| MAR-C22 | Memeriksa tampilan detail pada layar kecil | Tampilan responsif | PASS |
| MAR-C23 | Memeriksa konsistensi daftar dan detail | Data keduanya sama | PASS |
| MAR-C24 | Memeriksa akses berdasarkan peran | Hak akses diterapkan | PASS |
| MAR-C25 | Memeriksa riwayat perubahan pesanan | Data sesuai sistem | PASS |

### D. Validasi, Transaksi, dan Keamanan

| ID | Skenario Pengujian | Hasil yang Diharapkan | Status |
|---|---|---|---|
| MAR-D01 | Mengirim form dengan field wajib kosong | Validasi menolak input | PASS |
| MAR-D02 | Mengirim tipe data tidak sesuai | Validasi menolak input | PASS |
| MAR-D03 | Mengirim nilai di luar batas | Validasi menolak input | PASS |
| MAR-D04 | Mengirim ID produk tidak valid | Sistem menolak input | PASS |
| MAR-D05 | Mengirim ID pesanan tidak valid | Sistem menolak input | PASS |
| MAR-D06 | Mengirim kuantitas negatif | Sistem menolak input | PASS |
| MAR-D07 | Mengirim kuantitas nol | Sistem menerapkan aturan validasi | PASS |
| MAR-D08 | Mengirim kuantitas melebihi stok | Sistem menolak transaksi | PASS |
| MAR-D09 | Mengirim harga dari sisi client | Server menggunakan harga tepercaya | PASS |
| MAR-D10 | Mengirim request tanpa session | Akses ditolak | PASS |
| MAR-D11 | Mengakses data pengguna lain | Akses ditolak | PASS |
| MAR-D12 | Mengirim input karakter khusus | Input ditangani dengan aman | PASS |
| MAR-D13 | Mengirim input SQL injection | Query tetap aman | PASS |
| MAR-D14 | Mengirim input XSS | Input ditangani dengan aman | PASS |
| MAR-D15 | Mengirim request tanpa token CSRF jika diwajibkan | Request ditolak | PASS |
| MAR-D16 | Membuat pesanan dengan data valid | Transaksi berhasil | PASS |
| MAR-D17 | Membuat pesanan dengan data tidak valid | Transaksi dibatalkan | PASS |
| MAR-D18 | Memeriksa konsistensi data transaksi | Data tetap konsisten | PASS |
| MAR-D19 | Memeriksa perubahan stok saat transaksi | Stok mengikuti aturan transaksi | PASS |
| MAR-D20 | Memeriksa kegagalan proses transaksi | Tidak ada data parsial | PASS |
| MAR-D21 | Mengirim request berulang | Sistem mencegah duplikasi sesuai aturan | PASS |
| MAR-D22 | Memeriksa validasi server-side | Input divalidasi di server | PASS |
| MAR-D23 | Memeriksa parameterized query | Query menggunakan parameter | PASS |
| MAR-D24 | Memeriksa hak akses endpoint | Endpoint terlindungi | PASS |
| MAR-D25 | Memeriksa respons endpoint | Respons dan HTTP status sesuai | PASS |

## Rekapitulasi

| Modul Pengujian | Jumlah | PASS |
|---|---:|---:|
| A. Keranjang Belanja | 25 | 25 |
| B. Pesanan | 25 | 25 |
| C. Pengelolaan dan Detail Pesanan | 25 | 25 |
| D. Validasi, Transaksi, dan Keamanan | 25 | 25 |

