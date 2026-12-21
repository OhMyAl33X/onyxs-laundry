
<?php

$orders = $orders ?? [];
$order = $order ?? null;
$payments = $payments ?? [];

function paymentSearchEscape(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$success = $_SESSION['success'] ?? null;
$error = $_SESSION['error'] ?? null;

unset($_SESSION['success'], $_SESSION['error']);

$namaPelanggan = $_GET['nama_pelanggan'] ?? '';

$total = $order ? (float) $order['total_biaya'] : 0;
$dibayar = 0;

foreach ($payments as $payment) {
    if (($payment['status'] ?? '') === 'Berhasil') {
        $dibayar += (float) $payment['nominal'];
    }
}

$sisa = max(0, $total - $dibayar);

?>

<style>
.payment-modal-overlay {
    width: 100%;
}

.payment-search-panel {
    width: 100%;
    background: #f4f6fb;
    border-radius: 12px;
}

.payment-search-header {
    display: none;
}

.payment-search-content {
    padding: 0;
}

.payment-card {
    background: white;
    padding: 22px;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,.04);
    margin-bottom: 18px;
}

.payment-card:last-child {
    margin-bottom: 0;
}

.payment-card h3 {
    color: #172b4d;
    margin: 0 0 18px;
    font-size: 17px;
}

.payment-search-form {
    display: flex;
    gap: 12px;
    align-items: stretch;
}

.payment-search-form input,
.payment-form input {
    width: 100%;
    box-sizing: border-box;
    padding: 12px 14px;
    border: 1px solid #dce2eb;
    border-radius: 8px;
    font-size: 14px;
    outline: none;
    transition: border-color .2s, box-shadow .2s;
}

.payment-search-form input {
    min-width: 0;
    height: 46px;
    background: #ffffff;
}

.payment-search-form input::placeholder {
    color: #9aa5b5;
}

.payment-search-form input:focus,
.payment-form input:focus {
    border-color: #172b4d;
    box-shadow: 0 0 0 3px rgba(23, 43, 77, .08);
}

/* TOMBOL CARI PELANGGAN */

.payment-search-form .payment-search-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;

    flex: 0 0 175px;
    height: 46px;
    padding: 0 18px;

    border: 1px solid #172b4d;
    border-radius: 8px;

    background: #172b4d;
    color: #ffffff;

    font-family: inherit;
    font-size: 13px;
    font-weight: 600;
    letter-spacing: .2px;

    cursor: pointer;
    white-space: nowrap;

    box-shadow: 0 3px 8px rgba(23, 43, 77, .12);
    transition: background .2s ease,
                border-color .2s ease,
                color .2s ease,
                transform .2s ease,
                box-shadow .2s ease;
}

.payment-search-form .payment-search-btn i {
    font-size: 13px;
}

.payment-search-form .payment-search-btn:hover {
    background: #f4c542;
    border-color: #f4c542;
    color: #172b4d;
    box-shadow: 0 5px 12px rgba(23, 43, 77, .13);
    transform: translateY(-1px);
}

.payment-search-form .payment-search-btn:active {
    transform: translateY(0);
    box-shadow: none;
}

.payment-search-form .payment-search-btn:focus-visible {
    outline: 3px solid rgba(23, 43, 77, .2);
    outline-offset: 3px;
}

.payment-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 11px 17px;
    border: none;
    border-radius: 7px;
    background: #f4c542;
    color: #172b4d;
    font-weight: bold;
    font-size: 14px;
    text-decoration: none;
    cursor: pointer;
    white-space: nowrap;
    transition: background .2s, transform .2s, box-shadow .2s;
}

.payment-btn:hover {
    background: #e9b92e;
    box-shadow: 0 3px 8px rgba(23, 43, 77, .12);
}

.payment-btn:active {
    transform: scale(.98);
}

.payment-btn-dark {
    background: #172b4d;
    color: white;
}

.payment-btn-dark:hover {
    background: #243d66;
}

.payment-alert {
    padding: 13px 16px;
    border-radius: 8px;
    margin-bottom: 16px;
}

.payment-success {
    background: #dcfce7;
    color: #166534;
}

.payment-error {
    background: #fee2e2;
    color: #991b1b;
}

.payment-info-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 13px;
}

.payment-info-item {
    background: #f8fafc;
    padding: 15px;
    border-radius: 8px;
    min-width: 0;
}

.payment-info-item small {
    display: block;
    color: #718096;
    margin-bottom: 7px;
}

.payment-info-item strong {
    color: #172b4d;
    overflow-wrap: anywhere;
}

.payment-form {
    display: grid;
    gap: 14px;
}

.payment-form label {
    display: block;
    font-weight: bold;
    margin-bottom: 8px;
    color: #263248;
}

/* TOMBOL SIMPAN PEMBAYARAN */

