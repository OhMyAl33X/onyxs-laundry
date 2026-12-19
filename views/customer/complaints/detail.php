
<?php
$complaint = $complaint ?? [];

function complaintDetailEscape(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$statusColors = [
    'Diajukan' => '#fff3cd',
    'Diproses' => '#cfe2ff',
    'Selesai' => '#d1fae5',
    'Ditolak' => '#fee2e2'
];

$statusColor = $statusColors[$complaint['status_penanganan']] ?? '#e8ebf2';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Komplain - Onyx's Laundry</title>
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        body {
            background: #f4f6fb;
            min-height: 100vh;
        }

        .main {
            max-width: 750px;
            padding: 45px 20px;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #101d3a;
            text-decoration: none;
        }

        .detail-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
        }

        h1 {
            color: #101d3a;
            margin-bottom: 25px;
        }

        .detail-item {
            padding: 17px 0;
            border-bottom: 1px solid #e8ebf2;
        }

        .detail-item:last-child {
            border-bottom: none;
        }

        .detail-item strong {
            display: block;
            color: #101d3a;
            margin-bottom: 8px;
        }

        .detail-item p {
            color: #566078;
            margin: 0;
            line-height: 1.6;
        }

        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }
    </style>
</head>

<body>

<main class="container main">

    <a href="index.php?page=customer-complaints" class="back">
        &larr; Kembali ke Komplain Saya
    </a>

    <section class="detail-card">

        <h1>Detail Komplain</h1>

        <div class="detail-item">
            <strong>ID Komplain</strong>
            <p><?= complaintDetailEscape($complaint['id_komplain']) ?></p>
        </div>

        <div class="detail-item">
            <strong>Kode Pesanan</strong>
            <p>
                <?= complaintDetailEscape(
                    $complaint['kode_pesanan'] ?? 'Tidak terkait pesanan tertentu'
                ) ?>
            </p>
        </div>

        <div class="detail-item">
            <strong>Tanggal Pengajuan</strong>
            <p><?= complaintDetailEscape($complaint['waktu_pengajuan']) ?></p>
        </div>

        <div class="detail-item">
            <strong>Isi Komplain</strong>
            <p><?= nl2br(complaintDetailEscape($complaint['isi'])) ?></p>
        </div>

        <div class="detail-item">
            <strong>Status Penanganan</strong>

            <span
                class="status"
                style="background: <?= complaintDetailEscape($statusColor) ?>;"
            >
                <?= complaintDetailEscape($complaint['status_penanganan']) ?>
            </span>
        </div>

    </section>

</main>

</body>
</html>
