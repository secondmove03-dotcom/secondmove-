
<?php
/**
 * SECONDMOVE - ADMIN MANAJEMEN PRODUK
 *
 * Prompt AI:
 * Buat halaman Manajemen Produk Admin SecondMove sesuai prototype.
 * Tampilkan tabel produk berisi gambar, nama, kategori, penjual,
 * harga, status, pencarian, pagination, dan detail produk.
 * Gunakan PHP Native dan data MySQL dari AdminController.
 */

$products = isset($products) && is_array($products)
    ? $products
    : [];

$adminName = $_SESSION['user']['full_name'] ?? 'Admin';
$adminEmail = $_SESSION['user']['email'] ?? 'admin@secondmove.id';

$escape = function ($value): string {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
};

$formatRupiah = function ($price): string {
    return 'Rp ' . number_format(
        (float) $price,
        0,
        ',',
        '.'
    );
};

$getImageUrl = function ($imagePath): string {
    $path = trim((string) $imagePath);

    if ($path === '' || strpos($path, '..') !== false) {
        return '';
    }

    $path = str_replace('\\', '/', $path);

    if (filter_var($path, FILTER_VALIDATE_URL)) {
        $scheme = strtolower(
            (string) parse_url($path, PHP_URL_SCHEME)
        );

        if (in_array($scheme, ['http', 'https'], true)) {
            return $path;
        }

        return '';
    }

    return url($path);
};

$getStatus = function ($status): array {
    $status = strtolower(trim((string) $status));

    if (in_array($status, ['available', 'tersedia'], true)) {
        return [
            'label' => 'Tersedia',
            'class' => 'available'
        ];
    }

    if (in_array($status, ['sold', 'terjual'], true)) {
        return [
            'label' => 'Terjual',
            'class' => 'sold'
        ];
    }

    if (in_array($status, ['hidden', 'inactive', 'nonaktif'], true)) {
        return [
            'label' => 'Nonaktif',
            'class' => 'inactive'
        ];
    }

    return [
        'label' => ucfirst($status ?: 'Tidak diketahui'),
        'class' => 'inactive'
    ];
};
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Manajemen Produk | SecondMove</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, Helvetica, sans-serif;
    background: #fff7f6;
    color: #20283a;
}

.admin-layout {
    display: flex;
    min-height: 100vh;
}

/* SIDEBAR */

.sidebar {
    width: 185px;
    min-width: 185px;
    min-height: 100vh;
    padding: 19px 18px;
    display: flex;
    flex-direction: column;
    background: #2b1b1d;
    color: white;
}

.brand {
    display: flex;
    align-items: center;
    gap: 9px;
    margin: 0 5px 29px;
}

.brand-logo {
    width: 29px;
    height: 29px;
    display: grid;
    flex-shrink: 0;
    place-items: center;
    border-radius: 50%;
    background: white;
    color: #dc5036;
    font-size: 17px;
    font-weight: bold;
}

.brand-name {
    font-size: 14px;
    font-weight: bold;
}

.brand-subtitle {
    margin-top: 3px;
    color: #e8aaa0;
    font-size: 8px;
    letter-spacing: .7px;
}

.nav-menu {
    display: flex;
    flex-direction: column;
    gap: 7px;
}

.nav-menu a,
.logout-link {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 10px;
    border-radius: 9px;
    color: #d5c7c9;
    text-decoration: none;
    font-size: 11px;
}

.nav-menu a:hover,
.nav-menu a.active {
    background: #dc5036;
    color: white;
}

.nav-icon {
    width: 16px;
    text-align: center;
    font-size: 15px;
}

.logout-area {
    margin-top: auto;
    padding-top: 17px;
    border-top: 1px solid #493638;
}

.logout-link:hover {
    background: #493638;
    color: white;
}

/* HEADER */

.main-content {
    flex: 1;
    min-width: 0;
}

.topbar {
    height: 59px;
    padding: 0 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: white;
    border-bottom: 1px solid #f0e8e6;
}

.topbar h1 {
    margin: 0;
    font-size: 17px;
    font-weight: 700;
}

.admin-info {
    display: flex;
    align-items: center;
    gap: 9px;
    padding-left: 13px;
    border-left: 1px solid #eee7e6;
}

.admin-avatar {
    width: 31px;
    height: 31px;
    display: grid;
    place-items: center;
    border-radius: 50%;
    background: #302024;
    color: white;
    font-size: 15px;
}

