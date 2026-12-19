
<?php

$errorMessage = $_SESSION['flash_error'] ?? '';
unset($_SESSION['flash_error']);

$csrfToken = $_SESSION['csrf_token'] ?? '';

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Onyx's Laundry</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        :root {
            --navy: #101d3a;
            --yellow: #f5c542;
            --muted: #778198;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
            background: #f4f6fb;
            overflow: hidden;
        }

        .login-page {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1.05fr .95fr;
            opacity: 1;
            transform: translateY(0) scale(1);
            transition:
                opacity .3s ease,
                transform .3s ease;
        }

        body.page-leaving .login-page {
            opacity: 0;
            transform: translateY(-12px) scale(.985);
            pointer-events: none;
        }

        .login-showcase {
            min-height: 100vh;
            position: relative;
            overflow: hidden;
            padding: 45px 7%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: white;
            background:
                radial-gradient(circle at 80% 20%, rgba(245,197,66,.17), transparent 30%),
                linear-gradient(145deg, #172d52, #0b162d);
            animation: showcaseEnter .7s ease both;
        }

        .login-showcase::before,
        .login-showcase::after {
            content: "";
            position: absolute;
            border: 1px solid rgba(255,255,255,.09);
            border-radius: 50%;
            pointer-events: none;
        }

        .login-showcase::before {
            width: 550px;
            height: 550px;
            right: -250px;
            top: -180px;
        }

        .login-showcase::after {
            width: 400px;
            height: 400px;
            right: -170px;
            bottom: -190px;
        }

        .showcase-brand {
            display: flex;
            align-items: center;
            gap: 13px;
            position: relative;
            z-index: 2;
            font-weight: 800;
            letter-spacing: 1px;
            font-size: 15px;
        }

        .showcase-logo {
            width: 45px;
            height: 45px;
            border-radius: 13px;
            display: grid;
            place-items: center;
            background: var(--yellow);
            color: var(--navy);
            font-size: 25px;
        }

        .showcase-content {
            position: relative;
            z-index: 2;
            max-width: 520px;
            animation: contentEnter .8s .1s both;
        }

        .showcase-label {
            display: inline-block;
            color: var(--yellow);
            font-size: 11px;
            letter-spacing: 2px;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .showcase-content h1 {
            color: white;
            font-size: clamp(38px, 5vw, 62px);
            line-height: 1.12;
            letter-spacing: -2px;
            margin: 0 0 22px;
        }

        .showcase-content h1 span {
            color: var(--yellow);
        }

        .showcase-content p {
            color: #c3cede;
            font-size: 15px;
            line-height: 1.9;
            max-width: 430px;
        }

        .showcase-decoration {
            margin-top: 35px;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .decoration-item {
            padding: 12px 16px;
            border-radius: 12px;
            border: 1px solid rgba(255,255,255,.13);
            background: rgba(255,255,255,.07);
            color: #e0e7f1;
            font-size: 12px;
        }

        .showcase-footer {
            position: relative;
            z-index: 2;
            color: #9eacc2;
            font-size: 12px;
        }

        .login-panel {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 45px;
            background: #f7f8fc;
            animation: loginEnter .7s cubic-bezier(.22,1,.36,1) both;
        }

        .login-container {
            width: 100%;
            max-width: 410px;
        }

        .login-heading {
            margin-bottom: 35px;
        }

        .login-heading .eyebrow {
            display: inline-block;
            color: #a17a13;
            background: #fff2c8;
            border-radius: 30px;
            padding: 8px 13px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
            margin-bottom: 18px;
        }

        .login-heading h2 {
            color: var(--navy);
            font-size: 34px;
            letter-spacing: -1px;
            margin: 0 0 10px;
        }

        .login-heading p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.7;
            margin: 0;
        }

        .login-error {
            background: #fff0f0;
            color: #b42318;
            border: 1px solid #ffd5d2;
            padding: 13px 15px;
            border-radius: 10px;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 22px;
        }

        .login-form label {
            display: block;
            color: #27334b;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .input-group {
            margin-bottom: 22px;
        }

        .login-form input {
            width: 100%;
            height: 51px;
            padding: 0 15px;
            border: 1px solid #e0e5ef;
            border-radius: 11px;
            background: white;
            color: var(--navy);
            font-size: 14px;
            outline: none;
            transition: .25s ease;
        }

        .login-form input:focus {
            border-color: var(--navy);
            box-shadow: 0 0 0 4px rgba(16,29,58,.07);
        }

        .login-form input::placeholder {
            color: #aab2c0;
        }

        .login-button {
            width: 100%;
            height: 52px;
            border: none;
            border-radius: 11px;
            background: var(--yellow);
            color: var(--navy);
            font-size: 14px;
            font-weight: 800;
            cursor: pointer;
            transition: .25s ease;
            box-shadow: 0 8px 20px rgba(245,197,66,.2);
        }

        .login-button:hover:not(:disabled) {
            background: #ffda69;
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(245,197,66,.3);
        }

        .login-button:active {
            transform: scale(.98);
        }

        .login-button:disabled {
            cursor: wait;
            opacity: .75;
        }

        .back-home {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #7b8598;
            font-size: 13px;
            text-decoration: none;
            margin-top: 27px;
            transition: .25s;
        }

        .back-home:hover {
            color: var(--navy);
            transform: translateX(-4px);
        }

        @keyframes showcaseEnter {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes loginEnter {
            from {
                opacity: 0;
                transform: translateX(45px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes contentEnter {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 850px) {
            .login-page {
                grid-template-columns: .85fr 1.15fr;
            }

            .login-showcase {
                padding: 35px 25px;
            }

            .login-panel {
                padding: 30px;
            }

            .showcase-content h1 {
                font-size: 40px;
            }

            .showcase-decoration {
                flex-direction: column;
            }
        }

        @media (max-width: 650px) {
            body {
                overflow-y: auto;
            }

            .login-page {
                display: flex;
                flex-direction: column;
            }

            .login-showcase {
                min-height: 290px;
                padding: 25px;
            }

            .showcase-content {
                margin: 45px 0 30px;
            }

            .showcase-content h1 {
                font-size: 36px;
            }

            .showcase-content p {
                font-size: 13px;
            }

            .showcase-decoration,
            .showcase-footer {
                display: none;
            }

            .login-panel {
                min-height: 570px;
                padding: 45px 25px;
            }

            .login-heading h2 {
                font-size: 30px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>

<div class="login-page">

    <section class="login-showcase">

        <div class="showcase-brand">
            <span class="showcase-logo">O</span>
            <span>ONYX'S LAUNDRY</span>
        </div>

        <div class="showcase-content">
            <span class="showcase-label">FRESH CLOTHES, FRESH START</span>

            <h1>
                Pakaian Bersih,<br>
                Hidup Lebih <span>Mudah.</span>
            </h1>

            <p>
                Semua kebutuhan laundry dalam satu sistem.
                Kelola pesanan, pantau proses pengerjaan,
                dan lihat informasi pembayaran dengan lebih praktis.
            </p>

            <div class="showcase-decoration">
                <div class="decoration-item">✓ Pemesanan Praktis</div>
                <div class="decoration-item">◷ Status Terpantau</div>
                <div class="decoration-item">▤ Informasi Terorganisasi</div>
            </div>
        </div>

        <div class="showcase-footer">
            © <?= date("Y") ?> Onyx's Laundry. All rights reserved.
        </div>

    </section>

    <section class="login-panel">

        <main class="login-container">

            <div class="login-heading">
                <span class="eyebrow">SELAMAT DATANG KEMBALI</span>

                <h2>Masuk ke akun</h2>

                <p>
                    Silakan masukkan username dan password
                    untuk melanjutkan ke sistem Onyx's Laundry.
                </p>
            </div>

            <?php if ($errorMessage !== ''): ?>
                <div class="login-error">
                    <?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <form
                class="login-form"
                action="index.php?page=login"
                method="POST"
            >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                >

                <div class="input-group">
                    <label for="username">Username</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Masukkan username"
                        autocomplete="username"
                        maxlength="50"
                        required
                    >
                </div>

                <div class="input-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <button type="submit" class="login-button">
                    Masuk ke Sistem →
                </button>

            </form>

            <a href="index.php" class="back-home">
                <span>←</span> Kembali ke Beranda
            </a>

        </main>

    </section>

</div>

<script>
    // Animasi saat kembali ke homepage.
    document.querySelectorAll('.back-home').forEach((link) => {
        link.addEventListener('click', function(event) {
            if (
                event.ctrlKey ||
                event.metaKey ||
                event.shiftKey ||
                event.altKey
            ) {
                return;
            }

            event.preventDefault();

            document.body.classList.add('page-leaving');

            setTimeout(() => {
                window.location.href = this.href;
            }, 300);
        });
    });

    // Animasi keluar saat form login dikirim.
    const loginForm = document.querySelector('.login-form');

    loginForm.addEventListener('submit', function(event) {
        if (!this.checkValidity()) {
            return;
        }

        event.preventDefault();

        const submitButton = this.querySelector('button[type="submit"]');

        submitButton.disabled = true;
        submitButton.textContent = 'Memproses login...';

        document.body.classList.add('page-leaving');

        setTimeout(() => {
            this.submit();
        }, 300);
    });
</script>

</body>
</html>
