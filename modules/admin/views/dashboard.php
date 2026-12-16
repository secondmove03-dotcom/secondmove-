
<?php
/**
 * SECONDMOVE - ADMIN DASHBOARD VIEW
 *
 * Prompt AI:
 * Buat tampilan Dashboard Admin SecondMove sesuai prototype,
 * menampilkan statistik pengguna, produk, laporan, grafik aktivitas,
 * dan aktivitas terbaru dengan PHP Native dan Bootstrap-free CSS.
 */

$totalUsers = (int) ($totalUsers ?? 0);
$totalProducts = (int) ($totalProducts ?? 0);
$totalReports = (int) ($totalReports ?? 0);

$adminName = $_SESSION['user']['full_name'] ?? 'Admin';
$adminEmail = $_SESSION['user']['email'] ?? 'admin@secondmove.id';

function adminFormatNumber(int $number): string
{
    return number_format($number, 0, ',', '.');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin | SecondMove</title>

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

.sidebar {
    width: 182px;
    min-width: 182px;
    background: #2b1b1d;
    color: white;
    display: flex;
    flex-direction: column;
    padding: 20px 18px;
}

.brand {
    display: flex;
    align-items: center;
    gap: 9px;
    margin-bottom: 28px;
}

.brand-logo {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: #fff;
    color: #d94d35;
    display: grid;
    place-items: center;
    font-weight: bold;
}

.brand-name {
    font-size: 15px;
    font-weight: bold;
}

.brand-subtitle {
    font-size: 8px;
    color: #e8aaa0;
    margin-top: 4px;
    letter-spacing: 1px;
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
    padding: 11px 10px;
    border-radius: 9px;
    text-decoration: none;
    color: #d7cacc;
    font-size: 12px;
}

.nav-menu a.active,
.nav-menu a:hover {
    background: #dc5036;
    color: #fff;
}

.logout-area {
    margin-top: auto;
    border-top: 1px solid #493638;
    padding-top: 18px;
}

.logout-link:hover {
    background: #493638;
    color: white;
}

.main-content {
    flex: 1;
    min-width: 0;
}

.topbar {
    height: 59px;
    background: #fff;
    border-bottom: 1px solid #f1e8e6;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 24px;
}

.topbar h1 {
    font-size: 18px;
    margin: 0;
}

.admin-info {
    display: flex;
    align-items: center;
    gap: 10px;
}

.admin-avatar {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: #3c2529;
    color: white;
    display: grid;
    place-items: center;
    font-size: 13px;
}

.admin-details strong {
    display: block;
    font-size: 11px;
}

.admin-details span {
    display: block;
    font-size: 9px;
    color: #8290a5;
    margin-top: 3px;
}

.content {
    padding: 22px 24px;
    max-width: 1250px;
    margin: auto;
}

.stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
    max-width: 710px;
}

.stat-card,
.panel {
    background: white;
    border: 1px solid #f1e7e5;
    border-radius: 13px;
    box-shadow: 0 2px 5px #4b252008;
}

.stat-card {
    padding: 16px;
    min-height: 116px;
}

.stat-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.stat-label {
    font-size: 9px;
    color: #8a9bb3;
    text-transform: uppercase;
    letter-spacing: .3px;
}

.stat-icon {
    width: 32px;
    height: 32px;
    display: grid;
    place-items: center;
    border-radius: 9px;
    background: #fff1ee;
    color: #e14e36;
    font-size: 16px;
}

.stat-value {
    font-size: 20px;
    font-weight: bold;
    margin-top: 8px;
}

.stat-note {
    margin-top: 17px;
    font-size: 9px;
    color: #94a2b7;
}

.stat-note strong {
    background: #e8fbf2;
    color: #079b69;
    padding: 3px 6px;
    border-radius: 5px;
    margin-right: 5px;
}

.stat-note.warning strong {
    background: #fff0ef;
    color: #e14e36;
}

.dashboard-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.8fr) minmax(220px, .9fr);
    gap: 16px;
    margin-top: 27px;
}

.panel {
    padding: 18px;
}

.panel-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
}

.panel-heading h3 {
    font-size: 12px;
    margin: 0;
}

.panel-heading p {
    font-size: 9px;
    color: #91a0b5;
    margin: 6px 0 0;
}

.legend {
    display: flex;
    gap: 10px;
    font-size: 9px;
    white-space: nowrap;
}

.legend span {
    display: flex;
    align-items: center;
    gap: 4px;
}

.dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    display: inline-block;
    background: #dc5036;
}

.dot.orange {
    background: #ff9c00;
}

.dot.dark {
    background: #352326;
}

.chart {
    width: 100%;
    height: 235px;
    margin-top: 14px;
}

.chart svg {
    width: 100%;
    height: 100%;
}

