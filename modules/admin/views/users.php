
<?php
/**
 * SECONDMOVE - ADMIN MANAJEMEN PENGGUNA
 *
 * Prompt AI:
 * Perbaiki halaman Manajemen Pengguna SecondMove agar status akun
 * active, inactive, dan blocked ditampilkan sesuai database,
 * tanpa mengubah struktur dan fungsi halaman yang sudah berjalan.
 */

$users = $users ?? [];

$adminName = $_SESSION['user']['full_name'] ?? 'Admin';
$adminEmail = $_SESSION['user']['email'] ?? 'admin@secondmove.id';

$formatRole = static function ($role): string {
    $role = strtolower(trim((string) $role));

    if ($role === 'admin') {
        return 'Admin';
    }

    if (in_array($role, ['seller', 'penjual'], true)) {
        return 'Penjual';
    }

    if (in_array($role, ['buyer', 'pembeli'], true)) {
        return 'Pembeli';
    }

    return 'Pengguna';
};

$formatStatus = static function ($status): string {
    $status = strtolower(trim((string) $status));

    switch ($status) {
        case 'active':
        case 'aktif':
        case '1':
            return 'active';

        case 'blocked':
        case 'diblokir':
            return 'blocked';

        case 'inactive':
        case 'nonaktif':
        default:
            return 'inactive';
    }
};
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manajemen Pengguna | SecondMove</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, Helvetica, sans-serif;
    background: #fff6f5;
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
    color: #fff;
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
    flex-shrink: 0;
    display: grid;
    place-items: center;
    border-radius: 50%;
    background: #fff;
    color: #dc5036;
    font-size: 17px;
    font-weight: bold;
}

.brand-name {
    font-size: 14px;
    font-weight: 700;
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
    transition: background .2s;
}

.nav-menu a:hover,
.nav-menu a.active {
    background: #dc5036;
    color: #fff;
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
    color: #fff;
}

/* MAIN CONTENT */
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
    background: #fff;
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
    color: #fff;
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
    padding: 33px 22px 24px;
}

/* SEARCH */
.search-panel {
    margin-bottom: 14px;
    padding: 17px 12px;
    border: 1px solid #f0e7e5;
    border-radius: 12px;
    background: #fff;
    box-shadow: 0 2px 5px #4b25200c;
}

.search-box {
    width: 100%;
    max-width: 340px;
    height: 40px;
    padding: 0 11px;
    display: flex;
    align-items: center;
    gap: 9px;
    border: 1px solid #e1e6ed;
    border-radius: 9px;
    background: #fff;
}

.search-icon {
    color: #263449;
    font-size: 17px;
}

.search-box input {
    width: 100%;
    border: 0;
    outline: none;
    background: transparent;
    color: #34445b;
    font-size: 11px;
}

.search-box input::placeholder {
    color: #a0aabd;
}

/* TABLE */
.table-panel {
    overflow: hidden;
    border: 1px solid #f0e7e5;
    border-radius: 12px;
    background: #fff;
    box-shadow: 0 2px 5px #4b25200c;
}

.table-scroll {
    overflow-x: auto;
}

table {
    width: 100%;
    min-width: 650px;
    border-collapse: collapse;
}

thead {
    background: #fff9f8;
}

th {
    padding: 15px 16px;
    border-bottom: 1px solid #f0e7e5;
    color: #283449;
    text-align: left;
    text-transform: uppercase;
    font-size: 9px;
    font-weight: 700;
    white-space: nowrap;
}

td {
    padding: 16px;
    border-bottom: 1px solid #f3eeee;
    color: #344054;
    font-size: 10px;
    vertical-align: middle;
}

th:first-child,
td:first-child {
    width: 55px;
    text-align: center;
}

th:last-child,
td:last-child {
    width: 65px;
    text-align: center;
}

tbody tr:hover {
    background: #fffafa;
}

tbody tr:last-child td {
    border-bottom: 0;
}