.admin-details strong {
    display: block;
    font-size: 10px;
}

.admin-details span {
    display: block;
    margin-top: 3px;
    color: #8794a8;
    font-size: 9px;
}

/* CONTENT */

.content {
    width: 100%;
    max-width: 1250px;
    margin: 0 auto;
    padding: 27px 22px;
}

/* SEARCH */

.search-panel {
    margin-bottom: 14px;
    padding: 12px;
    border: 1px solid #f0e7e5;
    border-radius: 10px;
    background: white;
}

.search-box {
    width: 100%;
    max-width: 340px;
    height: 37px;
    padding: 0 10px;
    display: flex;
    align-items: center;
    gap: 8px;
    border: 1px solid #e8e2df;
    border-radius: 8px;
}

.search-box input {
    width: 100%;
    border: none;
    outline: none;
    font-size: 10px;
}

.search-box input::placeholder {
    color: #a0a0a0;
}

/* TABLE */

.table-panel {
    overflow: hidden;
    border: 1px solid #f0e7e5;
    border-radius: 12px;
    background: white;
    box-shadow: 0 3px 12px #4b25200b;
}

.table-scroll {
    width: 100%;
    overflow-x: auto;
}

table {
    width: 100%;
    min-width: 760px;
    border-collapse: collapse;
}

thead {
    background: #faf7f6;
}

th {
    padding: 14px 10px;
    border-bottom: 1px solid #f0e7e5;
    color: #655b59;
    text-align: left;
    text-transform: uppercase;
    font-size: 9px;
    font-weight: 700;
    white-space: nowrap;
}

td {
    height: 58px;
    padding: 9px 10px;
    border-bottom: 1px solid #f5efed;
    color: #302a27;
    font-size: 10px;
    vertical-align: middle;
}

tbody tr:hover {
    background: #fffafa;
}

tbody tr:last-child td {
    border-bottom: none;
}

th:first-child,
td:first-child {
    width: 35px;
    text-align: center;
}

th:nth-child(2),
td:nth-child(2) {
    width: 65px;
}

th:last-child,
td:last-child {
    width: 105px;
    text-align: center;
}

/* PRODUCT IMAGE */

.product-image {
    width: 39px;
    height: 39px;
    display: block;
    overflow: hidden;
    border-radius: 7px;
    background: #f1ece9;
    object-fit: cover;
}

.product-image-placeholder {
    width: 39px;
    height: 39px;
    display: grid;
    place-items: center;
    border-radius: 7px;
    background: #f1ece9;
    color: #a18e87;
    font-size: 8px;
}

.category-text {
    color: #887b77;
}

.price-text {
    color: #302a27;
    font-weight: 700;
    white-space: nowrap;
}

/* STATUS */

.product-status {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 9px;
    border-radius: 20px;
    font-size: 9px;
    white-space: nowrap;
}

.product-status.available {
    background: #d9f8e9;
    color: #07885c;
}

.product-status.sold {
    background: #fff1c9;
    color: #bd7900;
}

.product-status.inactive {
    background: #ffe1e6;
    color: #c62d4d;
}

/* ACTION */

.action-group {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
}

.action-button {
    width: 24px;
    height: 26px;
    display: inline-grid;
    place-items: center;
    border: none;
    border-radius: 5px;
    background: transparent;
    color: #655955;
    font-size: 12px;
    cursor: pointer;
}

.action-button:hover {
    background: #fff0ed;
    color: #dc5036;
}

/* FOOTER */

.table-footer {
    min-height: 45px;
    padding: 9px 14px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    background: white;
    border-top: 1px solid #f0e7e5;
    color: #817571;
    font-size: 9px;
}

.pagination {
    display: flex;
    align-items: center;
    gap: 5px;
}

.pagination button {
    min-width: 25px;
    height: 25px;
    padding: 0 6px;
    border: 1px solid #eee8e6;
    border-radius: 6px;
    background: white;
    color: #514844;
    cursor: pointer;
    font-size: 10px;
}

.pagination button.active {
    border-color: #dc5036;
    background: #dc5036;
    color: white;
}

.pagination button:disabled {
    opacity: .4;
    cursor: not-allowed;
}

.pagination .ellipsis {
    padding: 0 3px;
}

.empty-message {
    display: none;
    padding: 35px;
    color: #8a96a8;
    text-align: center;
    font-size: 12px;
}

