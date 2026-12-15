<?php
/**
 * Prompt AI:
 * Buat halaman Pencarian SecondMove sesuai referensi visual pengguna:
 * kolom pencarian, riwayat pencarian, filter urutan/Fashion/Area Kampus,
 * toggle grid/list, kartu produk dengan favorit dan tombol Pesan Sekarang.
 * Data produk harus berasal dari database dan seluruh output di-escape.
 */

$pageTitle = $pageTitle ?? 'Pencarian Produk';
require __DIR__ . '/../../shared/header.php';

$keyword = (string) ($keyword ?? '');
$items = is_array($items ?? null) ? $items : [];
$sort = (string) ($sort ?? 'newest');
$fashionOnly = (bool) ($fashionOnly ?? false);
$areaOnly = (bool) ($areaOnly ?? false);

if (!function_exists('secondmoveSearchImageUrl')) {
    function secondmoveSearchImageUrl(?string $path): string
    {
        $path = trim((string) $path);

        if ($path === '') {
            return '';
        }

        if (filter_var($path, FILTER_VALIDATE_URL)) {
            $scheme = strtolower((string) parse_url($path, PHP_URL_SCHEME));
            return in_array($scheme, ['http', 'https'], true) ? $path : '';
        }

        $path = ltrim(str_replace('\\', '/', $path), '/');

        if (preg_match('~(^|/)\.\.(/|$)~', $path)) {
            return '';
        }

        $root = dirname(__DIR__, 3) . '/public/';

        if (strpos($path, 'public/') === 0) {
            $path = substr($path, 7);
        }

        if (strpos($path, 'uploads/') === 0) {
            $path = 'assets/' . $path;
        }

        $filePath = $root . str_replace('/', DIRECTORY_SEPARATOR, $path);

        return is_file($filePath) ? url($path) : '';
    }
}

$conditionLabels = [
    'new'      => 'Baru',
    'like_new' => 'Seperti Baru',
    'good'     => 'Normal',
    'fair'     => 'Jarang Pakai',
];
?>