.phone-text {
    display: inline-block;
    margin-top: 4px;
    color: #91a0b5;
    font-size: 9px;
}

/* STATUS */
.status {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 9px;
    border-radius: 20px;
    font-size: 9px;
    white-space: nowrap;
}

.status.active {
    border: 1px solid #c8f2df;
    background: #e9fbf3;
    color: #079b69;
}

.status.inactive {
    border: 1px solid #fce4aa;
    background: #fff8e8;
    color: #d97706;
}

.status.blocked {
    border: 1px solid #fecaca;
    background: #fff0f0;
    color: #dc2626;
}

/* DETAIL BUTTON */
.view-button {
    width: 27px;
    height: 27px;
    border: 0;
    border-radius: 6px;
    background: transparent;
    color: #263449;
    cursor: pointer;
    font-size: 17px;
}

.view-button:hover {
    background: #fff0ed;
    color: #dc5036;
}

/* EMPTY MESSAGE */
.empty-row {
    display: none;
    padding: 35px;
    color: #8a96a8;
    text-align: center;
    font-size: 12px;
}

/* FOOTER */
.table-footer {
    min-height: 49px;
    padding: 10px 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    border-top: 1px solid #f0e7e5;
    color: #64748b;
    font-size: 9px;
}

.pagination {
    display: flex;
    align-items: center;
    gap: 5px;
}

.pagination button {
    min-width: 27px;
    height: 27px;
    padding: 0 7px;
    border: 1px solid #f0e7e5;
    border-radius: 6px;
    background: #fff;
    color: #34445b;
    cursor: pointer;
    font-size: 10px;
}

.pagination button.active {
    border-color: #dc5036;
    background: #dc5036;
    color: #fff;
}

.pagination button:disabled {
    opacity: .4;
    cursor: not-allowed;
}

.pagination button:not(:disabled):hover:not(.active) {
    background: #fff0ed;
}

.pagination .ellipsis {
    min-width: 18px;
    text-align: center;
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
    max-width: 410px;
    padding: 23px;
    border-radius: 14px;
    background: #fff;
    box-shadow: 0 15px 40px #0002;
}

.modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 17px;
}

.modal-header h2 {
    margin: 0;
    font-size: 17px;
}

.close-modal {
    border: 0;
    background: transparent;
    color: #64748b;
    cursor: pointer;
    font-size: 23px;
}

.detail-item {
    padding: 11px 0;
    border-bottom: 1px solid #f1eeee;
}

.detail-item:last-child {
    border-bottom: 0;
}

.detail-item span {
    display: block;
    margin-bottom: 5px;
    color: #8794a8;
    font-size: 10px;
}

.detail-item strong {
    overflow-wrap: anywhere;
    font-size: 12px;
    font-weight: 500;
}

/* RESPONSIVE */
@media (max-width: 700px) {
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

    .nav-icon {
        font-size: 17px;
    }

    .topbar {
        padding: 0 12px;
    }

    .topbar h1 {
        font-size: 14px;
    }

    .content {
        padding: 20px 10px;
    }

    .table-footer {
        align-items: flex-start;
        flex-direction: column;
    }
}

