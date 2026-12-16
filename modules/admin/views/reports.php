
<?php
/**
 * SECONDMOVE - HALAMAN LAPORAN ADMIN
 *
 * Prompt AI:
 * Buat halaman laporan penjualan admin yang responsif dengan ringkasan
 * transaksi completed, filter bulan/tahun/kategori, tabel laporan,
 * dan tombol export CSV sesuai data dari ReportController.
 */

$filters = $filters ?? [
    'month' => null,
    'year' => null,
    'category_id' => null
];

$categories = $categories ?? [];
$years = $years ?? [];
$reports = $reports ?? [];

$summary = $summary ?? [
    'total_orders' => 0,
    'total_sold' => 0,
    'total_revenue' => 0
];

$error = $error ?? null;

$monthNames = [
    1 => 'Januari',
    2 => 'Februari',
    3 => 'Maret',
    4 => 'April',
    5 => 'Mei',
    6 => 'Juni',
    7 => 'Juli',
    8 => 'Agustus',
    9 => 'September',
    10 => 'Oktober',
    11 => 'November',
    12 => 'Desember',
];

$filterQuery = array_filter(
    [
        'month' => $filters['month'],
        'year' => $filters['year'],
        'category_id' => $filters['category_id'],
    ],
    static fn ($value): bool => $value !== null
);

$exportUrl = url('index.php?page=admin-export-csv')
    . ($filterQuery ? '&' . http_build_query($filterQuery) : '');

