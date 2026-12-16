-- Prompt AI:
-- Sinkronkan struktur tabel products dengan ProductModel SecondMove.
-- Tambahkan kolom lokasi dan ukuran tanpa menghapus data produk yang sudah ada.

ALTER TABLE products
ADD COLUMN cod_location VARCHAR(150) DEFAULT NULL AFTER product_status,
ADD COLUMN size_choice VARCHAR(50) DEFAULT NULL AFTER cod_location,
ADD COLUMN size_detail VARCHAR(150) DEFAULT NULL AFTER size_choice;