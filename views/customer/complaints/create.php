
<?php
$orders = $orders ?? [];

function complaintCreateEscape(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$error = $_SESSION['error'] ?? '';
unset($_SESSION['error']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajukan Komplain - Onyx's Laundry</title>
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

        .form-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
        }

        h1 {
            color: #101d3a;
            margin-bottom: 8px;
        }

        .description {
            color: #778198;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            color: #101d3a;
            font-weight: bold;
            margin-bottom: 8px;
        }

        select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #dce1eb;
            border-radius: 8px;
            font: inherit;
            box-sizing: border-box;
        }

        textarea {
            min-height: 150px;
            resize: vertical;
        }

        .hint {
            color: #778198;
            font-size: 13px;
            margin-top: 7px;
        }

        .btn {
            background: #f5c542;
            color: #101d3a;
            border: 0;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            background: #fee2e2;
            color: #991b1b;
        }
    </style>
</head>

<body>

<main class="container main">

    <a href="index.php?page=customer-complaints" class="back">
        &larr; Kembali ke Komplain Saya
    </a>

    <section class="form-card">

        <h1>Ajukan Komplain</h1>

        <p class="description">
            Sampaikan keluhan atau masalah terkait layanan Onyx's Laundry.
        </p>

        <?php if ($error): ?>
            <div class="alert">
                <?= complaintCreateEscape($error) ?>
            </div>
        <?php endif; ?>

        <form action="index.php?page=customer-complaint-store" method="POST">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= complaintCreateEscape($_SESSION['csrf_token'] ?? '') ?>"
            >

            <div class="form-group">
                <label for="id_pesanan">Pesanan Terkait</label>

                <select name="id_pesanan" id="id_pesanan">
                    <option value="">Tidak terkait pesanan tertentu</option>

                    <?php foreach ($orders as $order): ?>
                        <option value="<?= complaintCreateEscape($order['id_pesanan']) ?>">
                            <?= complaintCreateEscape($order['kode_pesanan']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <p class="hint">
                    Pilih pesanan jika komplain berkaitan dengan transaksi tertentu.
                </p>
            </div>

            <div class="form-group">
                <label for="isi">Isi Komplain</label>

                <textarea
                    name="isi"
                    id="isi"
                    placeholder="Tuliskan keluhan atau masalah yang ingin disampaikan..."
                    required
                ></textarea>
            </div>

            <button type="submit" class="btn">
                Kirim Komplain
            </button>

        </form>

    </section>

</main>

</body>
</html>