/* DETAIL MODAL */

.modal-overlay {
    position: fixed;
    inset: 0;
    z-index: 1000;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 16px;
    background: #20141680;
}

.modal-overlay.show {
    display: flex;
}

.modal {
    width: 100%;
    max-width: 420px;
    max-height: 90vh;
    overflow-y: auto;
    padding: 22px;
    border-radius: 13px;
    background: white;
}

.modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 16px;
}

.modal-header h2 {
    margin: 0;
    font-size: 17px;
}

.modal-close {
    border: none;
    background: transparent;
    color: #777;
    font-size: 22px;
    cursor: pointer;
}

.modal-image {
    width: 100%;
    height: 170px;
    margin-bottom: 15px;
    border-radius: 9px;
    background: #f5f0ed;
    object-fit: contain;
}

.modal-item {
    padding: 9px 0;
    border-bottom: 1px solid #f1eeee;
}

.modal-item span {
    display: block;
    margin-bottom: 5px;
    color: #8a96a8;
    font-size: 10px;
}

.modal-item strong {
    font-size: 12px;
    font-weight: 500;
    overflow-wrap: anywhere;
}

/* RESPONSIVE */

@media(max-width: 700px) {
    .sidebar {
        width: 65px;
        min-width: 65px;
        padding: 14px 7px;
    }

    .brand {
        justify-content: center;
        margin-right: 0;
        margin-left: 0;
    }

    .brand-name,
    .brand-subtitle,
    .nav-menu a span:not(.nav-icon),
    .logout-link span {
        display: none;
    }

    .nav-menu a,
    .logout-link {
        justify-content: center;
        padding: 11px 5px;
    }

    .topbar {
        padding: 0 12px;
    }

    .topbar h1 {
        font-size: 14px;
    }

    .content {
        padding: 18px 10px;
    }

    .table-footer {
        align-items: flex-start;
        flex-direction: column;
    }
}
</style>

</head>

<body>

