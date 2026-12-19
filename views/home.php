
<?php
$pageTitle = "Onyx's Laundry";
$csrfToken = $_SESSION['csrf_token'] ?? '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        :root {
            --home-navy: #101d3a;
            --home-blue: #1c3158;
            --home-yellow: #f5c542;
            --home-bg: #f7f8fc;
        }

        html { scroll-behavior: smooth; }

        body {
            margin: 0;
            background: var(--home-bg);
            color: var(--home-navy);
            overflow-x: hidden;
        }

        * { box-sizing: border-box; }

        .site-shell {
            position: relative;
            min-height: 100vh;
            background: var(--home-bg);
            z-index: 1;
        }

        .site-shell.login-open {
            pointer-events: none;
        }

        .navbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(255,255,255,.9);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(16,29,58,.07);
        }

        .navbar-content { min-height: 78px; }

        .brand {
            text-decoration: none;
            color: var(--home-navy);
            font-weight: 800;
            letter-spacing: .5px;
        }

        .brand-icon {
            background: var(--home-yellow);
            color: var(--home-navy);
            border-radius: 14px;
            box-shadow: 0 6px 15px rgba(245,197,66,.3);
        }

        .navigation a {
            color: #657087;
            font-weight: 600;
            transition: .25s;
        }

        .navigation a:hover { color: var(--home-navy); }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 13px 22px;
            border-radius: 10px;
            font-weight: 700;
            text-decoration: none;
            transition: transform .25s, box-shadow .25s, background .25s;
        }

        .button:hover { transform: translateY(-3px); }

        .button-primary {
            background: var(--home-yellow);
            color: var(--home-navy);
            box-shadow: 0 8px 20px rgba(245,197,66,.25);
        }

        .button-primary:hover {
            background: #ffda69;
            box-shadow: 0 12px 25px rgba(245,197,66,.35);
        }

        .button-outline {
            background: white;
            color: var(--home-navy);
            border: 1px solid #e3e7ef;
        }

        .button-outline:hover {
            border-color: var(--home-yellow);
            box-shadow: 0 8px 20px rgba(16,29,58,.08);
        }

        .hero {
            position: relative;
            padding: 100px 0 110px;
            overflow: hidden;
            background:
                radial-gradient(circle at 80% 30%, rgba(245,197,66,.16), transparent 27%),
                linear-gradient(135deg,#f7f8fc 0%,#eef2fa 100%);
        }

        .hero::before {
            content: "";
            position: absolute;
            width: 420px;
            height: 420px;
            border: 1px solid rgba(16,29,58,.06);
            border-radius: 50%;
            top: -220px;
            right: -100px;
        }

        .hero-content {
            display: grid;
            grid-template-columns: 1.05fr .95fr;
            align-items: center;
            gap: 65px;
        }

        .hero-text {
            position: relative;
            z-index: 2;
            animation: enterLeft .8s ease both;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: #9a7414;
            background: #fff4d2;
            padding: 9px 14px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.4px;
        }

        .eyebrow::before {
            content: "";
            width: 7px;
            height: 7px;
            background: var(--home-yellow);
            border-radius: 50%;
        }

        .hero-text h1 {
            font-size: clamp(42px,5vw,67px);
            line-height: 1.1;
            letter-spacing: -2.5px;
            margin: 25px 0 20px;
            color: var(--home-navy);
        }

        .hero-text h1 span { color: #d5a51d; }

        .hero-text p {
            max-width: 490px;
            color: #737e93;
            font-size: 16px;
            line-height: 1.9;
            margin-bottom: 30px;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 13px;
        }

        .hero-visual {
            min-height: 410px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: enterRight .9s ease both;
        }

        .visual-circle {
            width: 340px;
            height: 340px;
            border-radius: 50%;
            background: linear-gradient(145deg,#182d52,#0c1830);
            position: relative;
            box-shadow: 0 30px 70px rgba(16,29,58,.22);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .visual-circle::before {
            content: "";
            position: absolute;
            width: 270px;
            height: 270px;
            border: 1px solid rgba(255,255,255,.16);
            border-radius: 50%;
        }

        .washing-machine {
            width: 170px;
            height: 225px;
            border-radius: 24px;
            background: linear-gradient(145deg,#fff,#dce3ed);
            box-shadow: 12px 18px 30px rgba(0,0,0,.18);
            display: flex;
            flex-direction: column;
            align-items: center;
            padding-top: 18px;
            position: relative;
            z-index: 2;
        }

        .machine-panel {
            width: 125px;
            height: 25px;
            background: #e8edf4;
            border-radius: 7px;
            display: flex;
            align-items: center;
            justify-content: space-around;
            margin-bottom: 13px;
        }

        .machine-button {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: #aeb9ca;
        }

        .machine-screen {
            width: 85px;
            height: 85px;
            border-radius: 50%;
            border: 9px solid #9ba9bd;
            background: linear-gradient(135deg,#b5d4e8,#fff,#d5e5ed);
            box-shadow: inset 0 0 15px rgba(16,29,58,.15);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
        }

        .machine-bottom {
            width: 120px;
            height: 7px;
            background: #c7d0de;
            border-radius: 10px;
            margin-top: 17px;
        }

        .floating-card {
            position: absolute;
            background: white;
            padding: 15px 18px;
            border-radius: 14px;
            box-shadow: 0 12px 35px rgba(16,29,58,.12);
            z-index: 3;
            animation: float 4s ease-in-out infinite;
        }

        .floating-card strong {
            display: block;
            font-size: 13px;
            color: var(--home-navy);
        }

        .floating-card small {
            color: #8791a4;
            font-size: 11px;
        }

        .floating-one { top: 65px; right: 0; }
        .floating-two {
            bottom: 65px;
            left: 0;
            animation-delay: 1s;
        }

        .trust-strip {
            background: white;
            border-bottom: 1px solid #edf0f5;
            padding: 25px 0;
        }

        .trust-content {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 55px;
            color: #7d879a;
            font-size: 13px;
            font-weight: 700;
        }

        .trust-item {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .trust-item span {
            color: #c59a23;
            font-size: 20px;
        }

        .section { padding: 95px 0; }

        .section-heading {
            text-align: center;
            max-width: 600px;
            margin: 0 auto 48px;
        }

        .section-heading h2 {
            font-size: clamp(29px,4vw,39px);
            line-height: 1.2;
            letter-spacing: -1px;
            color: var(--home-navy);
            margin: 18px 0 12px;
        }

        .section-heading p {
            color: #7b8598;
            line-height: 1.8;
            font-size: 14px;
        }

        .services, .steps { background: white; }

        .service-grid {
            display: grid;
            grid-template-columns: repeat(3,1fr);
            gap: 22px;
        }

        .service-card {
            padding: 30px;
            background: #fafbfe;
            border: 1px solid #edf0f5;
            border-radius: 18px;
            transition: .3s ease;
            position: relative;
            overflow: hidden;
        }

        .service-card::after {
            content: "";
            position: absolute;
            width: 100px;
            height: 100px;
            background: rgba(245,197,66,.12);
            border-radius: 50%;
            right: -45px;
            bottom: -45px;
            transition: .3s;
        }

        .service-card:hover {
            transform: translateY(-9px);
            border-color: #f0d37d;
            box-shadow: 0 18px 40px rgba(16,29,58,.08);
        }

        .service-card:hover::after { transform: scale(1.5); }

        .service-icon {
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            background: #fff1c4;
            color: #9a7414;
            font-size: 17px;
            font-weight: 800;
            margin-bottom: 23px;
        }

        .service-card h3 {
            font-size: 19px;
            margin: 0 0 12px;
            color: var(--home-navy);
        }

        .service-card p {
            color: #7b8598;
            font-size: 14px;
            line-height: 1.8;
            margin: 0;
        }

        .advantages { background: var(--home-bg); }

        .advantage-content {
            display: grid;
            grid-template-columns: .9fr 1.1fr;
            gap: 70px;
            align-items: center;
        }

        .advantage-visual {
            min-height: 340px;
            background: linear-gradient(145deg,#14294c,#0b172e);
            border-radius: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 45px rgba(16,29,58,.16);
        }

        .advantage-visual::before,
        .advantage-visual::after {
            content: "";
            position: absolute;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 50%;
        }

        .advantage-visual::before {
            width: 280px;
            height: 280px;
        }

        .advantage-visual::after {
            width: 210px;
            height: 210px;
        }

        .advantage-visual strong {
            color: var(--home-yellow);
            font-size: 100px;
            z-index: 2;
            font-weight: 900;
        }

        .advantage-text h2 {
            font-size: clamp(28px,4vw,38px);
            line-height: 1.25;
            margin: 20px 0;
            letter-spacing: -1px;
        }

        .advantage-text > p {
            color: #7b8598;
            line-height: 1.8;
            font-size: 14px;
        }

        .advantage-list {
            display: grid;
            gap: 18px;
            margin-top: 28px;
        }

        .advantage-item {
            display: flex;
            gap: 15px;
            align-items: flex-start;
        }

        .check-icon {
            min-width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff1c4;
            color: #9a7414;
            border-radius: 9px;
            font-weight: 800;
        }

        .advantage-item strong {
            display: block;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .advantage-item p {
            margin: 0;
            color: #8791a4;
            font-size: 13px;
            line-height: 1.6;
        }

        .step-grid {
            display: grid;
            grid-template-columns: repeat(3,1fr);
            gap: 25px;
        }

        .step-card {
            text-align: center;
            padding: 25px;
        }

        .step-number {
            width: 58px;
            height: 58px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--home-navy);
            color: var(--home-yellow);
            font-size: 21px;
            font-weight: 800;
            margin: 0 auto 20px;
            box-shadow: 0 8px 20px rgba(16,29,58,.15);
        }

        .step-card h3 { font-size: 17px; margin-bottom: 10px; }

        .step-card p {
            color: #7b8598;
            font-size: 13px;
            line-height: 1.8;
        }

        .cta-section {
            padding: 35px 0 90px;
            background: white;
        }

        .cta-box {
            background: linear-gradient(120deg,#101d3a,#263e67);
            border-radius: 24px;
            padding: 55px 45px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 30px;
            position: relative;
            overflow: hidden;
        }

        .cta-box::after {
            content: "";
            position: absolute;
            width: 250px;
            height: 250px;
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 50%;
            right: 18%;
            top: -130px;
        }

        .cta-box h2 {
            color: white;
            font-size: clamp(25px,3vw,34px);
            margin: 0 0 12px;
        }

        .cta-box p {
            color: #c3cede;
            font-size: 14px;
            margin: 0;
        }

        .cta-box .button {
            position: relative;
            z-index: 2;
            white-space: nowrap;
        }

        .footer {
            background: #0b162d;
            color: white;
            padding: 30px 0;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .footer p, .footer span {
            color: #aab5c8;
            font-size: 12px;
            margin: 0;
        }

        .reveal {
            opacity: 0;
            transform: translateY(25px);
            transition: opacity .7s ease, transform .7s ease;
        }

        .reveal.show {
            opacity: 1;
            transform: translateY(0);
        }

        @keyframes enterLeft {
            from { opacity: 0; transform: translateX(-30px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes enterRight {
            from { opacity: 0; transform: translateX(30px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes float {
            0%,100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        /* BACKDROP LOGIN */

        .login-backdrop {
            position: fixed;
            inset: 0;
            z-index: 1999;
            background: rgba(7,17,37,.45);
            opacity: 0;
            visibility: hidden;
            transition: opacity .7s ease, visibility 0s linear .7s;
        }

        .login-backdrop.active {
            opacity: 1;
            visibility: visible;
            transition: opacity .7s ease, visibility 0s;
        }

        /* PANEL LOGIN */

        .login-panel {
            position: fixed;
            z-index: 2000;
            top: 0;
            right: 0;
            width: 430px;
            max-width: 100%;
            height: 100vh;
            height: 100dvh;
            background: white;
            padding: 35px 42px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            overflow-y: auto;
            transform: translateX(105%);
            visibility: hidden;
            box-shadow: -15px 0 50px rgba(16,29,58,.08);
            transition:
                transform .7s cubic-bezier(.22,1,.36,1),
                visibility 0s linear .7s;
        }

        .login-panel.active {
            transform: translateX(0);
            visibility: visible;
            transition:
                transform .7s cubic-bezier(.22,1,.36,1),
                visibility 0s;
        }

        .login-close {
            position: absolute;
            top: 22px;
            right: 25px;
            width: 42px;
            height: 42px;
            border: none;
            border-radius: 50%;
            background: #f1f3f7;
            color: var(--home-navy);
            font-size: 27px;
            cursor: pointer;
            transition: .25s;
        }

        .login-close:hover {
            background: #fff1c4;
            transform: rotate(90deg);
        }

        .panel-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--home-navy);
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 55px;
        }

        .panel-brand strong { color: #d5a51d; }

        .panel-logo {
            width: 43px;
            height: 43px;
            background: var(--home-yellow);
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            box-shadow: 0 6px 15px rgba(245,197,66,.25);
        }

        .panel-content h2 {
            font-size: 35px;
            color: var(--home-navy);
            margin: 20px 0 10px;
        }

        .panel-description {
            font-size: 14px;
            line-height: 1.8;
            color: #778198;
            margin-bottom: 30px;
        }

        .panel-error {
            background: #fff0f0;
            color: #b42318;
            border: 1px solid #ffd5d2;
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .panel-form {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .panel-form label {
            color: #27334b;
            font-size: 13px;
            font-weight: 700;
            margin-top: 8px;
        }

        .panel-form input {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid #e1e5ed;
            border-radius: 10px;
            font-size: 14px;
            outline: none;
            background: #fafbfe;
            transition: .25s;
        }

        .panel-form input:focus {
            border-color: #d5a51d;
            background: white;
            box-shadow: 0 0 0 4px rgba(245,197,66,.13);
        }

        .panel-submit {
            width: 100%;
            border: none;
            border-radius: 10px;
            background: var(--home-yellow);
            color: var(--home-navy);
            padding: 15px;
            font-size: 14px;
            font-weight: 800;
            cursor: pointer;
            margin-top: 18px;
            transition: .25s;
        }

        .panel-submit:hover {
            background: #e5b52f;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(245,197,66,.25);
        }

        .panel-submit span { margin-left: 8px; }

        .panel-footer {
            margin-top: 35px;
            color: #a0a8b7;
            font-size: 11px;
            text-align: center;
        }

        @media (max-width: 850px) {
            .hero-content, .advantage-content {
                grid-template-columns: 1fr;
                gap: 35px;
            }

            .hero { padding: 75px 0; }
            .hero-visual { min-height: 370px; }

            .service-grid, .step-grid {
                grid-template-columns: 1fr 1fr;
            }

            .advantage-visual { min-height: 280px; }

            .cta-box {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @media (max-width: 600px) {
            .navbar-content {
                flex-wrap: wrap;
                gap: 12px;
                padding: 14px 0;
            }

            .navigation {
                order: 3;
                width: 100%;
                justify-content: center;
                gap: 20px;
            }

            .navigation a { font-size: 12px; }
            .hero { padding: 60px 0; }

            .hero-text h1 { letter-spacing: -1.5px; }
            .hero-visual { min-height: 310px; }

            .visual-circle {
                width: 260px;
                height: 260px;
            }

            .washing-machine { transform: scale(.82); }
            .floating-one { right: -5px; top: 25px; }
            .floating-two { left: -5px; bottom: 25px; }

            .floating-card { padding: 11px 13px; }

            .service-grid, .step-grid {
                grid-template-columns: 1fr;
            }

            .section { padding: 70px 0; }
            .trust-content { gap: 20px; }

            .cta-box { padding: 35px 25px; }

            .footer-content {
                justify-content: center;
                text-align: center;
            }

            .login-panel {
                width: 88vw;
                padding: 30px 25px;
            }

            .panel-brand { margin-bottom: 40px; }
            .panel-content h2 { font-size: 29px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
                scroll-behavior: auto !important;
            }
        }
    </style>
</head>

<body>

<div class="site-shell" id="siteShell">

    <header class="navbar">
        <div class="container navbar-content">

            <a href="index.php" class="brand">
                <span class="brand-icon">O</span>
                <span>ONYX'S <strong>LAUNDRY</strong></span>
            </a>

            <nav class="navigation">
                <a href="#beranda">Beranda</a>
                <a href="#layanan">Layanan</a>
                <a href="#tentang">Tentang Kami</a>
            </nav>

            <div class="hero-actions">
                <a href="#login" class="button button-outline open-login">
                    Login <span>→</span>
                </a>
            </div>

        </div>
    </header>

    <main>

        <section class="hero" id="beranda">
            <div class="container hero-content">

                <div class="hero-text">
                    <span class="eyebrow">SOLUSI LAUNDRY ANDA</span>

                    <h1>
                        Pakaian Bersih,<br>
                        Hidup Lebih <span>Mudah.</span>
                    </h1>

                    <p>
                        Nikmati pengalaman mengelola laundry yang lebih praktis.
                        Pesan layanan, pantau proses pencucian, dan periksa
                        pembayaran dalam satu sistem.
                    </p>

                    <div class="hero-actions">
                        <a href="#layanan" class="button button-primary">
                            Jelajahi Layanan <span>→</span>
                        </a>

                        <a href="#login" class="button button-outline open-login">
                            Masuk ke Sistem
                        </a>
                    </div>
                </div>

                <div class="hero-visual">
                    <div class="visual-circle">
                        <div class="washing-machine">
                            <div class="machine-panel">
                                <span class="machine-button"></span>
                                <span class="machine-button"></span>
                                <span class="machine-button"></span>
                            </div>

                            <div class="machine-screen">✦</div>
                            <div class="machine-bottom"></div>
                        </div>
                    </div>

                    <div class="floating-card floating-one">
                        <strong>✦ Pakaian Lebih Terawat</strong>
                        <small>Perawatan yang praktis</small>
                    </div>

                    <div class="floating-card floating-two">
                        <strong>✓ Pesanan Terpantau</strong>
                        <small>Pantau status laundry Anda</small>
                    </div>
                </div>

            </div>
        </section>

        <section class="trust-strip">
            <div class="container trust-content">
                <div class="trust-item"><span>✓</span> Pemesanan Praktis</div>
                <div class="trust-item"><span>◷</span> Status Terpantau</div>
                <div class="trust-item"><span>▤</span> Informasi Pembayaran</div>
            </div>
        </section>

        <section class="services section" id="layanan">
            <div class="container">

                <div class="section-heading reveal">
                    <span class="eyebrow">LAYANAN KAMI</span>
                    <h2>Perawatan pakaian lebih praktis</h2>
                    <p>
                        Pilih layanan yang sesuai dengan kebutuhan
                        perawatan pakaian sehari-hari Anda.
                    </p>
                </div>

                <div class="service-grid">
                    <article class="service-card reveal">
                        <div class="service-icon">01</div>
                        <h3>Cuci Reguler</h3>
                        <p>Layanan pencucian pakaian untuk kebutuhan sehari-hari.</p>
                    </article>

                    <article class="service-card reveal">
                        <div class="service-icon">02</div>
                        <h3>Cuci dan Setrika</h3>
                        <p>Pakaian dicuci, dikeringkan, dan disetrika agar siap digunakan.</p>
                    </article>

                    <article class="service-card reveal">
                        <div class="service-icon">03</div>
                        <h3>Setrika</h3>
                        <p>Perawatan pakaian melalui proses penyetrikaan yang rapi.</p>
                    </article>
                </div>

            </div>
        </section>

        <section class="advantages section" id="tentang">
            <div class="container advantage-content">

                <div class="advantage-visual reveal">
                    <strong>O</strong>
                </div>

                <div class="advantage-text reveal">
                    <span class="eyebrow">TENTANG ONYX'S LAUNDRY</span>

                    <h2>Lebih dari sekadar mencuci pakaian.</h2>

                    <p>
                        Onyx's Laundry merupakan sistem layanan laundry
                        yang dirancang untuk memudahkan pengelolaan pesanan,
                        pembayaran, dan pemantauan proses pencucian
                        secara terorganisasi.
                    </p>

                    <div class="advantage-list">
                        <div class="advantage-item">
                            <div class="check-icon">✓</div>
                            <div>
                                <strong>Pemesanan Lebih Mudah</strong>
                                <p>Pelanggan dapat membuat pesanan melalui sistem.</p>
                            </div>
                        </div>

                        <div class="advantage-item">
                            <div class="check-icon">✓</div>
                            <div>
                                <strong>Pemantauan Status</strong>
                                <p>Proses pengerjaan laundry dapat dipantau.</p>
                            </div>
                        </div>

                        <div class="advantage-item">
                            <div class="check-icon">✓</div>
                            <div>
                                <strong>Informasi Terorganisasi</strong>
                                <p>Informasi pesanan dan pembayaran tersimpan dalam sistem.</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <section class="steps section">
            <div class="container">

                <div class="section-heading reveal">
                    <span class="eyebrow">CARA KERJA</span>
                    <h2>Mulai laundry dengan mudah</h2>
                    <p>Tiga langkah sederhana untuk menggunakan sistem Onyx's Laundry.</p>
                </div>

                <div class="step-grid">
                    <article class="step-card reveal">
                        <div class="step-number">01</div>
                        <h3>Masuk ke Sistem</h3>
                        <p>Login menggunakan akun yang telah diberikan untuk mengakses layanan.</p>
                    </article>

                    <article class="step-card reveal">
                        <div class="step-number">02</div>
                        <h3>Buat Pesanan</h3>
                        <p>Pilih layanan laundry dan masukkan informasi pesanan Anda.</p>
                    </article>

                    <article class="step-card reveal">
                        <div class="step-number">03</div>
                        <h3>Pantau Pesanan</h3>
                        <p>Periksa status pengerjaan dan informasi pembayaran melalui sistem.</p>
                    </article>
                </div>

            </div>
        </section>

        <section class="cta-section">
            <div class="container">
                <div class="cta-box reveal">
                    <div>
                        <h2>Siap menggunakan Onyx's Laundry?</h2>
                        <p>Masuk ke sistem dan mulai kelola kebutuhan laundry Anda.</p>
                    </div>

                    <a href="#login" class="button button-primary open-login">
                        Masuk Sekarang <span>→</span>
                    </a>
                </div>
            </div>
        </section>

    </main>

    <footer class="footer">
        <div class="container footer-content">
            <p>© <?= date("Y") ?> Onyx's Laundry. All rights reserved.</p>
            <span>Fresh Clothes, Fresh Start.</span>
        </div>
    </footer>

</div>

<div class="login-backdrop" id="loginBackdrop"></div>

<aside
    class="login-panel"
    id="loginPanel"
    aria-label="Panel login"
    aria-hidden="true"
    inert
>
    <button
        type="button"
        class="login-close"
        id="closeLogin"
        aria-label="Tutup panel login"
    >&times;</button>

    <div class="panel-brand">
        <div class="panel-logo">O</div>
        <span>ONYX'S <strong>LAUNDRY</strong></span>
    </div>

    <div class="panel-content">

        <span class="eyebrow">WELCOME BACK</span>

        <h2>Selamat Datang!</h2>

        <p class="panel-description">
            Masuk ke akun Anda untuk mengakses layanan Onyx's Laundry.
        </p>

        <form
            action="index.php?page=login"
            method="POST"
            class="panel-form"
        >
            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
            >

            <label for="panelUsername">Username</label>
            <input
                type="text"
                id="panelUsername"
                name="username"
                placeholder="Masukkan username"
                autocomplete="username"
                maxlength="50"
                required
            >

            <label for="panelPassword">Password</label>
            <input
                type="password"
                id="panelPassword"
                name="password"
                placeholder="Masukkan password"
                autocomplete="current-password"
                required
            >

            <button type="submit" class="panel-submit">
                Masuk ke Akun <span>→</span>
            </button>
        </form>

        <p class="panel-footer">
            Onyx's Laundry · Fresh Clothes, Fresh Start.
        </p>

    </div>
</aside>

<script>
    // Animasi elemen saat masuk area layar.
    const revealElements = document.querySelectorAll('.reveal');

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('show');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        revealElements.forEach((element) => observer.observe(element));
    } else {
        revealElements.forEach((element) => element.classList.add('show'));
    }

    // Kontrol panel login.
    const siteShell = document.getElementById('siteShell');
    const loginPanel = document.getElementById('loginPanel');
    const loginBackdrop = document.getElementById('loginBackdrop');
    const closeLogin = document.getElementById('closeLogin');
    const usernameInput = document.getElementById('panelUsername');

    let previousFocus = null;

    function openLogin() {
        previousFocus = document.activeElement;

        siteShell.classList.add('login-open');
        loginPanel.classList.add('active');
        loginBackdrop.classList.add('active');

        loginPanel.removeAttribute('inert');
        loginPanel.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';

        setTimeout(() => usernameInput.focus(), 450);
    }

    function hideLogin() {
        siteShell.classList.remove('login-open');
        loginPanel.classList.remove('active');
        loginBackdrop.classList.remove('active');

        loginPanel.setAttribute('inert', '');
        loginPanel.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';

        if (previousFocus && typeof previousFocus.focus === 'function') {
            previousFocus.focus();
        }
    }

    document.querySelectorAll('.open-login').forEach((button) => {
        button.addEventListener('click', (event) => {
            event.preventDefault();
            openLogin();
        });
    });

    closeLogin.addEventListener('click', hideLogin);
    loginBackdrop.addEventListener('click', hideLogin);

    document.addEventListener('keydown', (event) => {
        if (
            event.key === 'Escape' &&
            loginPanel.classList.contains('active')
        ) {
            hideLogin();
        }
    });
</script>

</body>
</html>
