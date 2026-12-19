
<?php
/** @var array $orders */

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>

<style>
.order-container {
    padding: 25px;
    color: #172554;
}

.order-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 25px;
    flex-wrap: wrap;
}

.order-header h2 {
    margin: 0;
    color: #172554;
}

.order-button {
    display: inline-block;
    padding: 11px 18px;
    background: #facc15;
    color: #172554;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 600;
}

.order-table-wrapper {
    overflow-x: auto;
    background: white;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.06);
}

.order-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 850px;
}

.order-table th,
.order-table td {
    padding: 14px;
    text-align: left;
    border-bottom: 1px solid #e5e7eb;
}

.order-table th {
    background: #172554;
    color: white;
}

.order-table tr:hover {
    background: #f8fafc;
}

.order-status {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 20px;
    background: #e0e7ff;
    color: #1e3a8a;
    font-size: 12px;
    font-weight: 600;
}

.order-payment {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 20px;
    background: #fef3c7;
    color: #92400e;
    font-size: 12px;
    font-weight: 600;
}

.order-detail-link {
    color: #1d4ed8;
    text-decoration: none;
    font-weight: 600;
}

.order-empty {
    padding: 30px;
    text-align: center;
    color: #64748b;
}
</style>

<div class="order-container">

    <div class="order-header">
        <div>
            <h2>Manajemen Pesanan</h2>
            <p>Daftar seluruh transaksi pesanan laundry.</p>
        </div>

        <a href="index.php?page=admin-orders-create" class="order-button">
            + Buat Pesanan
        </a>
    </div>

    <div class="order-table-wrapper">

        <table class="order-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode Pesanan</th>
                    <th>Pelanggan</th>
                    <th>Tanggal Pesan</th>
                    <th>Total Biaya</th>
                    <th>Status</th>
                    <th>Pembayaran</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php if (empty($orders)): ?>

                    <tr>
                        <td colspan="8" class="order-empty">
                            Belum ada data pesanan.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($orders as $index => $item): ?>

                        <tr>
                            <td><?= $index + 1 ?></td>

                            <td>
                                <strong><?= e($item['kode_pesanan']) ?></strong>
                            </td>

                            <td><?= e($item['nama_pelanggan']) ?></td>

                            <td>
                                <?= e(date('d-m-Y H:i', strtotime($item['tanggal_pesan']))) ?>
                            </td>

                            <td>
                                Rp <?= number_format((float) $item['total_biaya'], 0, ',', '.') ?>
                            </td>

                            <td>
                                <span class="order-status">
                                    <?= e($item['status']) ?>
                                </span>
                            </td>

                            <td>
                                <span class="order-payment">
                                    <?= e($item['status_bayar']) ?>
                                </span>
                            </td>

                            <td>
                                <a
                                    class="order-detail-link"
                                    href="index.php?page=admin-orders-detail&id=<?= urlencode($item['id_pesanan']) ?>"
                                >
                                    Detail
                                </a>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>
        </table>

    </div>

</div>
