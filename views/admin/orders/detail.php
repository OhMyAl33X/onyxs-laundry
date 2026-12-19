
<?php
/** @var array $order */
/** @var array $details */

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>

<style>
.order-detail-container {
    max-width: 1000px;
    padding: 25px;
    color: #172554;
}

.order-detail-card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.06);
    margin-top: 20px;
}

.order-detail-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
}

.order-detail-item {
    padding: 12px;
    background: #f8fafc;
    border-radius: 8px;
}

.order-detail-item small {
    display: block;
    color: #64748b;
    margin-bottom: 6px;
}

.order-detail-item strong {
    overflow-wrap: anywhere;
}

.order-detail-table-wrapper {
    overflow-x: auto;
}

.order-detail-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 600px;
    margin-top: 15px;
}

.order-detail-table th,
.order-detail-table td {
    padding: 13px;
    border-bottom: 1px solid #e5e7eb;
    text-align: left;
}

.order-detail-table th {
    background: #172554;
    color: white;
}

.order-detail-total {
    text-align: right;
    font-size: 20px;
    font-weight: 700;
    margin-top: 20px;
}

.order-detail-status {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 20px;
    background: #e0e7ff;
    color: #1e3a8a;
    font-weight: 600;
    font-size: 13px;
}

.order-detail-payment {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 20px;
    background: #fef3c7;
    color: #92400e;
    font-weight: 600;
    font-size: 13px;
}

.order-detail-back {
    display: inline-block;
    margin-top: 20px;
    padding: 11px 18px;
    background: #facc15;
    color: #172554;
    text-decoration: none;
    border-radius: 7px;
    font-weight: 600;
}

.order-detail-empty {
    padding: 20px;
    text-align: center;
    color: #64748b;
}

@media (max-width: 600px) {
    .order-detail-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="order-detail-container">

    <h2>Detail Pesanan</h2>
    <p>Informasi lengkap transaksi laundry.</p>

    <div class="order-detail-card">

        <h3>Informasi Pesanan</h3>

        <div class="order-detail-grid">

            <div class="order-detail-item">
                <small>Kode Pesanan</small>
                <strong><?= e($order['kode_pesanan']) ?></strong>
            </div>

            <div class="order-detail-item">
                <small>Tanggal Pesan</small>
                <strong>
                    <?= e(date('d-m-Y H:i', strtotime($order['tanggal_pesan']))) ?>
                </strong>
            </div>

            <div class="order-detail-item">
                <small>Estimasi Selesai</small>
                <strong>
                    <?= $order['estimasi_selesai']
                        ? e(date('d-m-Y H:i', strtotime($order['estimasi_selesai'])))
                        : 'Belum ditentukan' ?>
                </strong>
            </div>

            <div class="order-detail-item">
                <small>Status Pengerjaan</small>
                <span class="order-detail-status">
                    <?= e($order['status']) ?>
                </span>
            </div>

            <div class="order-detail-item">
                <small>Status Pembayaran</small>
                <span class="order-detail-payment">
                    <?= e($order['status_bayar']) ?>
                </span>
            </div>

        </div>

        <h3 style="margin-top: 30px;">Informasi Pelanggan</h3>

        <div class="order-detail-grid">

            <div class="order-detail-item">
                <small>Nama Pelanggan</small>
                <strong><?= e($order['nama_pelanggan']) ?></strong>
            </div>

            <div class="order-detail-item">
                <small>Nomor Kontak</small>
                <strong><?= e($order['no_kontak']) ?></strong>
            </div>

            <div class="order-detail-item" style="grid-column: 1 / -1;">
                <small>Alamat</small>
                <strong><?= e($order['alamat'] ?? '-') ?></strong>
            </div>

        </div>

        <h3 style="margin-top: 30px;">Rincian Layanan</h3>

        <div class="order-detail-table-wrapper">

            <table class="order-detail-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Layanan</th>
                        <th>Jumlah</th>
                        <th>Harga</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (empty($details)): ?>

                        <tr>
                            <td colspan="5" class="order-detail-empty">
                                Belum ada rincian layanan.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($details as $index => $item): ?>

                            <tr>
                                <td><?= $index + 1 ?></td>

                                <td><?= e($item['nama_layanan']) ?></td>

                                <td>
                                    <?= e($item['jumlah']) ?>
                                    <?= e($item['satuan']) ?>
                                </td>

                                <td>
                                    Rp <?= number_format(
                                        (float) $item['harga_saat_pesan'],
                                        0,
                                        ',',
                                        '.'
                                    ) ?>
                                </td>

                                <td>
                                    Rp <?= number_format(
                                        (float) $item['subtotal'],
                                        0,
                                        ',',
                                        '.'
                                    ) ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <div class="order-detail-total">
            Total Biaya:
            Rp <?= number_format(
                (float) $order['total_biaya'],
                0,
                ',',
                '.'
            ) ?>
        </div>

    </div>

    <a href="index.php?page=admin-orders" class="order-detail-back">
        Kembali ke Daftar Pesanan
    </a>

</div>
