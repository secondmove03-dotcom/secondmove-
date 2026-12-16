
<?php
/**
 * Prompt AI:
 * Perbaiki tampilan form Tambah Barang Bekas SecondMove
 * agar sesuai referensi Figma. Tambahkan pilihan ukuran Fashion
 * tepat di bawah kategori. Pertahankan fitur upload foto,
 * kategori database, deskripsi, harga, kondisi, COD, dan CSRF.
 */

$pageTitle = $formTitle ?? 'Tambah Barang Bekas';

$product = is_array($product ?? null) ? $product : [];
$categories = is_array($categories ?? null) ? $categories : [];
$existingImages = is_array($product['images'] ?? null)
    ? $product['images']
    : [];

$isEdit = isset($isEdit)
    ? (bool) $isEdit
    : (($formTitle ?? '') === 'Edit Produk');

$currentCategory = (int) ($product['category_id'] ?? 0);
$currentCondition = $product['item_condition'] ?? 'good';

/*
 * Mapping kategori database ke tampilan SecondMove.
 */
$categoryDisplayMap = [
    'pakaian' => [
        'label' => 'Fashion / Sepatu',
        'icon' => '♟',
        'order' => 1,
        'key' => 'fashion',
    ],
    'perlengkapan kuliah' => [
        'label' => 'Perabotan Kos',
        'icon' => '▧',
        'order' => 2,
        'key' => 'perabotan',
    ],
    'elektronik' => [
        'label' => 'Elektronik',
        'icon' => '▣',
        'order' => 3,
        'key' => 'elektronik',
    ],
    'buku' => [
        'label' => 'Buku / ATK',
        'icon' => '▤',
        'order' => 4,
        'key' => 'buku',
    ],
    'aksesori' => [
        'label' => 'Lainnya',
        'icon' => '＋',
        'order' => 5,
        'key' => 'lainnya',
    ],
];

$displayCategories = [];

foreach ($categories as $category) {
    $originalName = trim(
        (string) ($category['category_name'] ?? '')
    );

    $key = strtolower($originalName);

    if (!isset($categoryDisplayMap[$key])) {
        continue;
    }

    $displayCategories[] = [
        'category_id' => (int) $category['category_id'],
        'original_name' => $originalName,
        'label' => $categoryDisplayMap[$key]['label'],
        'icon' => $categoryDisplayMap[$key]['icon'],
        'order' => $categoryDisplayMap[$key]['order'],
        'key' => $categoryDisplayMap[$key]['key'],
    ];
}

usort(
    $displayCategories,
    static fn($a, $b) => $a['order'] <=> $b['order']
);

/*
 * Default kategori Fashion saat tambah barang baru.
 * Saat edit, kategori produk sebelumnya tetap dipertahankan.
 */
if ($currentCategory === 0 && !$isEdit) {
    foreach ($displayCategories as $category) {
        if ($category['key'] === 'fashion') {
            $currentCategory = $category['category_id'];
            break;
        }
    }
}

$selectedCategoryKey = '';

foreach ($displayCategories as $category) {
    if ($category['category_id'] === $currentCategory) {
        $selectedCategoryKey = $category['key'];
        break;
    }
}

$conditions = [
    'good' => [
        'title' => 'Sangat Baik',
        'score' => '9.0/10',
        'description' => 'Seperti baru, pemakaian minim.',
    ],
    'like_new' => [
        'title' => 'Mulus',
        'score' => '8.5/10',
        'description' => 'Terawat dan berfungsi normal.',
    ],
    'fair' => [
        'title' => 'Ada Minus',
        'score' => '7.0/10',
        'description' => 'Perlu cuci ulang/kancing lepas.',
    ],
    'new' => [
        'title' => 'Baru',
        'score' => '10/10',
        'description' => 'Belum pernah digunakan.',
    ],
];

require __DIR__ . '/../../shared/header.php';
?>

<style>
/* ==========================================
   SECONDMOVE PRODUCT FORM
========================================== */

.sm-product-form-page,
.sm-product-form-page * {
    box-sizing: border-box;
}