<main class="sm-search-page">
    <section class="sm-search-panel">

        <!-- FORM PENCARIAN -->
        <form
            class="sm-search-form"
            action="<?= e(url('index.php')) ?>"
            method="GET"
            id="smSearchForm"
        >
            <input type="hidden" name="page" value="pencarian">

            <?php if ($fashionOnly): ?>
                <input type="hidden" name="fashion" value="1">
            <?php endif; ?>

            <?php if ($areaOnly): ?>
                <input type="hidden" name="area" value="1">
            <?php endif; ?>

            <label class="sm-search-input-wrap" for="smSearchInput">
                <span aria-hidden="true">⌕</span>

                <input
                    id="smSearchInput"
                    name="q"
                    type="search"
                    maxlength="100"
                    value="<?= e($keyword) ?>"
                    placeholder="Cari nama barang, kategori, atau lokasi..."
                    autocomplete="off"
                >

                <button
                    type="button"
                    class="sm-search-clear"
                    id="smSearchClear"
                    aria-label="Hapus kata pencarian"
                >×</button>
            </label>

            <button class="sm-search-submit" type="submit">
                ⌕ Cari
            </button>

            <a
                class="sm-search-cancel"
                href="<?= e(url('index.php?page=pencarian')) ?>"
            >Batal</a>
        </form>

        <!-- RIWAYAT PENCARIAN -->
        <section class="sm-recent-section" aria-labelledby="recentTitle">
            <div class="sm-recent-heading">
                <h2 id="recentTitle">
                    <span aria-hidden="true">◴</span>
                    Pencarian Terakhir
                </h2>

                <button
                    type="button"
                    id="smClearRecent"
                    class="sm-clear-recent"
                >Hapus Semua</button>
            </div>

            <div
                class="sm-recent-chips"
                id="smRecentChips"
                aria-live="polite"
            >
                <span class="sm-recent-empty">
                    Riwayat pencarian akan muncul di sini.
                </span>
            </div>
        </section>

        <!-- FILTER DAN SORTING -->
        <form
            class="sm-search-filters"
            action="<?= e(url('index.php')) ?>"
            method="GET"
            id="smFilterForm"
        >
            <input type="hidden" name="page" value="pencarian">
            <input type="hidden" name="q" value="<?= e($keyword) ?>">

            <button
                type="button"
                class="sm-filter-main"
                id="smToggleFilters"
            >☷ Filter</button>

            <label class="sm-filter-select-label">
                <span class="sr-only">Urutkan produk</span>
                <select
                    name="sort"
                    aria-label="Urutkan produk"
                    onchange="this.form.submit()"
                >
                    <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>
                        Urutkan: Terbaru
                    </option>
                    <option value="cheapest" <?= $sort === 'cheapest' ? 'selected' : '' ?>>
                        Urutkan: Termurah
                    </option>
                    <option value="expensive" <?= $sort === 'expensive' ? 'selected' : '' ?>>
                        Urutkan: Termahal
                    </option>
                </select>
            </label>

            <label class="sm-filter-select-label">
                <span class="sr-only">Kategori Fashion</span>
                <select
                    name="fashion"
                    aria-label="Filter Fashion"
                    onchange="this.form.submit()"
                >
                    <option value="0">Semua Kategori</option>
                    <option value="1" <?= $fashionOnly ? 'selected' : '' ?>>
                        Fashion
                    </option>
                </select>
            </label>

            <label class="sm-filter-select-label">
                <span class="sr-only">Lokasi produk</span>
                <select
                    name="area"
                    aria-label="Filter Area Kampus"
                    onchange="this.form.submit()"
                >
                    <option value="0">Semua Lokasi</option>
                    <option value="1" <?= $areaOnly ? 'selected' : '' ?>>
                        ⌖ Area Kampus
                    </option>
                </select>
            </label>

            <div class="sm-view-toggle" role="group" aria-label="Tampilan produk">
                <button
                    type="button"
                    class="active"
                    id="smGridView"
                    aria-label="Tampilan grid"
                    aria-pressed="true"
                >▦</button>

                <button
                    type="button"
                    id="smListView"
                    aria-label="Tampilan daftar"
                    aria-pressed="false"
                >▤</button>
            </div>

            <!-- FILTER RENTANG HARGA -->
            <div class="sm-filter-extra" id="smFilterExtra" hidden>
                <label>
                    Harga minimum
                    <input
                        type="number"
                        min="0"
                        step="1000"
                        id="smMinPrice"
                        placeholder="Rp 0"
                    >
                </label>

                <label>
                    Harga maksimum
                    <input
                        type="number"
                        min="0"
                        step="1000"
                        id="smMaxPrice"
                        placeholder="Tanpa batas"
                    >
                </label>

                <button type="button" id="smApplyPrice">
                    Terapkan harga
                </button>

                <button
                    type="button"
                    id="smResetPrice"
                    class="sm-reset-price"
                >Reset</button>

                <p class="sm-filter-error" id="smPriceError" role="alert"></p>
            </div>
        </form>

        <!-- JUMLAH HASIL -->
        <div class="sm-search-result-caption">
            <span>
                Menampilkan
                <strong><?= count($items) ?></strong>
                produk untuk kos &amp; pre-loved terverifikasi
            </span>

            <?php if ($keyword !== ''): ?>
                <span class="sm-query-label">
                    Kata kunci: “<?= e($keyword) ?>”
                </span>
            <?php endif; ?>
        </div>

        <?php if (!empty($flash)): ?>
            <div class="sm-search-alert">
                <?= e($flash['message'] ?? '') ?>
            </div>
        <?php endif; ?>

        <!-- DAFTAR PRODUK -->
        <?php if (!$items): ?>

            <div class="sm-search-empty">
                <div class="sm-empty-icon">⌕</div>
                <h2>Produk tidak ditemukan</h2>
                <p>Coba kata kunci lain atau ubah filter pencarian.</p>

                <a href="<?= e(url('index.php?page=pencarian')) ?>">
                    Tampilkan semua produk
                </a>
            </div>

        <?php else: ?>

            <div class="sm-search-product-grid" id="smSearchProductGrid">

                <?php foreach ($items as $item): ?>
                    <?php
                    $image = secondmoveSearchImageUrl($item['main_image'] ?? '');
                    $name = (string) ($item['product_name'] ?? 'Produk SecondMove');
                    $price = (float) ($item['price'] ?? 0);
                    $condition = $conditionLabels[$item['item_condition'] ?? ''] ?? 'Kondisi barang';
                    $location = trim((string) ($item['cod_location'] ?? ''));
                    $productId = (int) ($item['product_id'] ?? 0);

                    $detailUrl = url(
                        'index.php?page=product-detail&id=' . $productId
                    );
                    ?>

                    <article
                        class="sm-search-product-card"
                        data-price="<?= e((string) $price) ?>"
                    >
                        <a
                            href="<?= e($detailUrl) ?>"
                            class="sm-search-product-image"
                            aria-label="Lihat <?= e($name) ?>"
                        >
                            <?php if ($image !== ''): ?>
                                <img
                                    src="<?= e($image) ?>"
                                    alt="<?= e($name) ?>"
                                    loading="lazy"
                                >
                            <?php else: ?>
                                <span class="sm-search-no-image">
                                    Foto tidak tersedia
                                </span>
                            <?php endif; ?>

                            <span class="sm-search-condition">
                                <?= e($condition) ?>
                            </span>
                        </a>

                        <button
                            type="button"
                            class="sm-favorite-button"
                            aria-label="Tambahkan <?= e($name) ?> ke favorit"
                            aria-pressed="false"
                        >♡</button>

                        <div class="sm-search-product-body">
                            <a
                                href="<?= e($detailUrl) ?>"
                                class="sm-search-product-name"
                                title="<?= e($name) ?>"
                            >
                                <?= e($name) ?>
                            </a>

                            <div class="sm-search-price-line">
                                <strong>
                                    Rp <?= number_format($price, 0, ',', '.') ?>
                                </strong>
                            </div>

                            <p class="sm-search-location">
                                ⌖ <?= e(
                                    $location !== ''
                                        ? $location
                                        : 'Lokasi COD disepakati'
                                ) ?>
                            </p>

                            <a class="sm-order-now" href="<?= e($detailUrl) ?>">
                                ♧ Pesan Sekarang
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>

            </div>
        <?php endif; ?>

        <!-- FOOTER -->
        <footer class="sm-search-footer">
            <span>♧ Transaksi Terproteksi &amp; COD Aman Kampus</span>
            <span><b>●</b> 100% Bebas Biaya Admin Penjual</span>
        </footer>

    </section>
