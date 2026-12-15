
<?php
/**
 * Prompt AI:
 * Perbaiki tampilan halaman Detail Pesanan SecondMove agar mengikuti referensi:
 * tipografi ringkas dan konsisten, layout dua kolom, detail produk/transaksi,
 * informasi COD, peta kecil sekitar Universitas Merdeka Malang, dan WhatsApp.
 */

if (!isset($order) || !is_array($order)) {
    http_response_code(404);
    exit('Data pesanan tidak ditemukan.');
}

$pageTitle = 'Detail Pesanan';

$money = static function ($value): string {
    return 'Rp ' . number_format((float) $value, 0, ',', '.');
};

$statusLabels = [
    'pending'   => 'Menunggu Ketemuan / COD',
    'approved'  => 'Pesanan Disetujui',
    'completed' => 'Transaksi Selesai',
    'cancelled' => 'Transaksi Dibatalkan',
];

$conditionLabels = [
    'new'      => 'Baru',
    'like_new' => 'Seperti Baru',
    'good'     => 'Baik',
    'fair'     => 'Ada Minus',
];

$orderDate = !empty($order['ordered_at']) ? strtotime($order['ordered_at']) : time();
$orderDate = $orderDate ?: time();
$orderId = (int) ($order['order_id'] ?? 0);
$invoice = 'INV-SM/' . date('Y', $orderDate) . '/' . str_pad((string) $orderId, 4, '0', STR_PAD_LEFT);

$otherName = $isBuyer
    ? ($order['seller_name'] ?? 'Penjual')
    : ($order['buyer_name'] ?? 'Pembeli');

$otherPhone = $isBuyer
    ? ($order['seller_whatsapp'] ?? '')
    : ($order['buyer_whatsapp'] ?? '');

$codLocation = trim((string) ($order['cod_location'] ?? ''));

if ($codLocation === '') {
    $codLocation = 'Titik COD kampus - sepakati dengan penjual';
}

$imagePath = trim((string) ($order['main_image'] ?? ''));
$imageUrl = '';

if ($imagePath !== '') {
    if (preg_match('~^https?://~i', $imagePath)) {
        $imageUrl = $imagePath;
    } else {
        $imagePath = ltrim(str_replace('\\', '/', $imagePath), '/');

        if (strpos($imagePath, 'public/') === 0) {
            $imagePath = substr($imagePath, 7);
        }

        if (strpos($imagePath, 'assets/') === 0) {
            $imageUrl = url($imagePath);
        } elseif (strpos($imagePath, 'uploads/') === 0) {
            $imageUrl = url('assets/' . $imagePath);
        } else {
            $imageUrl = url('assets/uploads/' . $imagePath);
        }
    }
}

$phoneDigits = preg_replace('/\D+/', '', (string) $otherPhone);

if ($phoneDigits !== '' && substr($phoneDigits, 0, 1) === '0') {
    $phoneDigits = '62' . substr($phoneDigits, 1);
}

$quantity = max(1, (int) ($order['quantity'] ?? 1));
$unitPrice = (float) ($order['unit_price'] ?? 0);
$total = $unitPrice * $quantity;
$productName = (string) ($order['product_name'] ?? 'Produk');

$message = 'Halo ' . $otherName . ', saya ingin mengonfirmasi pesanan ' .
    $productName . ' (' . $invoice . '). Apakah kita bisa bertemu untuk COD?';

$waUrl = $phoneDigits !== ''
    ? 'https://wa.me/' . $phoneDigits . '?text=' . rawurlencode($message)
    : '';

// Titik acuan peta default: Universitas Merdeka Malang.
$campusMapQuery = 'Universitas Merdeka Malang, Malang, Jawa Timur';