.sm-product-form-page {
    width: min(1152px, calc(100% - 84px));
    margin: 25px auto;
    padding: 24px;
    border: 1px solid #f0e1dd;
    border-radius: 22px;
    background: #fff;
    box-shadow: 0 10px 30px rgba(90, 45, 35, .06);
    color: #302724;
}

/* HEADER */

.sm-form-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 15px;
    padding-bottom: 16px;
    margin-bottom: 17px;
    border-bottom: 1px solid #f0e6e2;
}

.sm-form-header h1 {
    margin: 0;
    font-size: 20px;
    font-weight: 800;
}

.sm-form-header p {
    margin: 5px 0 0;
    color: #927b73;
    font-size: 11px;
}

.sm-form-header p span {
    color: #c74630;
}

.sm-guarantee {
    padding: 7px 12px;
    border-radius: 20px;
    background: #f7f4f3;
    color: #62534e;
    font-size: 10px;
    font-weight: 750;
    white-space: nowrap;
}

/* MAIN GRID */

.sm-form-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.02fr) minmax(0, 1fr);
    gap: 20px;
}

.sm-form-column {
    min-width: 0;
}

.sm-form-title {
    margin: 0 0 11px;
    font-size: 13px;
    font-weight: 750;
}

.sm-form-title small {
    color: #c74630;
    font-size: 10px;
}

/* FOTO */

.sm-photo-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 9px;
}

.sm-photo-tile {
    position: relative;
    height: 102px;
    overflow: hidden;
    border: 1px solid #eee4e0;
    border-radius: 13px;
    background: #f7f3f2;
}

.sm-photo-tile img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.sm-photo-add {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 4px;
    color: #c74630;
    font-size: 10px;
    font-weight: 750;
    cursor: pointer;
}

.sm-photo-add strong {
    font-size: 21px;
}

.sm-photo-add small {
    color: #987e76;
    font-size: 9px;
    font-weight: 400;
}

.sm-photo-add[hidden] {
    display: none !important;
}

.sm-photo-label {
    position: absolute;
    top: 6px;
    left: 6px;
    padding: 4px 7px;
    border-radius: 6px;
    background: #c74630;
    color: white;
    font-size: 8px;
}

.sm-photo-remove {
    position: absolute;
    top: 5px;
    right: 5px;
    width: 21px;
    height: 21px;
    border: 0;
    border-radius: 50%;
    background: #fff;
    color: #51413b;
    font-size: 15px;
    cursor: pointer;
}

.sm-photo-caption {
    position: absolute;
    right: 0;
    bottom: 0;
    left: 0;
    padding: 4px 6px;
    background: rgba(30, 25, 23, .58);
    color: #fff;
    font-size: 8px;
}

.sm-photo-meta {
    display: flex;
    justify-content: space-between;
    gap: 8px;
    margin: 8px 0 12px;
    color: #927c74;
    font-size: 10px;
}

.sm-photo-tip {
    padding: 10px 12px;
    margin: 0 0 17px;
    border-radius: 12px;
    background: #fff1ee;
    color: #775e56;
    font-size: 10px;
    line-height: 1.5;
}

.sm-photo-tip strong {
    color: #c74630;
}

/* KATEGORI */

.sm-category-list {
    display: flex;
    flex-wrap: wrap;
    gap: 7px;
    margin-bottom: 12px;
}

.sm-category-option,
.sm-size-option,
.sm-condition-option {
    position: relative;
}

.sm-category-option input,
.sm-size-option input,
.sm-condition-option input {
    position: absolute;
    opacity: 0;
    pointer-events: none;
}

.sm-category-option span {
    display: inline-flex;
    min-height: 30px;
    align-items: center;
    justify-content: center;
    gap: 5px;
    padding: 0 11px;
    border: 1px solid #eee2de;
    border-radius: 20px;
    background: #f8f4f3;
    color: #65534d;
    font-size: 10px;
    font-weight: 650;
    cursor: pointer;
    transition: .2s;
}