<div class="admin-layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            <div class="brand-logo">S</div>

            <div>
                <div class="brand-name">SecondMove</div>
                <div class="brand-subtitle">ADMIN PORTAL</div>
            </div>
        </div>

        <nav class="nav-menu">

            <a href="<?= $escape(url('index.php?page=admin-dashboard')) ?>">
                <span class="nav-icon">▦</span>
                <span>Dashboard</span>
            </a>

            <a href="<?= $escape(url('index.php?page=admin-users')) ?>">
                <span class="nav-icon">♙</span>
                <span>Pengguna</span>
            </a>

            <a class="active" href="<?= $escape(url('index.php?page=admin-products')) ?>">
                <span class="nav-icon">▤</span>
                <span>Produk</span>
            </a>

        </nav>

        <div class="logout-area">
            <a class="logout-link" href="<?= $escape(url('index.php?page=admin-logout-confirm')) ?>">
                <span class="nav-icon">⇥</span>
                <span>Keluar</span>
            </a>
        </div>

    </aside>

    <!-- MAIN -->
    <main class="main-content">

        <header class="topbar">

            <h1>Manajemen Produk</h1>

            <div class="admin-info">

                <div class="admin-avatar">♙</div>

                <div class="admin-details">
                    <strong><?= $escape($adminName) ?></strong>
                    <span><?= $escape($adminEmail) ?></span>
                </div>

            </div>

        </header>

        <section class="content">

            <!-- PENCARIAN -->
            <div class="search-panel">

                <label class="search-box">
                    <span>⌕</span>

                    <input
                        type="search"
                        id="searchProduct"
                        placeholder="Cari nama produk, kategori, atau penjual..."
                        autocomplete="off"
                    >
                </label>

            </div>

            <!-- TABEL PRODUK -->
            <section class="table-panel">

                <div class="table-scroll">

                    <table>

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Gambar</th>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th>Penjual</th>
                                <th>Harga</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="productTableBody">

                            <?php foreach ($products as $index => $product): ?>

                                <?php
                                $productId = (int) ($product['product_id'] ?? 0);
                                $productName = $product['product_name'] ?? 'Produk tanpa nama';
                                $categoryName = $product['category_name'] ?? 'Lainnya';
                                $sellerName = $product['seller_name'] ?? 'Tidak diketahui';
                                $imageUrl = $getImageUrl($product['main_image'] ?? '');
                                $status = $getStatus($product['product_status'] ?? '');
                                $price = $product['price'] ?? 0;
                                $description = $product['description'] ?? '-';
                                ?>

                                <tr
                                    class="product-row"
                                    data-id="<?= $productId ?>"
                                    data-name="<?= $escape($productName) ?>"
                                    data-category="<?= $escape($categoryName) ?>"
                                    data-seller="<?= $escape($sellerName) ?>"
                                    data-price="<?= $escape($formatRupiah($price)) ?>"
                                    data-status="<?= $escape($status['label']) ?>"
                                    data-description="<?= $escape($description) ?>"
                                    data-image="<?= $escape($imageUrl) ?>"
                                >

                                    <td><?= $index + 1 ?></td>

                                    <td>
                                        <?php if ($imageUrl !== ''): ?>

                                            <img
                                                class="product-image"
                                                src="<?= $escape($imageUrl) ?>"
                                                alt="<?= $escape($productName) ?>"
                                                loading="lazy"
                                                onerror="this.style.display='none';this.nextElementSibling.style.display='grid';"
                                            >

                                            <div
                                                class="product-image-placeholder"
                                                style="display:none"
                                            >Foto</div>

                                        <?php else: ?>

                                            <div class="product-image-placeholder">
                                                Foto
                                            </div>

                                        <?php endif; ?>
                                    </td>

                                    <td><?= $escape($productName) ?></td>

                                    <td class="category-text">
                                        <?= $escape($categoryName) ?>
                                    </td>

                                    <td><?= $escape($sellerName) ?></td>

                                    <td class="price-text">
                                        <?= $escape($formatRupiah($price)) ?>
                                    </td>

                                    <td>
                                        <span class="product-status <?= $escape($status['class']) ?>">
                                            ● <?= $escape($status['label']) ?>
                                        </span>
                                    </td>

                                    <td>

                                        <div class="action-group">

                                            <button
                                                type="button"
                                                class="action-button"
                                                title="Lihat detail"
                                                onclick="showProductDetail(this)"
                                            >◎</button>

                                            <button
                                                type="button"
                                                class="action-button"
                                                title="Edit produk"
                                                onclick="showActionNotice('edit')"
                                            >✎</button>

                                            <button
                                                type="button"
                                                class="action-button"
                                                title="Hapus produk"
                                                onclick="showActionNotice('hapus')"
                                            >♜</button>

                                        </div>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

                <div class="empty-message" id="emptyMessage">
                    Produk tidak ditemukan.
                </div>

                <footer class="table-footer">

                    <span id="tableInfo">Memuat data produk...</span>

                    <div class="pagination" id="pagination"></div>

                </footer>

            </section>

        </section>

    </main>

</div>

<!-- MODAL DETAIL PRODUK -->

<div class="modal-overlay" id="productModal">

    <div class="modal">

        <div class="modal-header">
            <h2>Detail Produk</h2>

            <button
                type="button"
                class="modal-close"
                onclick="closeProductDetail()"
            >×</button>
        </div>

        <img
            id="detailImage"
            class="modal-image"
            src=""
            alt="Foto produk"
            style="display:none"
        >

        <div class="modal-item">
            <span>ID Produk</span>
            <strong id="detailId">-</strong>
        </div>

        <div class="modal-item">
            <span>Nama Produk</span>
            <strong id="detailName">-</strong>
        </div>

        <div class="modal-item">
            <span>Kategori</span>
            <strong id="detailCategory">-</strong>
        </div>

        <div class="modal-item">
            <span>Penjual</span>
            <strong id="detailSeller">-</strong>
        </div>

        <div class="modal-item">
            <span>Harga</span>
            <strong id="detailPrice">-</strong>
        </div>

        <div class="modal-item">
            <span>Status</span>
            <strong id="detailStatus">-</strong>
        </div>

        <div class="modal-item">
            <span>Deskripsi</span>
            <strong id="detailDescription">-</strong>
        </div>

    </div>

</div>