.chart-grid {
    stroke: #eee8e7;
    stroke-dasharray: 2 3;
}

.chart-label {
    fill: #8a96a8;
    font-size: 9px;
}

.chart-users {
    fill: none;
    stroke: #e6533a;
    stroke-width: 2.5;
}

.chart-products {
    fill: none;
    stroke: #ff9c00;
    stroke-width: 2;
}

.chart-orders {
    fill: none;
    stroke: #38292c;
    stroke-width: 2;
}

.chart-dot {
    fill: white;
    stroke: #e6533a;
    stroke-width: 2;
}

.chart-footer {
    border-top: 1px solid #f1eeee;
    padding-top: 15px;
    margin-top: 12px;
    font-size: 10px;
    display: flex;
    justify-content: space-between;
    gap: 10px;
    color: #738198;
}

.chart-footer a {
    color: #df4d35;
    text-decoration: none;
    white-space: nowrap;
}

.activity-list {
    margin-top: 18px;
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.activity-item {
    display: flex;
    gap: 10px;
    padding: 11px;
    border: 1px solid #f5ece8;
    border-radius: 10px;
    font-size: 10px;
}

.activity-icon {
    width: 27px;
    height: 27px;
    border-radius: 7px;
    display: grid;
    place-items: center;
    background: #fff0e8;
    color: #dc5036;
    flex-shrink: 0;
}

.activity-item strong {
    display: block;
    font-size: 10px;
    margin-bottom: 5px;
}

.activity-item p {
    margin: 0;
    color: #91a0b5;
    line-height: 1.5;
}

.activity-empty {
    padding: 22px 10px;
    text-align: center;
    font-size: 11px;
    color: #8a96a8;
    background: #fffafa;
    border-radius: 9px;
}

.activity-footer {
    display: block;
    text-align: center;
    border: 1px solid #f1e7e5;
    border-radius: 9px;
    padding: 10px;
    margin-top: 15px;
    font-size: 10px;
    color: #53627a;
    text-decoration: none;
}

@media(max-width: 850px) {
    .dashboard-grid {
        grid-template-columns: 1fr;
    }
}

@media(max-width: 600px) {
    .sidebar {
        width: 62px;
        min-width: 62px;
        padding: 15px 7px;
    }

    .brand {
        justify-content: center;
    }

    .brand-name,
    .brand-subtitle,
    .nav-menu a span,
    .logout-link span {
        display: none;
    }

    .nav-menu a,
    .logout-link {
        justify-content: center;
        font-size: 17px;
    }

    .content {
        padding: 15px 10px;
    }

    .stats {
        grid-template-columns: 1fr;
    }

    .topbar {
        padding: 0 12px;
    }

    .legend {
        display: none;
    }

    .chart-footer {
        flex-direction: column;
    }
}
</style>
</head>

<body>

<div class="admin-layout">

    <aside class="sidebar">

        <div class="brand">
            <div class="brand-logo">S</div>
            <div>
                <div class="brand-name">SecondMove</div>
                <div class="brand-subtitle">ADMIN PORTAL</div>
            </div>
        </div>

        <nav class="nav-menu">
            <a class="active" href="<?= e(url('index.php?page=admin-dashboard')) ?>">
                ▦ <span>Dashboard</span>
            </a>

            <a href="<?= e(url('index.php?page=admin-users')) ?>">
                ♙ <span>Pengguna</span>
            </a>

            <a href="<?= e(url('index.php?page=admin-products')) ?>">
                ▤ <span>Produk</span>
            </a>
        </nav>

        <div class="logout-area">
            <a class="logout-link" href="<?= e(url('index.php?page=admin-logout-confirm')) ?>">
                ⇥ <span>Keluar</span>
            </a>
        </div>

    </aside>

    <main class="main-content">

        <header class="topbar">
            <h1>Dashboard</h1>

            <div class="admin-info">
                <div class="admin-avatar">♙</div>
                <div class="admin-details">
                    <strong><?= e($adminName) ?></strong>
                    <span><?= e($adminEmail) ?></span>
                </div>
            </div>
        </header>

        <section class="content">

            <div class="stats">

                <article class="stat-card">
                    <div class="stat-top">
                        <span class="stat-label">Total Pengguna</span>
                        <span class="stat-icon">♙</span>
                    </div>

                    <div class="stat-value">
                        <?= adminFormatNumber($totalUsers) ?>
                    </div>

                    <div class="stat-note">
                        Data pengguna terdaftar
                    </div>
                </article>

                <article class="stat-card">
                    <div class="stat-top">
                        <span class="stat-label">Total Produk</span>
                        <span class="stat-icon">▤</span>
                    </div>

                    <div class="stat-value">
                        <?= adminFormatNumber($totalProducts) ?>
                    </div>

                    <div class="stat-note">
                        Produk dalam database
                    </div>
                </article>

                <article class="stat-card">
                    <div class="stat-top">
                        <span class="stat-label">Laporan</span>
                        <span class="stat-icon">⚠</span>
                    </div>

                    <div class="stat-value" style="color:#df5037">
                        <?= adminFormatNumber($totalReports) ?>
                    </div>

                    <div class="stat-note warning">
                        <strong>Perlu ditinjau</strong>
                        Data laporan
                    </div>
                </article>

            </div>

            <div class="dashboard-grid">

                <section class="panel">

                    <div class="panel-heading">
                        <div>
                            <h3>Grafik Aktivitas Mingguan</h3>
                            <p>Visualisasi aktivitas pengguna SecondMove</p>
                        </div>

                        <div class="legend">
                            <span><i class="dot"></i>Pengguna</span>
                            <span><i class="dot orange"></i>Produk</span>
                            <span><i class="dot dark"></i>Pesanan</span>
                        </div>
                    </div>

                    <div class="chart">
                        <svg viewBox="0 0 600 240" preserveAspectRatio="none">

                            <line class="chart-grid" x1="45" y1="35" x2="575" y2="35"/>
                            <line class="chart-grid" x1="45" y1="75" x2="575" y2="75"/>
                            <line class="chart-grid" x1="45" y1="115" x2="575" y2="115"/>
                            <line class="chart-grid" x1="45" y1="155" x2="575" y2="155"/>
                            <line class="chart-grid" x1="45" y1="195" x2="575" y2="195"/>

                            <text class="chart-label" x="10" y="38">100</text>
                            <text class="chart-label" x="15" y="78">75</text>
                            <text class="chart-label" x="15" y="118">50</text>
                            <text class="chart-label" x="15" y="158">25</text>
                            <text class="chart-label" x="20" y="198">0</text>

                            <polyline class="chart-users"
                                points="45,135 133,98 221,119 309,73 397,91 485,47 558,39"/>

                            <polyline class="chart-products"
                                points="45,160 133,139 221,151 309,116 397,126 485,94 558,85"/>

                            <polyline class="chart-orders"
                                points="45,185 133,173 221,157 309,146 397,130 485,111 558,101"/>

                            <circle class="chart-dot" cx="45" cy="135" r="3.5"/>
                            <circle class="chart-dot" cx="133" cy="98" r="3.5"/>
                            <circle class="chart-dot" cx="221" cy="119" r="3.5"/>
                            <circle class="chart-dot" cx="309" cy="73" r="3.5"/>
                            <circle class="chart-dot" cx="397" cy="91" r="3.5"/>
                            <circle class="chart-dot" cx="485" cy="47" r="3.5"/>
                            <circle class="chart-dot" cx="558" cy="39" r="3.5"/>

                            <text class="chart-label" x="45" y="216">Sen</text>
                            <text class="chart-label" x="133" y="216">Sel</text>
                            <text class="chart-label" x="221" y="216">Rab</text>
                            <text class="chart-label" x="309" y="216">Kam</text>
                            <text class="chart-label" x="397" y="216">Jum</text>
                            <text class="chart-label" x="485" y="216">Sab</text>
                            <text class="chart-label" x="558" y="216">Min</text>

                        </svg>
                    </div>

                    <div class="chart-footer">
                        <span>⚡ Ringkasan aktivitas mingguan SecondMove</span>
                        <a href="<?= e(url('index.php?page=admin-reports')) ?>">
                            Lihat Laporan →
                        </a>
                    </div>

                </section>

                <section class="panel">

                    <div class="panel-heading">
                        <div>
                            <h3>Aktivitas Terbaru</h3>
                            <p>Pemantauan aktivitas sistem</p>
                        </div>
                        <span style="color:#0bb77a">●</span>
                    </div>

                    <div class="activity-list">

                        <?php if (!empty($activities)): ?>

                            <?php foreach ($activities as $activity): ?>
                                <article class="activity-item">
                                    <div class="activity-icon">●</div>
                                    <div>
                                        <strong>
                                            <?= e($activity['description'] ?? 'Aktivitas sistem') ?>
                                        </strong>
                                        <p>
                                            <?= e($activity['created_at'] ?? '') ?>
                                        </p>
                                    </div>
                                </article>
                            <?php endforeach; ?>

                        <?php else: ?>

                            <div class="activity-empty">
                                Belum ada data aktivitas terbaru.
                            </div>

                        <?php endif; ?>

                    </div>

                    <a class="activity-footer"
                       href="<?= e(url('index.php?page=admin-reports')) ?>">
                        Buka Log Aktivitas Lengkap →
                    </a>

                </section>

            </div>

        </section>

    </main>

</div>

</body>
</html>