.sm-category-option input:checked + span {
    border-color: #c74630;
    background: #c74630;
    color: #fff;
}

.sm-category-option input:focus-visible + span {
    outline: 3px solid #f2bdb2;
    outline-offset: 2px;
}

/* ==========================================
   UKURAN / SIZE - FASHION & SEPATU
========================================== */

.sm-size-panel {
    display: none;
    width: 100%;
    padding: 13px;
    margin: 0 0 16px;
    border: 1px solid #f0e7e3;
    border-radius: 15px;
    background: #f8f5f4;
}

.sm-size-panel.is-visible {
    display: block;
}

.sm-size-heading {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 5px;
}

.sm-size-heading strong {
    font-size: 17px;
    font-weight: 750;
    color: #292323;
}

.sm-size-heading small {
    color: #806f69;
    font-size: 11px;
}

.sm-size-info {
    color: #927c74;
    font-size: 15px;
}

.sm-size-description {
    margin: 5px 0 12px;
    color: #806f69;
    font-size: 12px;
    line-height: 1.5;
}

.sm-size-options {
    display: flex;
    flex-wrap: wrap;
    gap: 9px;
}

.sm-size-option span {
    display: flex;
    width: 43px;
    height: 43px;
    align-items: center;
    justify-content: center;
    border: 1px solid transparent;
    border-radius: 15px;
    background: #fff;
    color: #292323;
    font-size: 16px;
    font-weight: 500;
    cursor: pointer;
    transition: .2s;
}

.sm-size-option input:checked + span {
    border-color: #ce4931;
    background: #ce4931;
    color: #fff;
}

.sm-size-option input:focus-visible + span {
    outline: 3px solid #f2bdb2;
    outline-offset: 2px;
}

.sm-size-detail {
    display: block;
    width: 100%;
    height: 44px;
    padding: 0 13px;
    margin-top: 12px;
    border: 1px solid #eee5e1;
    border-radius: 13px;
    background: #fff;
    color: #292323;
    font-family: inherit;
    font-size: 14px;
    outline: none;
}

.sm-size-detail:focus {
    border-color: #ce4931;
    box-shadow: 0 0 0 3px #fceae6;
}

/* KONDISI */

.sm-condition-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 9px;
}

.sm-condition-heading h2 {
    margin: 0;
    font-size: 13px;
    font-weight: 750;
}

.sm-condition-heading small {
    color: #927c74;
    font-size: 9px;
}

.sm-condition-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 8px;
}

.sm-condition-card {
    display: block;
    min-height: 76px;
    padding: 8px;
    border: 1px solid #eee5e1;
    border-radius: 12px;
    background: #f8f6f5;
    cursor: pointer;
}

.sm-condition-option input:checked + .sm-condition-card {
    border-color: #eab9ad;
    background: #fff0ec;
    box-shadow: inset 0 0 0 1px #f6d9d1;
}

.sm-condition-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 3px;
    margin-bottom: 8px;
    font-size: 9px;
    font-weight: 750;
}

.sm-condition-score {
    padding: 3px 5px;
    border-radius: 9px;
    background: #eee8e5;
    font-size: 8px;
}

.sm-condition-option input:checked + .sm-condition-card .sm-condition-score {
    background: #c74630;
    color: #fff;
}

.sm-condition-card p {
    margin: 0;
    color: #8d7971;
    font-size: 8px;
    line-height: 1.4;
}

/* INPUT */

.sm-product-field {
    display: block;
    margin-bottom: 10px;
    color: #51433e;
    font-size: 10px;
    font-weight: 700;
}

.sm-product-field > span:first-child {
    display: block;
    margin-bottom: 6px;
}

.sm-required {
    color: #c74630;
}

.sm-product-input,
.sm-product-select,
.sm-product-textarea {
    display: block;
    width: 100%;
    min-height: 35px;
    padding: 8px 10px;
    border: 1px solid #eee5e1;
    border-radius: 10px;
    outline: none;
    background: #f8f6f5;
    color: #392f2b;
    font-family: inherit;
    font-size: 10px;
}