</main>

<script>
/**
 * Prompt AI:
 * Buat interaksi riwayat pencarian, filter harga, favorit visual,
 * serta mode tampilan grid/list untuk halaman Pencarian SecondMove.
 */
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('smSearchInput');
    const searchForm = document.getElementById('smSearchForm');
    const clearInput = document.getElementById('smSearchClear');
    const recentContainer = document.getElementById('smRecentChips');
    const clearRecent = document.getElementById('smClearRecent');

    const grid = document.getElementById('smSearchProductGrid');
    const gridButton = document.getElementById('smGridView');
    const listButton = document.getElementById('smListView');

    const filterButton = document.getElementById('smToggleFilters');
    const filterExtra = document.getElementById('smFilterExtra');

    const minPrice = document.getElementById('smMinPrice');
    const maxPrice = document.getElementById('smMaxPrice');
    const priceError = document.getElementById('smPriceError');

    const RECENT_KEY = 'secondmove_recent_searches_v1';

    function getRecent() {
        try {
            const value = JSON.parse(localStorage.getItem(RECENT_KEY) || '[]');

            return Array.isArray(value)
                ? value
                    .filter(value => typeof value === 'string')
                    .slice(0, 6)
                : [];
        } catch (error) {
            return [];
        }
    }

    function saveRecent(values) {
        try {
            localStorage.setItem(
                RECENT_KEY,
                JSON.stringify(values.slice(0, 6))
            );
        } catch (error) {
            // Browser dapat menolak localStorage; pencarian tetap berjalan.
        }
    }

    function renderRecent() {
        if (!recentContainer) return;

        const values = getRecent();
        recentContainer.replaceChildren();

        if (values.length === 0) {
            const empty = document.createElement('span');
            empty.className = 'sm-recent-empty';
            empty.textContent = 'Riwayat pencarian akan muncul di sini.';
            recentContainer.append(empty);
            return;
        }

        values.forEach(value => {
            const chip = document.createElement('span');
            chip.className = 'sm-recent-chip';

            const open = document.createElement('button');
            open.type = 'button';
            open.textContent = value;

            open.addEventListener('click', function () {
                input.value = value;
                searchForm.requestSubmit();
            });

            const remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'sm-recent-remove';
            remove.textContent = '×';
            remove.setAttribute('aria-label', 'Hapus ' + value);

            remove.addEventListener('click', function () {
                saveRecent(
                    getRecent().filter(item => item !== value)
                );
                renderRecent();
            });

            chip.append(open, remove);
            recentContainer.append(chip);
        });
    }

    if (searchForm && input) {
        searchForm.addEventListener('submit', function () {
            const value = input.value.trim();

            if (!value) return;

            const next = [
                value,
                ...getRecent().filter(
                    item => item.toLowerCase() !== value.toLowerCase()
                )
            ];

            saveRecent(next);
        });
    }

    if (clearInput && input) {
        clearInput.addEventListener('click', function () {
            input.value = '';
            input.focus();
        });
    }

    if (clearRecent) {
        clearRecent.addEventListener('click', function () {
            saveRecent([]);
            renderRecent();
        });
    }

    renderRecent();

    // Ubah tampilan grid/list.
    if (grid && gridButton && listButton) {
        gridButton.addEventListener('click', function () {
            grid.classList.remove('is-list');
            gridButton.classList.add('active');
            listButton.classList.remove('active');

            gridButton.setAttribute('aria-pressed', 'true');
            listButton.setAttribute('aria-pressed', 'false');
        });

        listButton.addEventListener('click', function () {
            grid.classList.add('is-list');
            listButton.classList.add('active');
            gridButton.classList.remove('active');

            listButton.setAttribute('aria-pressed', 'true');
            gridButton.setAttribute('aria-pressed', 'false');
        });
    }

    // Favorit visual di browser.
    document.querySelectorAll('.sm-favorite-button').forEach(button => {
        button.addEventListener('click', function () {
            const active = button.getAttribute('aria-pressed') === 'true';

            button.setAttribute('aria-pressed', active ? 'false' : 'true');
            button.textContent = active ? '♡' : '♥';
        });
    });

    // Buka/tutup filter harga.
    if (filterButton && filterExtra) {
        filterButton.addEventListener('click', function () {
            filterExtra.hidden = !filterExtra.hidden;
        });
    }

    // Terapkan filter harga pada produk yang sudah dimuat.
    const applyPrice = document.getElementById('smApplyPrice');

    if (applyPrice) {
        applyPrice.addEventListener('click', function () {
            const min = minPrice.value === '' ? 0 : Number(minPrice.value);
            const max = maxPrice.value === '' ? Infinity : Number(maxPrice.value);

            if (
                !Number.isFinite(min) ||
                min < 0 ||
                max < min
            ) {
                priceError.textContent =
                    'Rentang harga tidak valid. Periksa harga minimum dan maksimum.';
                return;
            }

            priceError.textContent = '';

            document.querySelectorAll('.sm-search-product-card').forEach(card => {
                const price = Number(card.dataset.price || 0);
                card.hidden = price < min || price > max;
            });
        });
    }

    // Reset filter harga.
    const resetPrice = document.getElementById('smResetPrice');

    if (resetPrice) {
        resetPrice.addEventListener('click', function () {
            minPrice.value = '';
            maxPrice.value = '';
            priceError.textContent = '';

            document.querySelectorAll('.sm-search-product-card').forEach(card => {
                card.hidden = false;
            });
        });
    }
});
</script>

<?php require __DIR__ . '/../../shared/footer.php'; ?>