
<?php

$services = $services ?? [];

function adminOrderEscape(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$error = $_SESSION['flash_error'] ?? '';
unset($_SESSION['flash_error']);

$currentPage = $_GET['page'] ?? 'admin-orders-create';

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Pesanan - Onyx's Laundry</title>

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

        /* SIDEBAR */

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

        /* FORM CONTENT */

        .main {
            max-width: 1200px;
            margin: 0 auto;
            padding: 35px 24px 45px;
        }

        .page-header {
            margin-bottom: 25px;
        }

        .page-header h1 {
            color: var(--navy);
            margin-bottom: 8px;
        }

        .page-header p {
            color: #778198;
            margin: 0;
        }

        .form-card {
            background: white;
            border-radius: 13px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        }

        .section-title {
            color: var(--navy);
            font-size: 17px;
            margin: 0 0 20px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #263248;
            font-size: 14px;
            font-weight: bold;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #dce1eb;
            border-radius: 7px;
            font-size: 14px;
            outline: none;
        }

        .form-group input:focus,
        .order-items select:focus,
        .order-items input:focus {
            border-color: var(--navy);
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .order-items {
            width: 100%;
            min-width: 700px;
            border-collapse: collapse;
        }

        .order-items th,
        .order-items td {
            padding: 13px;
            text-align: left;
            border-bottom: 1px solid #e8ebf2;
        }

        .order-items th {
            color: var(--navy);
            background: #f8f9fc;
            font-size: 13px;
        }

        .order-items td {
            color: #566078;
        }

        .order-items input,
        .order-items select {
            width: 100%;
            padding: 10px;
            border: 1px solid #dce1eb;
            border-radius: 7px;
            font-size: 13px;
        }

        .btn-add {
            margin-top: 16px;
            padding: 10px 15px;
            border: none;
            border-radius: 7px;
            background: #e8edf7;
            color: var(--navy);
            font-weight: bold;
            cursor: pointer;
        }

        .btn-add:hover {
            background: #dce4f2;
        }

        .btn-remove {
            padding: 8px 11px;
            border: none;
            border-radius: 7px;
            background: #fee2e2;
            color: #b91c1c;
            cursor: pointer;
            font-weight: bold;
        }

        .order-total {
            margin-top: 24px;
            padding-top: 18px;
            border-top: 1px solid #e8ebf2;
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            font-size: 19px;
            font-weight: bold;
            color: var(--navy);
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        .btn-submit {
            padding: 11px 18px;
            border: none;
            border-radius: 7px;
            background: var(--navy);
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-submit:hover {
            background: #1d3158;
        }

        .btn-back {
            display: inline-block;
            padding: 11px 18px;
            border-radius: 7px;
            background: #e8ebf2;
            color: var(--navy);
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #778198;
            background: white;
            border-radius: 13px;
        }

        @media (max-width: 600px) {
            .admin-topbar {
                padding: 0 16px;
            }

            .main {
                padding: 25px 15px 35px;
            }

            .form-card {
                padding: 17px;
            }
        }
    </style>
</head>

<body>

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
           class="admin-menu-link active">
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

<main class="admin-main">

    <div class="admin-topbar">
        <div class="admin-topbar-title">Manajemen Pesanan</div>
        <div class="admin-topbar-role">Administrator</div>
    </div>

    <div class="main">

        <section class="page-header">
            <h1>Buat Pesanan Baru</h1>
            <p>Tambahkan pesanan pelanggan, termasuk pelanggan yang datang langsung ke laundry.</p>
        </section>

        <?php if ($error): ?>
            <div class="alert error">
                <?= adminOrderEscape($error) ?>
            </div>
        <?php endif; ?>

        <?php if (empty($services)): ?>

            <div class="empty">
                <h3>Belum Ada Layanan Aktif</h3>
                <p>Tambahkan layanan terlebih dahulu sebelum membuat pesanan.</p>
            </div>

        <?php else: ?>

            <form method="POST" action="index.php?page=admin-orders-store">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= adminOrderEscape($_SESSION['csrf_token'] ?? '') ?>"
                >

                <section class="form-card">

                    <h2 class="section-title">Informasi Pelanggan</h2>

                    <div class="form-group">
                        <label for="nama_pelanggan">Nama Pelanggan</label>

                        <input
                            type="text"
                            name="nama_pelanggan"
                            id="nama_pelanggan"
                            placeholder="Masukkan nama pelanggan"
                            maxlength="100"
                            required
                        >
                    </div>

                    <h2 class="section-title">Detail Layanan</h2>

                    <div class="table-wrapper">
                        <table class="order-items">

                            <thead>
                                <tr>
                                    <th>Layanan</th>
                                    <th>Jumlah</th>
                                    <th>Harga</th>
                                    <th>Subtotal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody id="order-items-body"></tbody>

                        </table>
                    </div>

                    <button
                        type="button"
                        class="btn-add"
                        id="addOrderItem"
                    >
                        + Tambah Layanan
                    </button>

                    <div class="order-total">
                        <span>Total:</span>
                        <span id="order-total">Rp 0</span>
                    </div>

                    <div class="form-actions">

                        <button type="submit" class="btn-submit">
                            Simpan Pesanan
                        </button>

                        <a href="index.php?page=admin-orders" class="btn-back">
                            Kembali
                        </a>

                    </div>

                </section>

            </form>

        <?php endif; ?>

    </div>

</main>

<script>
    const sidebarToggle = document.getElementById('sidebarToggle');
    const toggleIcon = document.getElementById('toggleIcon');

    sidebarToggle.addEventListener('click', function () {
        document.body.classList.toggle('sidebar-collapsed');

        const isCollapsed =
            document.body.classList.contains('sidebar-collapsed');

        toggleIcon.textContent = isCollapsed ? '»' : '«';

        sidebarToggle.querySelector('.admin-toggle-text').textContent =
            isCollapsed ? 'Perbesar Sidebar' : 'Perkecil Sidebar';
    });

    const orderServices = <?= json_encode(
        $services,
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
    ) ?>;

    let orderItemCount = 0;

    function formatRupiah(value) {
        return 'Rp ' + Number(value).toLocaleString('id-ID');
    }

    function escapeHtml(value) {
        return String(value).replace(/[&<>"']/g, character => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[character]);
    }

    function addOrderItem() {
        const tbody = document.getElementById('order-items-body');
        const row = document.createElement('tr');

        const options = orderServices.map(service => `
            <option value="${escapeHtml(service.id_layanan)}">
                ${escapeHtml(service.nama)}
            </option>
        `).join('');

        row.innerHTML = `
            <td>
                <select name="items[${orderItemCount}][id_layanan]"
                        class="service-select"
                        required>
                    <option value="">-- Pilih Layanan --</option>
                    ${options}
                </select>
            </td>

            <td>
                <input type="number"
                       name="items[${orderItemCount}][jumlah]"
                       class="quantity-input"
                       min="0.01"
                       step="0.01"
                       value="1"
                       required>
            </td>

            <td class="price-cell">Rp 0</td>

            <td class="subtotal-cell">Rp 0</td>

            <td>
                <button type="button"
                        class="btn-remove"
                        onclick="removeOrderItem(this)">
                    Hapus
                </button>
            </td>
        `;

        tbody.appendChild(row);

        row.querySelector('.service-select')
            .addEventListener('change', calculateOrderTotal);

        row.querySelector('.quantity-input')
            .addEventListener('input', calculateOrderTotal);

        orderItemCount++;

        calculateOrderTotal();
    }

    function removeOrderItem(button) {
        button.closest('tr').remove();
        calculateOrderTotal();
    }

    function calculateOrderTotal() {
        const rows = document.querySelectorAll('#order-items-body tr');
        let total = 0;

        rows.forEach(row => {
            const serviceId = row.querySelector('.service-select').value;

            const quantity = parseFloat(
                row.querySelector('.quantity-input').value
            ) || 0;

            const service = orderServices.find(item =>
                String(item.id_layanan) === String(serviceId)
            );

            const price = service ? Number(service.harga) : 0;
            const subtotal = price * quantity;

            row.querySelector('.price-cell').textContent =
                formatRupiah(price);

            row.querySelector('.subtotal-cell').textContent =
                formatRupiah(subtotal);

            total += subtotal;
        });

        document.getElementById('order-total').textContent =
            formatRupiah(total);
    }

    document.getElementById('addOrderItem')?.addEventListener(
        'click',
        addOrderItem
    );

    // Tambahkan satu baris layanan saat halaman pertama dibuka.
    if (orderServices.length > 0) {
        addOrderItem();
    }
</script>

</body>
</html>