.sm-product-input:focus,
.sm-product-select:focus,
.sm-product-textarea:focus {
    border-color: #d56a56;
    box-shadow: 0 0 0 3px #fceae6;
}

.sm-two-fields {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 11px;
}

.sm-price-wrap {
    position: relative;
    display: block;
}

.sm-price-prefix {
    position: absolute;
    top: 50%;
    left: 11px;
    transform: translateY(-50%);
    color: #c74630;
    font-size: 12px;
    font-weight: 800;
}

.sm-price-wrap input {
    padding-left: 36px;
    font-weight: 750;
}

.sm-product-textarea {
    min-height: 62px;
    resize: vertical;
    line-height: 1.5;
}

/* COD */

.sm-cod-box {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 5px 9px;
    border: 1px solid #eee5e1;
    border-radius: 11px;
    background: #f8f6f5;
}

.sm-cod-icon {
    color: #c74630;
    font-size: 18px;
}

.sm-cod-box input {
    min-width: 0;
    flex: 1;
    border: 0;
    background: transparent;
    box-shadow: none;
}

.sm-cod-tag {
    padding: 5px 9px;
    border-radius: 15px;
    background: #ffe2da;
    color: #c74630;
    font-size: 9px;
    font-weight: 750;
}

/* ERRORS */

.sm-form-errors {
    padding: 12px 15px;
    margin-bottom: 16px;
    border: 1px solid #f0c7bf;
    border-radius: 10px;
    background: #fff2ef;
    color: #a53b29;
    font-size: 11px;
}

.sm-form-errors ul {
    padding-left: 18px;
    margin: 6px 0 0;
}

/* BUTTON */

.sm-submit-product {
    display: flex;
    width: 100%;
    min-height: 36px;
    align-items: center;
    justify-content: center;
    gap: 8px;
    margin-top: 10px;
    border: 0;
    border-radius: 11px;
    background: #c74630;
    color: #fff;
    font-size: 11px;
    font-weight: 800;
    cursor: pointer;
    box-shadow: 0 5px 13px rgba(199,70,48,.2);
}

.sm-submit-product:hover {
    background: #b83b27;
}

.sm-submit-product:disabled {
    opacity: .7;
    cursor: wait;
}

/* FOOTER */

.sm-product-footer {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding-top: 13px;
    margin-top: 19px;
    border-top: 1px solid #f0e6e2;
    color: #8d7972;
    font-size: 9px;
}

.sm-product-footer span:last-child {
    color: #168da0;
}

/* RESPONSIVE */

@media (max-width: 800px) {
    .sm-product-form-page {
        width: calc(100% - 40px);
        padding: 21px;
    }

    .sm-form-grid {
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        gap: 17px;
    }
}

@media (max-width: 600px) {
    .sm-product-form-page {
        width: calc(100% - 18px);
        padding: 17px 13px;
        border-radius: 15px;
    }

    .sm-form-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .sm-photo-tile {
        height: 110px;
    }
}

@media (max-width: 420px) {
    .sm-two-fields {
        grid-template-columns: 1fr;
        gap: 0;
    }

    .sm-condition-grid {
        grid-template-columns: 1fr;
    }

    .sm-product-footer {
        flex-direction: column;
    }

    .sm-size-heading strong {
        font-size: 15px;
    }

    .sm-size-description {
        font-size: 11px;
    }
}
</style>