<script>
(function () {
    'use strict';

    const rows = Array.from(
        document.querySelectorAll('.product-row')
    );

    const searchInput = document.getElementById('searchProduct');
    const pagination = document.getElementById('pagination');
    const tableInfo = document.getElementById('tableInfo');
    const emptyMessage = document.getElementById('emptyMessage');

    const perPage = 5;

    let currentPage = 1;
    let filteredRows = rows.slice();

    function createButton(label, page, active, disabled) {
        const button = document.createElement('button');

        button.type = 'button';
        button.textContent = label;
        button.disabled = Boolean(disabled);

        if (active) {
            button.classList.add('active');
        }

        button.addEventListener('click', function () {
            currentPage = page;
            renderProducts();
        });

        pagination.appendChild(button);
    }

    function renderPagination(totalPages) {
        pagination.innerHTML = '';

        createButton(
            '‹',
            Math.max(1, currentPage - 1),
            false,
            currentPage <= 1
        );

        if (totalPages <= 5) {
            for (let page = 1; page <= totalPages; page++) {
                createButton(
                    String(page),
                    page,
                    page === currentPage,
                    false
                );
            }
        } else {
            const pages = new Set([
                1,
                currentPage,
                totalPages
            ]);

            if (currentPage > 2) {
                pages.add(currentPage - 1);
            }

            if (currentPage < totalPages - 1) {
                pages.add(currentPage + 1);
            }

            const sorted = Array.from(pages).sort(function (a, b) {
                return a - b;
            });

            let previous = 0;

            sorted.forEach(function (page) {
                if (page - previous > 1) {
                    const dots = document.createElement('span');
                    dots.className = 'ellipsis';
                    dots.textContent = '...';
                    pagination.appendChild(dots);
                }

                createButton(
                    String(page),
                    page,
                    page === currentPage,
                    false
                );

                previous = page;
            });
        }

        createButton(
            '›',
            Math.min(totalPages, currentPage + 1),
            false,
            currentPage >= totalPages
        );
    }

    function renderProducts() {
        const total = filteredRows.length;
        const totalPages = Math.ceil(total / perPage);

        if (totalPages > 0 && currentPage > totalPages) {
            currentPage = totalPages;
        }

        const start = (currentPage - 1) * perPage;
        const end = Math.min(start + perPage, total);

        rows.forEach(function (row) {
            row.style.display = 'none';
        });

        filteredRows.slice(start, end).forEach(function (row, index) {
            row.style.display = '';

            const numberCell = row.querySelector('td:first-child');

            if (numberCell) {
                numberCell.textContent = String(start + index + 1);
            }
        });

        emptyMessage.style.display = total === 0 ? 'block' : 'none';

        if (total === 0) {
            tableInfo.textContent = 'Tidak ada produk ditemukan';
        } else {
            tableInfo.textContent =
                'Menampilkan ' + (start + 1) +
                ' - ' + end + ' dari ' + total + ' produk';
        }

        renderPagination(totalPages);
    }

    searchInput.addEventListener('input', function () {
        const keyword = this.value.toLowerCase().trim();

        filteredRows = rows.filter(function (row) {
            const searchable = [
                row.dataset.name,
                row.dataset.category,
                row.dataset.seller,
                row.dataset.status
            ].join(' ').toLowerCase();

            return searchable.indexOf(keyword) !== -1;
        });

        currentPage = 1;
        renderProducts();
    });

    window.showProductDetail = function (button) {
        const row = button.closest('.product-row');

        if (!row) {
            return;
        }

        document.getElementById('detailId').textContent =
            row.dataset.id || '-';

        document.getElementById('detailName').textContent =
            row.dataset.name || '-';

        document.getElementById('detailCategory').textContent =
            row.dataset.category || '-';

        document.getElementById('detailSeller').textContent =
            row.dataset.seller || '-';

        document.getElementById('detailPrice').textContent =
            row.dataset.price || '-';

        document.getElementById('detailStatus').textContent =
            row.dataset.status || '-';

        document.getElementById('detailDescription').textContent =
            row.dataset.description || '-';

        const image = document.getElementById('detailImage');
        const imageUrl = row.dataset.image || '';

        if (imageUrl !== '') {
            image.src = imageUrl;
            image.style.display = 'block';
        } else {
            image.removeAttribute('src');
            image.style.display = 'none';
        }

        document.getElementById('productModal').classList.add('show');
    };

    window.closeProductDetail = function () {
        document.getElementById('productModal').classList.remove('show');
    };

    window.showActionNotice = function (action) {
        alert(
            'Fitur ' + action +
            ' produk Admin belum diimplementasikan. Data tidak diubah.'
        );
    };

    document.getElementById('productModal').addEventListener(
        'click',
        function (event) {
            if (event.target === this) {
                closeProductDetail();
            }
        }
    );

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeProductDetail();
        }
    });

    renderProducts();
})();
</script>

</body>
</html>