.payment-form .payment-save-btn {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 10px !important;
    width: auto !important;
    min-width: 190px;
    max-width: fit-content;
    padding: 13px 24px !important;
    background: #172b4d !important;
    color: #ffffff !important;
    border: none !important;
    border-radius: 8px !important;
    font-family: inherit !important;
    font-size: 14px !important;
    font-weight: 600 !important;
    cursor: pointer !important;
    box-shadow: 0 4px 10px rgba(23, 43, 77, 0.15) !important;
    transition: all 0.25s ease !important;
}

.payment-form .payment-save-btn:hover {
    background: #29466f !important;
    color: #ffffff !important;
    box-shadow: 0 6px 15px rgba(23, 43, 77, 0.22) !important;
    transform: translateY(-2px);
}

.payment-form .payment-save-btn:active {
    transform: translateY(0);
}

.payment-form .payment-save-btn:focus-visible {
    outline: 3px solid rgba(23, 43, 77, 0.2);
    outline-offset: 3px;
}

/* RIWAYAT PEMBAYARAN */

.payment-table-wrapper {
    overflow-x: auto;
}

.payment-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 550px;
}

.payment-table th,
.payment-table td {
    padding: 13px;
    text-align: left;
    border-bottom: 1px solid #edf0f5;
    font-size: 13px;
}

.payment-table th {
    background: #f8fafc;
    color: #475569;
}

.payment-empty {
    text-align: center !important;
    color: #718096;
    padding: 25px !important;
}

.payment-status {
    display: inline-block;
    padding: 5px 9px;
    border-radius: 20px;
    background: #e0f2fe;
    color: #075985;
    font-size: 12px;
    font-weight: bold;
}

.payment-results {
    display: grid;
    gap: 10px;
}

.payment-result-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    padding: 15px;
    border: 1px solid #edf0f5;
    border-radius: 9px;
    flex-wrap: wrap;
}

.payment-result-info strong {
    display: block;
    color: #172b4d;
    margin-bottom: 5px;
}

.payment-result-info small {
    color: #718096;
    display: block;
    margin-top: 4px;
}

.payment-result-action {
    display: flex;
    align-items: center;
    gap: 12px;
}

@media (max-width: 700px) {
    .payment-info-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .payment-search-form {
        flex-direction: column;
    }

    .payment-search-form .payment-search-btn {
        flex: none;
        width: 100%;
    }

    .payment-result-item {
        align-items: flex-start;
    }
}

@media (max-width: 450px) {
    .payment-info-grid {
        grid-template-columns: 1fr;
    }

    .payment-card {
        padding: 16px;
    }
}
</style>