$money = static function ($value): string {
    return 'Rp ' . number_format((float) $value, 0, ',', '.');
};
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan | SecondMove Admin</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>
        :root {
            --primary: #bd4029;
            --primary-dark: #96311f;
            --ink: #263449;
            --muted: #718096;
            --line: #e8eaf0;
            --surface: #ffffff;
            --background: #f7f8fa;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--background);
            color: var(--ink);
            font-family: Arial, Helvetica, sans-serif;
        }

        .topbar {
            min-height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 5%;
            background: var(--surface);
            border-bottom: 1px solid var(--line);
        }

        .brand {
            color: var(--primary);
            font-size: 21px;
            font-weight: 800;
            text-decoration: none;
        }

        .back-link {
            color: var(--ink);
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .back-link:hover {
            color: var(--primary);
        }

        .page-container {
            width: min(1200px, 92%);
            margin: 35px auto;
        }

        .page-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 25px;
        }

        .page-heading h1 {
            margin: 0 0 7px;
            font-size: 27px;
            font-weight: 800;
        }

        .page-heading p {
            margin: 0;
            color: var(--muted);
            font-size: 14px;
        }

        .btn-primary-custom {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 10px 17px;
            border: 0;
            border-radius: 9px;
            background: var(--primary);
            color: white;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-primary-custom:hover {
            background: var(--primary-dark);
            color: white;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 24px;
        }

        .summary-card {
            padding: 22px;
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 13px;
        }

        .summary-label {
            margin-bottom: 12px;
            color: var(--muted);
            font-size: 13px;
        }

        .summary-value {
            margin: 0;
            color: var(--ink);
            font-size: 25px;
            font-weight: 800;
        }

        .panel {
            margin-bottom: 22px;
            padding: 23px;
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 13px;
        }

        .panel-title {
            margin: 0 0 18px;
            font-size: 17px;
            font-weight: 800;
        }

        .filter-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr)) auto auto;
            align-items: end;
            gap: 13px;
        }

        .form-label {
            margin-bottom: 7px;
            color: var(--ink);
            font-size: 13px;
            font-weight: 700;
        }

        .form-select {
            min-height: 42px;
            border-color: var(--line);
            border-radius: 8px;
            font-size: 14px;
        }

        .btn-reset {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 10px 16px;
            border: 1px solid var(--line);
            border-radius: 8px;
            color: var(--ink);
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .table {
            margin: 0;
            vertical-align: middle;
        }

        .table thead th {
            padding: 14px;
            background: #f8f9fb;
            color: var(--muted);
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 15px 14px;
            border-color: var(--line);
            font-size: 14px;
        }

        .table tbody tr:last-child td {
            border-bottom: 0;
        }

        .empty-state {
            padding: 35px 15px !important;
            color: var(--muted);
            text-align: center;
        }

        .alert {
            border-radius: 10px;
            font-size: 14px;
        }

        @media (max-width: 800px) {
            .summary-grid {
                grid-template-columns: 1fr;
            }

            .filter-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @media (max-width: 520px) {
            .filter-grid {
                grid-template-columns: 1fr;
            }

            .page-container {
                margin-top: 24px;
            }

            .page-heading h1 {
                font-size: 23px;
            }

            .summary-value {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

<header class="topbar">
    <a
        class="brand"
        href="<?= htmlspecialchars(url('index.php?page=admin-dashboard'), ENT_QUOTES, 'UTF-8') ?>"
    >
        SecondMove Admin
    </a>

    <a
        class="back-link"
        href="<?= htmlspecialchars(url('index.php?page=admin-dashboard'), ENT_QUOTES, 'UTF-8') ?>"
    >
        Kembali ke Dashboard
    </a>
</header>

<main class="page-container">

    <section class="page-heading">
        <div>
            <h1>Laporan Penjualan</h1>
            <p>Ringkasan transaksi dan pendapatan SecondMove.</p>
        </div>

        <a
            class="btn-primary-custom"
            href="<?= htmlspecialchars($exportUrl, ENT_QUOTES, 'UTF-8') ?>"
        >
            Unduh CSV
        </a>
    </section>

    <?php if ($error !== null): ?>
        <div class="alert alert-danger" role="alert">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <section class="summary-grid">
        <article class="summary-card">
            <div class="summary-label">Total Pesanan Selesai</div>
            <p class="summary-value">
                <?= number_format((int) $summary['total_orders'], 0, ',', '.') ?>
            </p>
        </article>

        <article class="summary-card">
            <div class="summary-label">Produk Terjual</div>
            <p class="summary-value">
                <?= number_format((int) $summary['total_sold'], 0, ',', '.') ?>
            </p>
        </article>

        <article class="summary-card">
            <div class="summary-label">Total Pendapatan</div>
            <p class="summary-value">
                <?= htmlspecialchars($money($summary['total_revenue']), ENT_QUOTES, 'UTF-8') ?>
            </p>
        </article>
    </section>

    <section class="panel">
        <h2 class="panel-title">Filter Laporan</h2>

        <form method="GET" action="<?= htmlspecialchars(url('index.php'), ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="page" value="admin-reports">

            <div class="filter-grid">
                <div>
                    <label class="form-label" for="month">Bulan</label>
                    <select class="form-select" id="month" name="month">
                        <option value="">Semua Bulan</option>

                        <?php foreach ($monthNames as $number => $name): ?>
                            <option
                                value="<?= $number ?>"
                                <?= (int) ($filters['month'] ?? 0) === $number ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="form-label" for="year">Tahun</label>
                    <select class="form-select" id="year" name="year">
                        <option value="">Semua Tahun</option>

                        <?php foreach ($years as $year): ?>
                            <option
                                value="<?= (int) $year ?>"
                                <?= (int) ($filters['year'] ?? 0) === (int) $year ? 'selected' : '' ?>
                            >
                                <?= (int) $year ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="form-label" for="category_id">Kategori</label>
                    <select class="form-select" id="category_id" name="category_id">
                        <option value="">Semua Kategori</option>

                        <?php foreach ($categories as $category): ?>
                            <option
                                value="<?= (int) $category['category_id'] ?>"
                                <?= (int) ($filters['category_id'] ?? 0) === (int) $category['category_id'] ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($category['category_name'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="btn-primary-custom">
                    Terapkan
                </button>

                <a
                    class="btn-reset"
                    href="<?= htmlspecialchars(url('index.php?page=admin-reports'), ENT_QUOTES, 'UTF-8') ?>"
                >
                    Reset
                </a>
            </div>
        </form>
    </section>

    <section class="panel">
        <h2 class="panel-title">Detail Penjualan</h2>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kategori</th>
                        <th>Total Pesanan</th>
                        <th>Produk Terjual</th>
                        <th>Total Pendapatan</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (empty($reports)): ?>
                        <tr>
                            <td colspan="4" class="empty-state">
                                Belum ada data penjualan untuk filter yang dipilih.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($reports as $row): ?>
                            <tr>
                                <td>
                                    <?= htmlspecialchars($row['category_name'], ENT_QUOTES, 'UTF-8') ?>
                                </td>
                                <td>
                                    <?= number_format((int) $row['total_orders'], 0, ',', '.') ?>
                                </td>
                                <td>
                                    <?= number_format((int) $row['total_sold'], 0, ',', '.') ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($money($row['total_revenue']), ENT_QUOTES, 'UTF-8') ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

</main>

</body>
</html>
