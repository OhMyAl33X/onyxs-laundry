
<?php
$success = $_SESSION['flash_success'] ?? '';
$error = $_SESSION['flash_error'] ?? '';

unset($_SESSION['flash_success'], $_SESSION['flash_error']);

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pelanggan - Onyx's Laundry</title>
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        .customer-page {
            max-width: 1150px;
            margin: 40px auto;
            padding: 0 24px;
            color: #14213d;
        }

        .customer-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .customer-header h1 {
            margin-bottom: 8px;
        }

        .customer-header p {
            color: #718096;
            margin: 0;
        }

        .customer-btn {
            display: inline-block;
            padding: 11px 18px;
            border-radius: 8px;
            background: #f5c542;
            color: #14213d;
            text-decoration: none;
            font-weight: bold;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .customer-btn:hover {
            background: #eab52e;
        }

        .customer-btn-secondary {
            background: #e9edf5;
            color: #14213d;
        }

        .customer-btn-danger {
            background: #fee2e2;
            color: #b91c1c;
        }

        .customer-alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        .customer-success {
            background: #dcfce7;
            color: #166534;
        }

        .customer-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .customer-table-wrapper {
            overflow-x: auto;
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
        }

        .customer-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        .customer-table th,
        .customer-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }

        .customer-table th {
            background: #14213d;
            color: white;
        }

        .customer-table tr:last-child td {
            border-bottom: none;
        }

        .customer-actions {
            display: flex;
            gap: 7px;
            flex-wrap: wrap;
        }

        .customer-actions .customer-btn {
            padding: 7px 11px;
            font-size: 12px;
        }

        .customer-empty {
            text-align: center !important;
            color: #718096;
            padding: 35px !important;
        }

        .customer-back {
            display: inline-block;
            margin-bottom: 20px;
            color: #14213d;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="customer-page">

    <a href="index.php?page=dashboard-admin" class="customer-back">
        &larr; Kembali ke Dashboard
    </a>

    <div class="customer-header">
        <div>
            <h1>Data Pelanggan</h1>
            <p>Kelola informasi pelanggan Onyx's Laundry.</p>
        </div>

        <a href="index.php?page=admin-customers-create"
           class="customer-btn">
            + Tambah Pelanggan
        </a>
    </div>

    <?php if ($success): ?>
        <div class="customer-alert customer-success">
            <?= e($success) ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="customer-alert customer-error">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <div class="customer-table-wrapper">
        <table class="customer-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Pelanggan</th>
                    <th>Username</th>
                    <th>Nomor Kontak</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if (empty($customers)): ?>

                    <tr>
                        <td colspan="6" class="customer-empty">
                            Belum ada data pelanggan.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($customers as $index => $customer): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>

                            <td><?= e($customer['nama']) ?></td>

                            <td><?= e($customer['username']) ?></td>

                            <td><?= e($customer['no_kontak']) ?></td>

                            <td><?= e($customer['alamat'] ?? '-') ?></td>

                            <td>
                                <div class="customer-actions">

                                    <a href="index.php?page=admin-customers-detail&id=<?= urlencode($customer['id_pengguna']) ?>"
                                       class="customer-btn customer-btn-secondary">
                                        Detail
                                    </a>

                                    <a href="index.php?page=admin-customers-edit&id=<?= urlencode($customer['id_pengguna']) ?>"
                                       class="customer-btn">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          action="index.php?page=admin-customers-delete"
                                          onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?');">

                                        <input type="hidden"
                                               name="csrf_token"
                                               value="<?= e($_SESSION['csrf_token'] ?? '') ?>">

                                        <input type="hidden"
                                               name="id_pengguna"
                                               value="<?= e($customer['id_pengguna']) ?>">

                                        <button type="submit"
                                                class="customer-btn customer-btn-danger">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