@media (max-width: 420px) {
    .admin-details span {
        display: none;
    }

    .admin-info {
        padding-left: 8px;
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

            <a href="<?= e(url('index.php?page=admin-dashboard')) ?>">
                <span class="nav-icon">▦</span>
                <span>Dashboard</span>
            </a>

            <a class="active" href="<?= e(url('index.php?page=admin-users')) ?>">
                <span class="nav-icon">♙</span>
                <span>Pengguna</span>
            </a>

            <a href="<?= e(url('index.php?page=admin-products')) ?>">
                <span class="nav-icon">▤</span>
                <span>Produk</span>
            </a>

        </nav>

        <div class="logout-area">
            <a class="logout-link" href="<?= e(url('index.php?page=admin-logout-confirm')) ?>">
                <span class="nav-icon">⇥</span>
                <span>Keluar</span>
            </a>
        </div>

    </aside>

    <main class="main-content">

        <header class="topbar">

            <h1>Manajemen Pengguna</h1>

            <div class="admin-info">

                <div class="admin-avatar">♙</div>

                <div class="admin-details">
                    <strong><?= e($adminName) ?></strong>
                    <span><?= e($adminEmail) ?></span>
                </div>

            </div>

        </header>

        <section class="content">

            <div class="search-panel">

                <label class="search-box">
                    <span class="search-icon">⌕</span>

                    <input
                        type="search"
                        id="searchUser"
                        placeholder="Cari nama, email, atau nomor HP..."
                        autocomplete="off"
                    >
                </label>

            </div>

            <section class="table-panel">

                <div class="table-scroll">

                    <table>

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama</th>
                                <th>Email / No. HP</th>
                                <th>Peran</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="userTableBody">

                            <?php foreach ($users as $index => $user): ?>

                                <?php
                                $roleLabel = $formatRole($user['role'] ?? '');

                                $accountStatus = $formatStatus(
                                    $user['account_status'] ?? ''
                                );

                                $statusLabel = [
                                    'active' => 'Aktif',
                                    'inactive' => 'Nonaktif',
                                    'blocked' => 'Diblokir'
                                ][$accountStatus];

                                $name = $user['full_name'] ?? '-';
                                $email = $user['email'] ?? '-';
                                $phone = $user['whatsapp_number'] ?? '-';
                                $userId = $user['user_id'] ?? '';
                                $createdAt = $user['created_at'] ?? '-';
                                ?>

                                <tr
                                    class="user-row"
                                    data-name="<?= e($name) ?>"
                                    data-email="<?= e($email) ?>"
                                    data-phone="<?= e($phone) ?>"
                                    data-role="<?= e($roleLabel) ?>"
                                    data-status="<?= e($statusLabel) ?>"
                                    data-created="<?= e($createdAt) ?>"
                                    data-id="<?= e($userId) ?>"
                                >

                                    <td><?= $index + 1 ?></td>

                                    <td><?= e($name) ?></td>

                                    <td>
                                        <?= e($email) ?>

                                        <?php if ($phone !== '-' && $phone !== ''): ?>
                                            <br>
                                            <span class="phone-text">
                                                <?= e($phone) ?>
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td><?= e($roleLabel) ?></td>

                                    <td>
                                        <span class="status <?= e($accountStatus) ?>">
                                            ● <?= e($statusLabel) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <button
                                            type="button"
                                            class="view-button"
                                            title="Lihat detail pengguna"
                                            aria-label="Lihat detail <?= e($name) ?>"
                                            onclick="showUserDetail(this)"
                                        >◎</button>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

                <div id="emptyMessage" class="empty-row">
                    Pengguna tidak ditemukan.
                </div>

                <footer class="table-footer">

                    <span id="tableInfo">Memuat data pengguna...</span>

                    <div class="pagination" id="pagination"></div>

                </footer>

            </section>

        </section>

    </main>

</div>

<!-- MODAL DETAIL PENGGUNA -->
<div class="modal-overlay" id="userModal">

    <div class="modal">

        <div class="modal-header">

            <h2>Detail Pengguna</h2>

            <button
                type="button"
                class="close-modal"
                onclick="closeUserDetail()"
                aria-label="Tutup"
            >×</button>

        </div>

        <div class="detail-item">
            <span>ID Pengguna</span>
            <strong id="detailId">-</strong>
        </div>

        <div class="detail-item">
            <span>Nama Lengkap</span>
            <strong id="detailName">-</strong>
        </div>

        <div class="detail-item">
            <span>Email</span>
            <strong id="detailEmail">-</strong>
        </div>

        <div class="detail-item">
            <span>Nomor WhatsApp</span>
            <strong id="detailPhone">-</strong>
        </div>

        <div class="detail-item">
            <span>Peran</span>
            <strong id="detailRole">-</strong>
        </div>

        <div class="detail-item">
            <span>Status Akun</span>
            <strong id="detailStatus">-</strong>
        </div>

        <div class="detail-item">
            <span>Tanggal Bergabung</span>
            <strong id="detailCreated">-</strong>
        </div>

    </div>

</div>

<script>
(function () {
    'use strict';

    const rows = Array.from(document.querySelectorAll('.user-row'));
    const searchInput = document.getElementById('searchUser');
    const pagination = document.getElementById('pagination');
    const tableInfo = document.getElementById('tableInfo');
    const emptyMessage = document.getElementById('emptyMessage');

    const perPage = 5;

    let currentPage = 1;
    let filteredRows = [...rows];

    function createPageButton(label, page, active = false, disabled = false) {
        const button = document.createElement('button');

        button.type = 'button';
        button.textContent = label;
        button.disabled = disabled;

        if (active) {
            button.classList.add('active');
            button.setAttribute('aria-current', 'page');
        }

        button.addEventListener('click', function () {
            currentPage = page;
            renderUsers();
        });

        pagination.appendChild(button);
    }

    function renderPagination(totalPages) {
        pagination.innerHTML = '';

        createPageButton(
            '‹',
            Math.max(1, currentPage - 1),
            false,
            currentPage <= 1
        );

        if (totalPages <= 5) {
            for (let page = 1; page <= totalPages; page++) {
                createPageButton(
                    String(page),
                    page,
                    page === currentPage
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

            const sortedPages = Array.from(pages).sort((a, b) => a - b);

            let previousPage = 0;

            sortedPages.forEach(function (page) {
                if (page - previousPage > 1) {
                    const dots = document.createElement('span');
                    dots.className = 'ellipsis';
                    dots.textContent = '...';
                    pagination.appendChild(dots);
                }

                createPageButton(
                    String(page),
                    page,
                    page === currentPage
                );

                previousPage = page;
            });
        }

        createPageButton(
            '›',
            Math.min(totalPages, currentPage + 1),
            false,
            currentPage >= totalPages
        );
    }

    function renderUsers() {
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
                numberCell.textContent = start + index + 1;
            }
        });

        emptyMessage.style.display = total === 0 ? 'block' : 'none';

        tableInfo.textContent = total === 0
            ? 'Tidak ada pengguna ditemukan'
            : `Menampilkan ${start + 1} - ${end} dari ${total} pengguna`;

        renderPagination(totalPages);
    }

    searchInput.addEventListener('input', function () {
        const keyword = this.value.toLowerCase().trim();

        filteredRows = rows.filter(function (row) {
            const searchableText = [
                row.dataset.name,
                row.dataset.email,
                row.dataset.phone,
                row.dataset.role
            ].join(' ').toLowerCase();

            return searchableText.includes(keyword);
        });

        currentPage = 1;
        renderUsers();
    });

    window.showUserDetail = function (button) {
        const row = button.closest('tr');

        if (!row) {
            return;
        }

        document.getElementById('detailId').textContent =
            row.dataset.id || '-';

        document.getElementById('detailName').textContent =
            row.dataset.name || '-';

        document.getElementById('detailEmail').textContent =
            row.dataset.email || '-';

        document.getElementById('detailPhone').textContent =
            row.dataset.phone || '-';

        document.getElementById('detailRole').textContent =
            row.dataset.role || '-';

        document.getElementById('detailStatus').textContent =
            row.dataset.status || '-';

        document.getElementById('detailCreated').textContent =
            row.dataset.created || '-';

        document.getElementById('userModal').classList.add('show');
    };

    window.closeUserDetail = function () {
        document.getElementById('userModal').classList.remove('show');
    };

    document.getElementById('userModal').addEventListener('click', function (event) {
        if (event.target === this) {
            closeUserDetail();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeUserDetail();
        }
    });

    renderUsers();
})();
</script>

</body>
</html>