<div class="payment-modal-overlay">

    <div class="payment-search-panel">

        <div class="payment-search-content">

            <?php if ($success): ?>
                <div class="payment-alert payment-success">
                    <?= paymentSearchEscape($success) ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="payment-alert payment-error">
                    <?= paymentSearchEscape($error) ?>
                </div>
            <?php endif; ?>

            <?php if (!$order): ?>

                <div class="payment-card">

                    <h3>Cari Berdasarkan Nama Pelanggan</h3>

                    <form
                        action="index.php"
                        method="GET"
                        class="payment-search-form"
                    >

                        <input
                            type="hidden"
                            name="page"
                            value="admin-payment-search"
                        >

                        <input
                            type="text"
                            name="nama_pelanggan"
                            placeholder="Masukkan nama pelanggan..."
                            value="<?= paymentSearchEscape($namaPelanggan) ?>"
                            required
                        >

                        <button type="submit" class="payment-search-btn">
                            <i class="fas fa-search"></i>
                            <span>Cari Pelanggan</span>
                        </button>

                    </form>

                </div>

            <?php endif; ?>

            <?php if ($namaPelanggan !== '' && !$order): ?>

                <div class="payment-card">

                    <h3>Hasil Pencarian</h3>

                    <?php if (empty($orders)): ?>

                        <div class="payment-empty">
                            Pesanan dengan nama pelanggan tersebut tidak ditemukan.
                        </div>

                    <?php else: ?>

                        <div class="payment-results">

                            <?php foreach ($orders as $item): ?>

                                <div class="payment-result-item">

                                    <div class="payment-result-info">

                                        <strong>
                                            <?= paymentSearchEscape($item['nama_pelanggan']) ?>
                                        </strong>

                                        <small>
                                            Kode:
                                            <?= paymentSearchEscape($item['kode_pesanan']) ?>
                                        </small>

                                        <small>
                                            Tanggal:
                                            <?= paymentSearchEscape($item['tanggal_pesan']) ?>
                                        </small>

                                        <small>
                                            Total:
                                            Rp <?= number_format(
                                                (float) $item['total_biaya'],
                                                0,
                                                ',',
                                                '.'
                                            ) ?>
                                        </small>

                                    </div>

                                    <div class="payment-result-action">

                                        <span class="payment-status">
                                            <?= paymentSearchEscape($item['status_bayar']) ?>
                                        </span>

                                        <button
                                            type="button"
                                            class="payment-btn payment-btn-dark"
                                            data-payment-order-id="<?= paymentSearchEscape($item['id_pesanan']) ?>"
                                            data-payment-customer-name="<?= paymentSearchEscape($namaPelanggan) ?>"
                                        >
                                            Pilih
                                        </button>

                                    </div>

                                </div>

                            <?php endforeach; ?>

                        </div>

                    <?php endif; ?>

                </div>

            <?php endif; ?>

            <?php if ($order): ?>

                <div class="payment-card">

                    <h3>Informasi Pesanan</h3>

                    <div class="payment-info-grid">

                        <div class="payment-info-item">
                            <small>Kode Pesanan</small>
                            <strong>
                                <?= paymentSearchEscape($order['kode_pesanan']) ?>
                            </strong>
                        </div>

                        <div class="payment-info-item">
                            <small>Nama Pelanggan</small>
                            <strong>
                                <?= paymentSearchEscape($order['nama_pelanggan']) ?>
                            </strong>
                        </div>

                        <div class="payment-info-item">
                            <small>Total Tagihan</small>
                            <strong>
                                Rp <?= number_format($total, 0, ',', '.') ?>
                            </strong>
                        </div>

                        <div class="payment-info-item">
                            <small>Total Dibayar</small>
                            <strong>
                                Rp <?= number_format($dibayar, 0, ',', '.') ?>
                            </strong>
                        </div>

                        <div class="payment-info-item">
                            <small>Sisa Tagihan</small>
                            <strong>
                                Rp <?= number_format($sisa, 0, ',', '.') ?>
                            </strong>
                        </div>

                        <div class="payment-info-item">
                            <small>Status Pembayaran</small>
                            <strong>
                                <?= paymentSearchEscape($order['status_bayar']) ?>
                            </strong>
                        </div>

                    </div>

                </div>

                <?php if ($sisa > 0): ?>

                    <div class="payment-card">

                        <h3>Catat Pembayaran</h3>

                        <form
                            action="index.php?page=admin-payment-store"
                            method="POST"
                            class="payment-form"
                        >

                            <input
                                type="hidden"
                                name="csrf_token"
                                value="<?= paymentSearchEscape($_SESSION['csrf_token'] ?? '') ?>"
                            >

                            <input
                                type="hidden"
                                name="id_pesanan"
                                value="<?= paymentSearchEscape($order['id_pesanan']) ?>"
                            >

                            <div>

                                <label for="nominal">
                                    Nominal Pembayaran (Rp)
                                </label>

                                <input
                                    type="number"
                                    id="nominal"
                                    name="nominal"
                                    min="1"
                                    max="<?= (int) $sisa ?>"
                                    step="1"
                                    placeholder="Masukkan nominal pembayaran"
                                    required
                                >

                                <small style="color:#718096; display:block; margin-top:8px;">
                                    Maksimal pembayaran:
                                    Rp <?= number_format($sisa, 0, ',', '.') ?>
                                </small>

                            </div>

                            <button
                                type="submit"
                                class="payment-save-btn"
                            >
                                <i class="fas fa-save"></i>
                                Simpan Pembayaran
                            </button>

                        </form>

                    </div>

                <?php else: ?>

                    <div class="payment-card">

                        <div class="payment-alert payment-success">
                            Pesanan ini sudah lunas. Tidak ada tagihan tersisa.
                        </div>

                    </div>

                <?php endif; ?>

                <div class="payment-card">

                    <h3>Riwayat Pembayaran</h3>

                    <div class="payment-table-wrapper">

                        <table class="payment-table">

                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>ID Pembayaran</th>
                                    <th>Nominal</th>
                                    <th>Waktu Pembayaran</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php if (empty($payments)): ?>

                                    <tr>
                                        <td colspan="5" class="payment-empty">
                                            Belum ada pembayaran.
                                        </td>
                                    </tr>

                                <?php else: ?>

                                    <?php foreach ($payments as $index => $payment): ?>

                                        <tr>

                                            <td>
                                                <?= $index + 1 ?>
                                            </td>

                                            <td>
                                                <?= paymentSearchEscape($payment['id_pembayaran']) ?>
                                            </td>

                                            <td>
                                                Rp <?= number_format(
                                                    (float) $payment['nominal'],
                                                    0,
                                                    ',',
                                                    '.'
                                                ) ?>
                                            </td>

                                            <td>
                                                <?= paymentSearchEscape($payment['waktu_bayar']) ?>
                                            </td>

                                            <td>
                                                <?= paymentSearchEscape($payment['status']) ?>
                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                <?php endif; ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            <?php endif; ?>

        </div>

    </div>

</div>
