
<?php
$complaints = $complaints ?? [];

function complaintIndexEscape(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$success = $_SESSION['success'] ?? '';
$error = $_SESSION['error'] ?? '';

unset($_SESSION['success'], $_SESSION['error']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Komplain Saya - Onyx's Laundry</title>
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        body {
            background: #f4f6fb;
            min-height: 100vh;
        }

        .main {
            padding: 45px 0;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .page-header h1 {
            color: #101d3a;
            margin-bottom: 5px;
        }

        .page-header p {
            color: #778198;
        }

        .btn {
            display: inline-block;
            background: #f5c542;
            color: #101d3a;
            padding: 11px 17px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }

        .table-wrapper {
            background: white;
            border-radius: 13px;
            padding: 20px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #e8ebf2;
        }

        th {
            color: #101d3a;
            background: #f8f9fc;
        }

        td {
            color: #566078;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            background: #fff3cd;
            color: #856404;
            font-size: 12px;
            font-weight: bold;
        }

        .detail-link {
            color: #1d4ed8;
            text-decoration: none;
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

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #101d3a;
            text-decoration: none;
        }
    </style>
</head>

<body>

<main class="container main">

    <a href="index.php?page=dashboard-pelanggan" class="back">
        &larr; Kembali ke Dashboard
    </a>

    <section class="page-header">
        <div>
            <h1>Komplain Saya</h1>
            <p>Lihat dan pantau pengajuan komplain laundry kamu.</p>
        </div>

        <a href="index.php?page=customer-complaint-create" class="btn">
            + Ajukan Komplain
        </a>
    </section>

    <?php if ($success): ?>
        <div class="alert success">
            <?= complaintIndexEscape($success) ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert error">
            <?= complaintIndexEscape($error) ?>
        </div>
    <?php endif; ?>

    <section class="table-wrapper">

        <?php if (empty($complaints)): ?>

            <div class="empty">
                <h3>Belum Ada Komplain</h3>
                <p>Kamu belum pernah mengajukan komplain.</p>
            </div>

        <?php else: ?>

            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Pesanan</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($complaints as $index => $complaint): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>

                            <td>
                                <?= complaintIndexEscape(
                                    $complaint['kode_pesanan'] ?? 'Tidak terkait pesanan'
                                ) ?>
                            </td>

                            <td>
                                <?= complaintIndexEscape(
                                    $complaint['waktu_pengajuan']
                                ) ?>
                            </td>

                            <td>
                                <span class="status">
                                    <?= complaintIndexEscape(
                                        $complaint['status_penanganan']
                                    ) ?>
                                </span>
                            </td>

                            <td>
                                <a
                                    class="detail-link"
                                    href="index.php?page=customer-complaint-detail&id=<?= urlencode($complaint['id_komplain']) ?>"
                                >
                                    Lihat Detail
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        <?php endif; ?>

    </section>

</main>

</body>
</html>
