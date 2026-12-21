
<?php

$services = ServiceController::index($pdo) ?? [];

$currentPage = $_GET['page'] ?? 'layanan';

$success = $_SESSION['service_success'] ?? '';
$error = $_SESSION['service_error'] ?? '';

unset($_SESSION['service_success'], $_SESSION['service_error']);

function serviceEscape(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$statusColors = [
    'Aktif' => '#d1fae5',
    'Tidak Aktif' => '#fee2e2'
];

$csrfToken = serviceEscape($_SESSION['csrf_token'] ?? '');

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan dan Harga - Onyx's Laundry</title>
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        :root {
            --sidebar-large: 250px;
            --sidebar-small: 76px;
            --navy: #101d3a;
            --yellow: #f5c542;
            --page-bg: #f4f6fb;
        }

        * {
            box-sizing: border-box;
        }

        body {
            background: var(--page-bg);
            min-height: 100vh;
            margin: 0;
            font-family: Arial, sans-serif;
            color: #263248;
        }

        /* SIDEBAR ADMIN */

        .admin-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-large);
            height: 100vh;
            background: var(--navy);
            color: white;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            transition: width 0.25s ease;
            overflow: hidden;
        }

        body.sidebar-collapsed .admin-sidebar {
            width: var(--sidebar-small);
        }

        .admin-sidebar-header {
            height: 85px;
            padding: 0 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            white-space: nowrap;
        }

        .admin-logo {
            min-width: 38px;
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: var(--yellow);
            color: var(--navy);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            font-weight: bold;
        }

        .admin-brand {
            font-size: 16px;
            font-weight: bold;
            line-height: 1.4;
            white-space: nowrap;
        }

        .admin-brand small {
            display: block;
            font-size: 11px;
            font-weight: normal;
            color: #b9c3d7;
        }

        body.sidebar-collapsed .admin-sidebar-header {
            padding: 0;
            justify-content: center;
        }

        body.sidebar-collapsed .admin-brand {
            display: none;
        }

        .admin-sidebar-menu {
            padding: 22px 12px;
            flex: 1;
        }

        .admin-menu-label {
            padding: 0 12px;
            margin-bottom: 12px;
            color: #8795b0;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1px;
            white-space: nowrap;
        }

        body.sidebar-collapsed .admin-menu-label {
            display: none;
        }

        .admin-menu-link {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 13px 14px;
            margin-bottom: 7px;
            border-radius: 9px;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 14px;
            white-space: nowrap;
            transition: 0.2s;
        }

        .admin-menu-link:hover {
            background: rgba(255,255,255,0.09);
            color: white;
        }

        .admin-menu-link.active {
            background: var(--yellow);
            color: var(--navy);
            font-weight: bold;
        }

        .admin-menu-icon {
            width: 22px;
            min-width: 22px;
            text-align: center;
            font-size: 18px;
        }

        body.sidebar-collapsed .admin-menu-link {
            justify-content: center;
            padding: 13px 0;
        }

        body.sidebar-collapsed .admin-menu-text {
            display: none;
        }

        .admin-sidebar-footer {
            padding: 15px 12px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .admin-toggle {
            width: 100%;
            padding: 11px;
            border: none;
            border-radius: 8px;
            background: rgba(255,255,255,0.1);
            color: white;
            cursor: pointer;
            font-size: 14px;
            text-align: left;
        }

        .admin-toggle:hover {
            background: rgba(255,255,255,0.18);
        }

        body.sidebar-collapsed .admin-toggle {
            text-align: center;
        }

        .admin-toggle-text {
            margin-left: 8px;
        }

        body.sidebar-collapsed .admin-toggle-text {
            display: none;
        }

        /* MAIN CONTENT */

        .admin-main {
            margin-left: var(--sidebar-large);
            min-height: 100vh;
            transition: margin-left 0.25s ease;
        }

        body.sidebar-collapsed .admin-main {
            margin-left: var(--sidebar-small);
        }

        .admin-topbar {
            height: 65px;
            background: white;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
        }

        .admin-topbar-title {
            font-size: 14px;
            font-weight: bold;
            color: var(--navy);
        }

        .admin-topbar-role {
            color: #718096;
            font-size: 13px;
        }

        /* SERVICE CONTENT */

        .main {
            max-width: 1200px;
            margin: 0 auto;
            padding: 35px 24px 45px;
        }

        .page-header {
            margin-bottom: 25px;
        }

        .page-header h1 {
            color: #101d3a;
            margin-bottom: 8px;
        }

        .page-header p {
            color: #778198;
        }

        .service-card {
            background: white;
            border-radius: 13px;
            padding: 22px;
            margin-bottom: 22px;
        }

        .service-card h2 {
            color: var(--navy);
            margin-top: 0;
            margin-bottom: 20px;
            font-size: 18px;
        }

        .service-form {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .service-form label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: bold;
            color: #263248;
        }

        .service-form input,
        .service-form select {
            width: 100%;
            padding: 11px;
            border: 1px solid #dce1eb;
            border-radius: 7px;
            outline: none;
            background: white;
        }

        .service-form input:focus,
        .service-form select:focus {
            border-color: #647db5;
        }

        .primary-button,
        .action-button {
            border: none;
            padding: 10px 15px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        .primary-button {
            background: var(--navy);
            color: white;
        }

        .primary-button:hover {
            background: #1d3158;
        }

        .edit-button {
            background: #cfe2ff;
            color: #1e40af;
        }

        .toggle-button {
            background: #fee2e2;
            color: #991b1b;
        }

        .service-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        .service-table th,
        .service-table td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #e8ebf2;
            vertical-align: middle;
        }

        .service-table th {
            color: #101d3a;
            background: #f8f9fc;
        }

        .service-table td {
            color: #566078;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        .success {
            background: #d1fae5;
            color: #065f46;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #778198;
        }

        @media (max-width: 700px) {
            .service-form {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .admin-topbar {
                padding: 0 16px;
            }

            .main {
                padding: 25px 15px 35px;
            }

            .service-card {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<!-- SIDEBAR ADMIN -->

<aside class="admin-sidebar">

    <div class="admin-sidebar-header">
        <div class="admin-logo">O</div>

        <div class="admin-brand">
            Onyx's Laundry
            <small>Admin Panel</small>
        </div>
    </div>

    <nav class="admin-sidebar-menu">

        <div class="admin-menu-label">MENU UTAMA</div>

        <a href="index.php?page=dashboard-admin"
           class="admin-menu-link <?= $currentPage === 'dashboard-admin' ? 'active' : '' ?>">
            <span class="admin-menu-icon">⌂</span>
            <span class="admin-menu-text">Dashboard</span>
        </a>

        <a href="index.php?page=admin-customers"
           class="admin-menu-link <?= $currentPage === 'admin-customers' ? 'active' : '' ?>">
            <span class="admin-menu-icon">♙</span>
            <span class="admin-menu-text">Data Pelanggan</span>
        </a>

        <a href="index.php?page=layanan"
           class="admin-menu-link <?= $currentPage === 'layanan' ? 'active' : '' ?>">
            <span class="admin-menu-icon">▤</span>
            <span class="admin-menu-text">Layanan dan Harga</span>
        </a>

        <a href="index.php?page=admin-orders"
           class="admin-menu-link <?= $currentPage === 'admin-orders' ? 'active' : '' ?>">
            <span class="admin-menu-icon">▣</span>
            <span class="admin-menu-text">Manajemen Pesanan</span>
        </a>

        <a href="index.php?page=admin-payments"
           class="admin-menu-link <?= $currentPage === 'admin-payments' ? 'active' : '' ?>">
            <span class="admin-menu-icon">▧</span>
            <span class="admin-menu-text">Manajemen Pembayaran</span>
        </a>

        <a href="index.php?page=admin-complaints"
           class="admin-menu-link <?= $currentPage === 'admin-complaints' ? 'active' : '' ?>">
            <span class="admin-menu-icon">✉</span>
            <span class="admin-menu-text">Data Komplain</span>
        </a>

    </nav>

    <div class="admin-sidebar-footer">
        <button type="button" class="admin-toggle" id="sidebarToggle">
            <span id="toggleIcon">«</span>
            <span class="admin-toggle-text">Perkecil Sidebar</span>
        </button>
    </div>

</aside>

<!-- MAIN CONTENT -->

<main class="admin-main">

    <div class="admin-topbar">
        <div class="admin-topbar-title">Layanan dan Harga</div>
        <div class="admin-topbar-role">Administrator</div>
    </div>

    <div class="main">

        <section class="page-header">
            <h1>Pengelolaan Layanan</h1>
            <p>Tambah dan kelola layanan serta harga laundry.</p>
        </section>

        <?php if ($success): ?>
            <div class="alert success">
                <?= serviceEscape($success) ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert error">
                <?= serviceEscape($error) ?>
            </div>
        <?php endif; ?>

        <!-- TAMBAH LAYANAN -->

        <section class="service-card">

            <h2>Tambah Layanan Baru</h2>

            <form
                action="index.php?page=layanan-tambah"
                method="POST"
                class="service-form"
            >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= $csrfToken ?>"
                >

                <div>
                    <label>Nama Layanan</label>
                    <input
                        type="text"
                        name="nama"
                        maxlength="80"
                        placeholder="Contoh: Cuci Kering"
                        required
                    >
                </div>

                <div>
                    <label>Harga (Rp)</label>
                    <input
                        type="number"
                        name="harga"
                        min="0"
                        step="0.01"
                        placeholder="Contoh: 7000"
                        required
                    >
                </div>

                <div>
                    <label>Durasi Standar (jam)</label>
                    <input
                        type="number"
                        name="durasi_standar"
                        min="1"
                        step="1"
                        placeholder="Contoh: 24"
                        required
                    >
                </div>

                <div>
                    <label>Satuan</label>
                    <select name="satuan" required>
                        <option value="">Pilih satuan</option>
                        <option value="kg">Kilogram (kg)</option>
                        <option value="pcs">Pieces (pcs)</option>
                    </select>
                </div>

                <button type="submit" class="primary-button">
                    Tambahkan Layanan
                </button>

            </form>

        </section>

        <!-- DAFTAR LAYANAN -->

        <section class="service-card">

            <h2>Daftar Layanan</h2>

            <div class="table-wrapper">

                <?php if (empty($services)): ?>

                    <div class="empty">
                        <h3>Belum Ada Layanan</h3>
                        <p>Silakan tambahkan layanan laundry terlebih dahulu.</p>
                    </div>

                <?php else: ?>

                    <table class="service-table">

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama</th>
                                <th>Harga</th>
                                <th>Durasi</th>
                                <th>Satuan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($services as $index => $service): ?>

                                <?php
                                $statusLabel = $service['aktif']
                                    ? 'Aktif'
                                    : 'Tidak Aktif';

                                $statusColor = $statusColors[$statusLabel];
                                ?>

                                <tr>

                                    <td><?= $index + 1 ?></td>

                                    <td>
                                        <?= serviceEscape($service['nama']) ?>
                                    </td>

                                    <td>
                                        Rp <?= number_format((float) $service['harga'], 0, ',', '.') ?>
                                    </td>

                                    <td>
                                        <?= serviceEscape($service['durasi_standar']) ?> jam
                                    </td>

                                    <td>
                                        <?= serviceEscape($service['satuan']) ?>
                                    </td>

                                    <td>
                                        <span
                                            class="status"
                                            style="background: <?= serviceEscape($statusColor) ?>;"
                                        >
                                            <?= serviceEscape($statusLabel) ?>
                                        </span>
                                    </td>

                                    <td>

                                        <button
                                            type="button"
                                            class="action-button edit-button"
                                            onclick="editService(
                                                <?= htmlspecialchars(json_encode($service['id_layanan']), ENT_QUOTES, 'UTF-8') ?>,
                                                <?= htmlspecialchars(json_encode($service['nama']), ENT_QUOTES, 'UTF-8') ?>,
                                                <?= htmlspecialchars(json_encode($service['harga']), ENT_QUOTES, 'UTF-8') ?>,
                                                <?= (int) $service['durasi_standar'] ?>,
                                                <?= htmlspecialchars(json_encode($service['satuan']), ENT_QUOTES, 'UTF-8') ?>
                                            )"
                                        >
                                            Edit
                                        </button>

                                        <form
                                            action="index.php?page=layanan-status"
                                            method="POST"
                                            style="display:inline;"
                                            onsubmit="return confirm('Ubah status layanan ini?')"
                                        >

                                            <input
                                                type="hidden"
                                                name="csrf_token"
                                                value="<?= $csrfToken ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="id_layanan"
                                                value="<?= serviceEscape($service['id_layanan']) ?>"
                                            >

                                            <button
                                                type="submit"
                                                class="action-button toggle-button"
                                            >
                                                <?= $service['aktif'] ? 'Nonaktifkan' : 'Aktifkan' ?>
                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                <?php endif; ?>

            </div>

        </section>

        <!-- EDIT LAYANAN -->

        <section class="service-card" id="edit-form" style="display:none;">

            <h2>Edit Layanan</h2>

            <form
                action="index.php?page=layanan-edit"
                method="POST"
                class="service-form"
            >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= $csrfToken ?>"
                >

                <input
                    type="hidden"
                    name="id_layanan"
                    id="edit-id"
                >

                <div>
                    <label>Nama Layanan</label>
                    <input
                        type="text"
                        name="nama"
                        id="edit-nama"
                        maxlength="80"
                        required
                    >
                </div>

                <div>
                    <label>Harga (Rp)</label>
                    <input
                        type="number"
                        name="harga"
                        id="edit-harga"
                        min="0"
                        step="0.01"
                        required
                    >
                </div>

                <div>
                    <label>Durasi Standar (jam)</label>
                    <input
                        type="number"
                        name="durasi_standar"
                        id="edit-durasi"
                        min="1"
                        step="1"
                        required
                    >
                </div>

                <div>
                    <label>Satuan</label>
                    <select name="satuan" id="edit-satuan" required>
                        <option value="kg">Kilogram (kg)</option>
                        <option value="pcs">Pieces (pcs)</option>
                    </select>
                </div>

                <button type="submit" class="primary-button">
                    Simpan Perubahan
                </button>

                <button
                    type="button"
                    class="action-button edit-button"
                    onclick="document.getElementById('edit-form').style.display='none'"
                >
                    Batal
                </button>

            </form>

        </section>

    </div>

</main>

<script>
    const sidebarToggle = document.getElementById('sidebarToggle');
    const toggleIcon = document.getElementById('toggleIcon');

    sidebarToggle.addEventListener('click', function () {
        document.body.classList.toggle('sidebar-collapsed');

        const isCollapsed = document.body.classList.contains('sidebar-collapsed');

        toggleIcon.textContent = isCollapsed ? '»' : '«';

        sidebarToggle.querySelector('.admin-toggle-text').textContent =
            isCollapsed ? 'Perbesar Sidebar' : 'Perkecil Sidebar';
    });

    function editService(id, nama, harga, durasi, satuan) {
        document.getElementById('edit-id').value = id;
        document.getElementById('edit-nama').value = nama;
        document.getElementById('edit-harga').value = harga;
        document.getElementById('edit-durasi').value = durasi;
        document.getElementById('edit-satuan').value = satuan;

        const form = document.getElementById('edit-form');

        form.style.display = 'block';

        form.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });
    }
</script>

</body>
</html>