<main class="sm-product-form-page">

    <!-- HEADER -->
    <header class="sm-form-header">
        <div>
            <h1>
                <?= e($formTitle) ?>
                <span style="color:#c74630">◩</span>
            </h1>

            <p>
                Jual Cepat Anak Kos
                <span>• Kurangi Sampah</span>
            </p>
        </div>

        <span class="sm-guarantee">🛡 GARANSI COD</span>
    </header>

    <!-- ERROR -->
    <?php if (!empty($errors)): ?>
        <div class="sm-form-errors" role="alert">
            <strong>Periksa kembali formulir:</strong>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form
        id="smProductForm"
        method="POST"
        enctype="multipart/form-data"
        novalidate
    >

        <input
            type="hidden"
            name="_token"
            value="<?= e(csrf_token()) ?>"
        >

        <div class="sm-form-grid">

            <!-- ==================================
                 KOLOM KIRI
            =================================== -->
            <section class="sm-form-column">

                <!-- FOTO BARANG -->
                <h2 class="sm-form-title">
                    Foto Barang (Maks. 5) <small>*</small>
                </h2>

                <div class="sm-photo-grid" id="smPhotoGrid">

                    <?php foreach (array_slice($existingImages, 0, 5) as $index => $image): ?>

                        <?php
                        $imagePath = $image['image_path']
                            ?? $image['path']
                            ?? '';
                        ?>

                        <div class="sm-photo-tile">

                            <img
                                src="<?= e(url($imagePath)) ?>"
                                alt="Foto barang"
                            >

                            <?php if ($index === 0): ?>
                                <span class="sm-photo-label">★ Utama</span>
                            <?php endif; ?>

                            <span class="sm-photo-caption">
                                Foto produk
                            </span>

                        </div>

                    <?php endforeach; ?>

                    <label
                        class="sm-photo-tile sm-photo-add"
                        id="smAddPhotoTile"
                        for="smPhotos"
                    >
                        <strong>◎</strong>
                        + Foto
                        <small>Rasio 1:1</small>
                    </label>

                </div>

                <div class="sm-photo-meta">
                    <span id="smPhotoCount">
                        <?= count($existingImages) ?>/5 Terunggah
                    </span>

                    <span>JPG, PNG, WEBP • Maks. 2 MB/foto</span>
                </div>

                <input
                    type="file"
                    id="smPhotos"
                    name="photos[]"
                    class="sm-upload-input"
                    accept="image/jpeg,image/png,image/webp"
                    multiple
                    style="position:absolute;width:1px;height:1px;clip:rect(0,0,0,0);overflow:hidden"
                >

                <p class="sm-photo-tip">
                    <strong>☼ Tips:</strong>
                    Foto dengan pencahayaan dari jendela/sinar matahari
                    membantu barang terlihat lebih menarik dan cepat laku!
                </p>

                <!-- PILIH KATEGORI -->
                <h2 class="sm-form-title">
                    Pilih Kategori Barang
                    <small>(Wajib diisi)</small>
                </h2>

                <div class="sm-category-list">

                    <?php foreach ($displayCategories as $category): ?>

                        <label class="sm-category-option">

                            <input
                                type="radio"
                                name="category_id"
                                value="<?= (int) $category['category_id'] ?>"
                                data-category-key="<?= e($category['key']) ?>"
                                <?= $currentCategory === $category['category_id'] ? 'checked' : '' ?>
                                required
                            >

                            <span>
                                <?= e($category['icon']) ?>
                                <?= e($category['label']) ?>
                            </span>

                        </label>

                    <?php endforeach; ?>

                </div>

                <!-- ==================================
                     UKURAN / SIZE
                     TEPAT DI BAWAH KATEGORI
                =================================== -->

                <div
                    class="sm-size-panel <?= $selectedCategoryKey === 'fashion' ? 'is-visible' : '' ?>"
                    id="smSizePanel"
                >

                    <div class="sm-size-heading">

                        <strong>Ukuran / Size</strong>

                        <small>(Khusus Fashion &amp; Sepatu)</small>

                        <span class="sm-size-info">ⓘ</span>

                    </div>

                    <p class="sm-size-description">
                        Pilih ukuran cepat atau tuliskan rincian
                        lingkar dada/panjang celana.
                    </p>

                    <div class="sm-size-options">

                        <?php foreach (['S', 'M', 'L', 'XL', '2L', '3L'] as $size): ?>

                            <label class="sm-size-option">

                                <input
                                    type="radio"
                                    name="size_choice"
                                    value="<?= e($size) ?>"
                                    <?= ($product['size_choice'] ?? '') === $size ? 'checked' : '' ?>
                                >

                                <span><?= e($size) ?></span>

                            </label>

                        <?php endforeach; ?>

                    </div>

                    <input
                        type="text"
                        name="size_detail"
                        id="smSizeDetail"
                        class="sm-size-detail"
                        maxlength="150"
                        value="<?= e($product['size_detail'] ?? '') ?>"
                        placeholder="L (Lebar Dada 54 cm, Panjang 71 cm)"
                    >

                </div>

                <!-- KONDISI BARANG -->
                <div class="sm-condition-heading">

                    <h2>Kondisi Barang Bekas</h2>

                    <small>Jujur &amp; Transparan</small>

                </div>

                <div class="sm-condition-grid">

                    <?php foreach ($conditions as $value => $condition): ?>

                        <label class="sm-condition-option">

                            <input
                                type="radio"
                                name="item_condition"
                                value="<?= e($value) ?>"
                                <?= $currentCondition === $value ? 'checked' : '' ?>
                                required
                            >

                            <span class="sm-condition-card">

                                <span class="sm-condition-head">

                                    <span>
                                        <?= e($condition['title']) ?>
                                    </span>

                                    <span class="sm-condition-score">
                                        <?= e($condition['score']) ?>
                                    </span>

                                </span>

                                <p>
                                    <?= e($condition['description']) ?>
                                </p>

                            </span>

                        </label>

                    <?php endforeach; ?>

                </div>

            </section>

            <!-- ==================================
                 KOLOM KANAN
            =================================== -->
            <section class="sm-form-column">

                <h2 class="sm-form-title">
                    Detail Informasi Barang
                </h2>

                <!-- NAMA BARANG -->
                <label class="sm-product-field">

                    <span>
                        Nama / Judul Barang
                        <b class="sm-required">*</b>
                    </span>

                    <input
                        type="text"
                        name="product_name"
                        class="sm-product-input"
                        maxlength="150"
                        required
                        value="<?= e($product['product_name'] ?? '') ?>"
                        placeholder="Contoh: Kemeja Flanel Uniqlo Tartan Merah Original"
                    >

                </label>

                <!-- LAMA PEMAKAIAN DAN HARGA -->
                <div class="sm-two-fields">

                    <label class="sm-product-field">

                        <span>Lama Pemakaian</span>

                        <select
                            class="sm-product-select"
                            id="smUsagePeriod"
                        >
                            <option value="">Pilih lama pemakaian</option>
                            <option>Belum pernah dipakai</option>
                            <option>Kurang dari 1 bulan</option>
                            <option>1-3 bulan</option>
                            <option>3-6 bulan</option>
                            <option>Lebih dari 6 bulan</option>
                        </select>

                    </label>

                    <label class="sm-product-field">

                        <span>
                            Harga Jual
                            <b class="sm-required">*</b>
                        </span>

                        <span class="sm-price-wrap">

                            <span class="sm-price-prefix">Rp</span>

                            <input
                                type="number"
                                name="price"
                                class="sm-product-input"
                                min="1"
                                step="1"
                                required
                                value="<?= e($product['price'] ?? '') ?>"
                                placeholder="75000"
                            >

                        </span>

                    </label>

                </div>

                <!-- DESKRIPSI -->
                <label class="sm-product-field">

                    <span>Deskripsi &amp; Alasan Dijual</span>

                    <textarea
                        name="description"
                        id="smDescription"
                        class="sm-product-textarea"
                        rows="5"
                        maxlength="5000"
                        placeholder="Jelaskan kondisi, lama pemakaian, kelengkapan, dan kekurangan barang."
                    ><?= e($product['description'] ?? '') ?></textarea>

                </label>

                <!-- LOKASI COD -->
                <label class="sm-product-field">

                    <span>
                        ⌖ Alamat / Lokasi Kos (Untuk COD)
                        <b class="sm-required">*</b>
                    </span>

                    <span class="sm-cod-box">

                        <span class="sm-cod-icon">⌖</span>

                        <input
                            type="text"
                            name="cod_location"
                            class="sm-product-input"
                            maxlength="255"
                            required
                            value="<?= e($product['cod_location'] ?? '') ?>"
                            placeholder="Contoh: Kos Griya Sigura-gura, Lowokwaru"
                        >

                        <span class="sm-cod-tag">COD</span>

                    </span>

                </label>

                <!-- STATUS PRODUK SAAT EDIT -->
                <?php if ($isEdit): ?>

                    <label class="sm-product-field">

                        <span>Status Produk</span>

                        <select
                            name="product_status"
                            class="sm-product-select"
                        >

                            <option
                                value="available"
                                <?= ($product['product_status'] ?? '') === 'available' ? 'selected' : '' ?>
                            >
                                Aktif / Tersedia
                            </option>

                            <option
                                value="sold"
                                <?= ($product['product_status'] ?? '') === 'sold' ? 'selected' : '' ?>
                            >
                                Terjual
                            </option>

                            <option
                                value="hidden"
                                <?= ($product['product_status'] ?? '') === 'hidden' ? 'selected' : '' ?>
                            >
                                Sembunyikan
                            </option>

                        </select>

                    </label>

                <?php endif; ?>

                <!-- TOMBOL UPLOAD -->
                <button
                    type="submit"
                    class="sm-submit-product"
                    id="smSubmitProduct"
                >
                    ♧
                    <?= $isEdit
                        ? 'Simpan Perubahan Barang'
                        : 'Upload Barang Sekarang' ?>
                </button>

            </section>

        </div>

    </form>

    <!-- FOOTER -->
    <footer class="sm-product-footer">

        <span>
            ♧ Transaksi Terproteksi &amp; COD Aman Kampus
        </span>

        <span>
            ● 100% Bebas Biaya Admin Penjual
        </span>

    </footer>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('smProductForm');

    const categoryInputs = document.querySelectorAll(
        'input[name="category_id"]'
    );

    const sizePanel = document.getElementById('smSizePanel');
    const sizeDetail = document.getElementById('smSizeDetail');

    const photoInput = document.getElementById('smPhotos');
    const photoGrid = document.getElementById('smPhotoGrid');
    const addPhotoTile = document.getElementById('smAddPhotoTile');
    const photoCount = document.getElementById('smPhotoCount');

    const submitButton = document.getElementById('smSubmitProduct');
    const description = document.getElementById('smDescription');
    const usagePeriod = document.getElementById('smUsagePeriod');

    const existingCount = <?= min(count($existingImages), 5) ?>;

    let selectedFiles = [];
    let previewUrls = [];

    /*
     * PANEL UKURAN
     *
     * Fashion / Sepatu = tampil.
     * Kategori lainnya = disembunyikan.
     */
    function updateSizePanel() {

        const selected = document.querySelector(
            'input[name="category_id"]:checked'
        );

        const isFashion = selected &&
            selected.dataset.categoryKey === 'fashion';

        sizePanel.classList.toggle(
            'is-visible',
            Boolean(isFashion)
        );

        if (!isFashion) {

            document.querySelectorAll(
                'input[name="size_choice"]'
            ).forEach(input => {
                input.checked = false;
            });

            sizeDetail.value = '';
        }
    }

    categoryInputs.forEach(input => {
        input.addEventListener('change', updateSizePanel);
    });

    updateSizePanel();

    /*
     * UPLOAD FOTO
     */
    function syncFiles() {

        const transfer = new DataTransfer();

        selectedFiles.forEach(file => {
            transfer.items.add(file);
        });

        photoInput.files = transfer.files;
    }

    function renderPhotos() {

        photoGrid.querySelectorAll(
            '[data-new-photo="1"]'
        ).forEach(element => element.remove());

        previewUrls.forEach(url => {
            URL.revokeObjectURL(url);
        });

        previewUrls = [];

        selectedFiles.forEach((file, index) => {

            const tile = document.createElement('div');

            tile.className = 'sm-photo-tile';
            tile.dataset.newPhoto = '1';

            const image = document.createElement('img');

            const previewUrl = URL.createObjectURL(file);

            previewUrls.push(previewUrl);

            image.src = previewUrl;
            image.alt = 'Foto barang ' + (index + 1);

            tile.appendChild(image);

            if (index === 0 && existingCount === 0) {

                const badge = document.createElement('span');

                badge.className = 'sm-photo-label';
                badge.textContent = '★ Utama';

                tile.appendChild(badge);
            }

            const removeButton = document.createElement('button');

            removeButton.type = 'button';
            removeButton.className = 'sm-photo-remove';
            removeButton.textContent = '×';

            removeButton.setAttribute(
                'aria-label',
                'Hapus foto'
            );

            removeButton.addEventListener('click', function () {

                selectedFiles.splice(index, 1);

                syncFiles();
                renderPhotos();

            });

            tile.appendChild(removeButton);

            photoGrid.insertBefore(tile, addPhotoTile);

        });

        const total = existingCount + selectedFiles.length;

        photoCount.textContent = total + '/5 Terunggah';

        addPhotoTile.hidden = total >= 5;
    }

    photoInput.addEventListener('change', function () {

        const files = Array.from(photoInput.files || []);

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        const errors = [];

        files.forEach(file => {

            if (!allowedTypes.includes(file.type)) {
                errors.push(
                    file.name + ': format tidak didukung.'
                );
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                errors.push(
                    file.name + ': ukuran maksimal 2 MB.'
                );
                return;
            }

            if (existingCount + selectedFiles.length >= 5) {
                errors.push('Maksimal lima foto.');
                return;
            }

            selectedFiles.push(file);

        });

        syncFiles();
        renderPhotos();

        if (errors.length) {
            alert(errors.join('\n'));
        }

    });

    /*
     * VALIDASI FORM
     */
    form.addEventListener('submit', function (event) {

        const selectedCategory = document.querySelector(
            'input[name="category_id"]:checked'
        );

        const selectedCondition = document.querySelector(
            'input[name="item_condition"]:checked'
        );

        const name = form.querySelector(
            '[name="product_name"]'
        ).value.trim();

        const price = Number(
            form.querySelector('[name="price"]').value
        );

        const location = form.querySelector(
            '[name="cod_location"]'
        ).value.trim();

        const totalPhotos = existingCount + selectedFiles.length;

        if (!selectedCategory || !selectedCondition) {

            event.preventDefault();

            alert('Pilih kategori dan kondisi barang.');

            return;
        }

        if (!name || name.length > 150) {

            event.preventDefault();

            alert(
                'Nama barang wajib diisi maksimal 150 karakter.'
            );

            return;
        }

        if (!Number.isFinite(price) || price <= 0) {

            event.preventDefault();

            alert('Masukkan harga barang yang valid.');

            return;
        }

        if (!location || location.length > 255) {

            event.preventDefault();

            alert(
                'Alamat COD wajib diisi maksimal 255 karakter.'
            );

            return;
        }

        if (totalPhotos < 1 || totalPhotos > 5) {

            event.preventDefault();

            alert(
                'Unggah minimal satu dan maksimal lima foto.'
            );

            return;
        }

        /*
         * Kategori Fashion wajib memilih ukuran.
         */
        if (selectedCategory.dataset.categoryKey === 'fashion') {

            const selectedSize = document.querySelector(
                'input[name="size_choice"]:checked'
            );

            if (!selectedSize) {

                event.preventDefault();

                alert('Pilih ukuran barang terlebih dahulu.');

                return;
            }

            if (sizeDetail.value.trim().length > 150) {

                event.preventDefault();

                alert(
                    'Rincian ukuran maksimal 150 karakter.'
                );

                return;
            }
        }

        /*
         * Lama pemakaian tetap dimasukkan ke deskripsi
         * mengikuti mekanisme formulir sebelumnya.
         */
        if (usagePeriod.value) {

            const original = description.value.trim();

            if (!original.includes('Lama pemakaian:')) {

                description.value = [
                    original,
                    'Lama pemakaian: ' + usagePeriod.value
                ].filter(Boolean).join('\n\n');
            }
        }

        submitButton.disabled = true;

        submitButton.textContent = 'Mengunggah barang...';

    });

});
</script>
