
<?php

// Memulai session
session_start();

// Memuat helper autentikasi
require_once __DIR__ . '/../app/Helpers/Auth.php';

// Membuat token CSRF jika belum tersedia
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Memuat daftar route
$routes = require __DIR__ . '/../routes/web.php';

// Mengambil halaman dari URL
$page = $_GET['page'] ?? 'home';

if (!is_string($page)) {
    http_response_code(400);
    exit('Permintaan halaman tidak valid.');
}

// Memproses logout menggunakan POST dan CSRF
if ($page === 'logout') {

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Metode permintaan tidak diizinkan.');
    }

    $csrfToken = $_POST['csrf_token'] ?? '';

    if (
        !is_string($csrfToken) ||
        !hash_equals($_SESSION['csrf_token'] ?? '', $csrfToken)
    ) {
        http_response_code(403);
        exit('Permintaan logout tidak valid.');
    }

    require_once __DIR__ . '/../app/Controllers/AuthController.php';

    AuthController::logout();
}

// Memproses login
if ($page === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {

    require_once __DIR__ . '/../config/database.php';
    require_once __DIR__ . '/../app/Controllers/AuthController.php';

    AuthController::login($pdo);
}

// Daftar halaman manajemen layanan admin
$servicePages = [
    'layanan',
    'layanan-tambah',
    'layanan-edit',
    'layanan-status'
];

// Memproses manajemen layanan admin
if (in_array($page, $servicePages, true)) {

    Auth::requireRole('admin');

    require_once __DIR__ . '/../config/database.php';
    require_once __DIR__ . '/../app/Controllers/ServiceController.php';

    if ($page === 'layanan') {

        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            http_response_code(405);
            exit('Metode permintaan tidak diizinkan.');
        }

        require __DIR__ . '/../views/admin/services.php';
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Metode permintaan tidak diizinkan.');
    }

    switch ($page) {

        case 'layanan-tambah':
            ServiceController::store($pdo);
            break;

        case 'layanan-edit':
            ServiceController::update($pdo);
            break;

        case 'layanan-status':
            ServiceController::toggle($pdo);
            break;
    }

    exit;
}

// Daftar halaman dashboard berdasarkan peran
$protectedRoutes = [
    'dashboard-pelanggan' => 'pelanggan',
    'dashboard-admin' => 'admin',
    'dashboard-petugas' => 'petugas',
    'dashboard-pemilik' => 'pemilik'
];

// Memeriksa hak akses dashboard
if (isset($protectedRoutes[$page])) {
    Auth::requireRole($protectedRoutes[$page]);
}

// Jika pengguna sudah login dan membuka halaman login,
// arahkan kembali ke dashboard sesuai perannya.
if ($page === 'login' && Auth::user()) {

    $dashboardRoutes = [
        'pelanggan' => 'dashboard-pelanggan',
        'admin' => 'dashboard-admin',
        'petugas' => 'dashboard-petugas',
        'pemilik' => 'dashboard-pemilik'
    ];

    $role = Auth::user()['peran'];

    if (isset($dashboardRoutes[$role])) {
        header('Location: index.php?page=' . $dashboardRoutes[$role]);
        exit;
    }
}

// Daftar halaman layanan pelanggan
$customerServicePages = [
    'customer-services'
];

// Memproses halaman layanan pelanggan
if (in_array($page, $customerServicePages, true)) {

    Auth::requireRole('pelanggan');

    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        http_response_code(405);
        exit('Metode permintaan tidak diizinkan.');
    }

    require_once __DIR__ . '/../config/database.php';
    require_once __DIR__ . '/../app/Controllers/CustomerServiceController.php';

    CustomerServiceController::index($pdo);

    exit;
}

// Daftar halaman pemesanan pelanggan
$customerOrderActions = [
    'customer-order-create',
    'customer-order-store',
    'customer-orders',
    'customer-order-detail'
];

// Memproses pemesanan pelanggan
if (in_array($page, $customerOrderActions, true)) {

    Auth::requireRole('pelanggan');

    require_once __DIR__ . '/../config/database.php';
    require_once __DIR__ . '/../app/Controllers/CustomerOrderController.php';

    switch ($page) {

        case 'customer-order-create':

            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                http_response_code(405);
                exit('Metode permintaan tidak diizinkan.');
            }

            CustomerOrderController::create($pdo);
            exit;

        case 'customer-order-store':

            CustomerOrderController::store($pdo);
            exit;

        case 'customer-orders':

            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                http_response_code(405);
                exit('Metode permintaan tidak diizinkan.');
            }

            CustomerOrderController::index($pdo);
            exit;

        case 'customer-order-detail':

            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                http_response_code(405);
                exit('Metode permintaan tidak diizinkan.');
            }

            CustomerOrderController::detail($pdo);
            exit;
    }
}

// Daftar halaman notifikasi pelanggan
$notificationActions = [
    'customer-notifications'
];

// Memproses halaman notifikasi pelanggan
if (in_array($page, $notificationActions, true)) {

    Auth::requireRole('pelanggan');

    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        http_response_code(405);
        exit('Metode permintaan tidak diizinkan.');
    }

    require_once __DIR__ . '/../config/database.php';
    require_once __DIR__ . '/../app/Controllers/NotificationController.php';

    NotificationController::index($pdo);

    exit;
}

// Daftar halaman manajemen pelanggan admin
$customerActions = [
    'admin-customers',
    'admin-customers-create',
    'admin-customers-edit',
    'admin-customers-detail',
    'admin-customers-store',
    'admin-customers-update',
    'admin-customers-delete'
];

// Memproses manajemen pelanggan admin
if (in_array($page, $customerActions, true)) {

    Auth::requireRole('admin');

    require_once __DIR__ . '/../config/database.php';
    require_once __DIR__ . '/../app/Controllers/CustomerController.php';

    switch ($page) {

        case 'admin-customers':
            CustomerController::index($pdo);
            break;

        case 'admin-customers-create':
            CustomerController::create();
            break;

        case 'admin-customers-edit':
            CustomerController::edit($pdo);
            break;

        case 'admin-customers-detail':
            CustomerController::detail($pdo);
            break;

        case 'admin-customers-store':
            CustomerController::store($pdo);
            break;

        case 'admin-customers-update':
            CustomerController::update($pdo);
            break;

        case 'admin-customers-delete':
            CustomerController::delete($pdo);
            break;
    }

    exit;
}

// Daftar halaman manajemen pesanan admin
$orderActions = [
    'admin-orders',
    'admin-orders-create',
    'admin-orders-store',
    'admin-orders-detail'
];

// Memproses manajemen pesanan admin
if (in_array($page, $orderActions, true)) {

    Auth::requireRole('admin');

    require_once __DIR__ . '/../config/database.php';
    require_once __DIR__ . '/../app/Controllers/OrderController.php';

    switch ($page) {

        case 'admin-orders':

            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                http_response_code(405);
                exit('Metode permintaan tidak diizinkan.');
            }

            OrderController::index($pdo);
            break;

        case 'admin-orders-create':

            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                http_response_code(405);
                exit('Metode permintaan tidak diizinkan.');
            }

            OrderController::create($pdo);
            break;

        case 'admin-orders-store':
            OrderController::store($pdo);
            break;

        case 'admin-orders-detail':

            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                http_response_code(405);
                exit('Metode permintaan tidak diizinkan.');
            }

            OrderController::detail($pdo);
            break;
    }

    exit;
}

// Daftar halaman manajemen status pesanan petugas
$staffOrderActions = [
    'staff-orders',
    'staff-order-detail',
    'staff-order-update'
];

// Memproses manajemen status pesanan petugas
if (in_array($page, $staffOrderActions, true)) {

    Auth::requireRole('petugas');

    require_once __DIR__ . '/../config/database.php';
    require_once __DIR__ . '/../app/Controllers/OrderStatusController.php';

    switch ($page) {

        case 'staff-orders':

            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                http_response_code(405);
                exit('Metode permintaan tidak diizinkan.');
            }

            OrderStatusController::index($pdo);
            break;

        case 'staff-order-detail':

            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                http_response_code(405);
                exit('Metode permintaan tidak diizinkan.');
            }

            OrderStatusController::detail($pdo);
            break;

        case 'staff-order-update':
            OrderStatusController::update($pdo);
            break;
    }

    exit;
}

// Daftar halaman manajemen pembayaran admin
$paymentActions = [
    'admin-payments',
    'admin-payment-search',
    'admin-payment-store'
];

// Memproses manajemen pembayaran admin
if (in_array($page, $paymentActions, true)) {

    Auth::requireRole('admin');

    require_once __DIR__ . '/../config/database.php';
    require_once __DIR__ . '/../app/Controllers/PaymentController.php';

    switch ($page) {

        case 'admin-payments':

            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                http_response_code(405);
                exit('Metode permintaan tidak diizinkan.');
            }

            PaymentController::index($pdo);
            break;

        case 'admin-payment-search':

            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                http_response_code(405);
                exit('Metode permintaan tidak diizinkan.');
            }

            PaymentController::search($pdo);
            break;

        case 'admin-payment-store':

            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                http_response_code(405);
                exit('Metode permintaan tidak diizinkan.');
            }

            PaymentController::store($pdo);
            break;
    }

    exit;
}

// Daftar halaman komplain pelanggan, admin, dan pemilik
$complaintActions = [
    'customer-complaints',
    'customer-complaint-create',
    'customer-complaint-store',
    'customer-complaint-detail',
    'admin-complaints',
    'admin-complaint-update',
    'owner-complaints'
];

// Memproses fitur komplain
if (in_array($page, $complaintActions, true)) {

    // Memeriksa hak akses berdasarkan halaman
    if (in_array($page, [
        'customer-complaints',
        'customer-complaint-create',
        'customer-complaint-store',
        'customer-complaint-detail'
    ], true)) {

        Auth::requireRole('pelanggan');

    } elseif ($page === 'owner-complaints') {

        Auth::requireRole('pemilik');

    } else {

        Auth::requireRole('admin');
    }

    require_once __DIR__ . '/../config/database.php';
    require_once __DIR__ . '/../app/Controllers/ComplaintController.php';

    switch ($page) {

        case 'customer-complaints':

            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                http_response_code(405);
                exit('Metode permintaan tidak diizinkan.');
            }

            ComplaintController::customerIndex($pdo);
            break;

        case 'customer-complaint-create':

            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                http_response_code(405);
                exit('Metode permintaan tidak diizinkan.');
            }

            ComplaintController::customerCreate($pdo);
            break;

        case 'customer-complaint-store':

            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                http_response_code(405);
                exit('Metode permintaan tidak diizinkan.');
            }

            ComplaintController::customerStore($pdo);
            break;

        case 'customer-complaint-detail':

            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                http_response_code(405);
                exit('Metode permintaan tidak diizinkan.');
            }

            ComplaintController::customerDetail($pdo);
            break;

        case 'admin-complaints':

            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                http_response_code(405);
                exit('Metode permintaan tidak diizinkan.');
            }

            ComplaintController::adminIndex($pdo);
            break;

        case 'admin-complaint-update':

            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                http_response_code(405);
                exit('Metode permintaan tidak diizinkan.');
            }

            ComplaintController::adminUpdateStatus($pdo);
            break;

        case 'owner-complaints':

            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                http_response_code(405);
                exit('Metode permintaan tidak diizinkan.');
            }

            ComplaintController::ownerIndex($pdo);
            break;
    }

    exit;
}

// Daftar halaman laporan dan ringkasan pemilik
$reportActions = [
    'owner-reports',
    'owner-summary',
    'owner-revenue',
    'owner-history'
];

// Memproses halaman pemilik
if ($page === 'dashboard-pemilik' || in_array($page, $reportActions, true)) {

    Auth::requireRole('pemilik');

    require_once __DIR__ . '/../config/database.php';
    require_once __DIR__ . '/../app/Controllers/ReportController.php';

    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        http_response_code(405);
        exit('Metode permintaan tidak diizinkan.');
    }

    if ($page === 'dashboard-pemilik') {
        ReportController::dashboard($pdo);
        exit;
    }

    switch ($page) {

        case 'owner-summary':
            ReportController::summary($pdo);
            break;

        case 'owner-revenue':
            ReportController::revenue($pdo);
            break;

        case 'owner-history':
            ReportController::history($pdo);
            break;

        case 'owner-reports':
            ReportController::index($pdo);
            break;
    }

    exit;
}

// Memeriksa ketersediaan route
if (!array_key_exists($page, $routes)) {

    http_response_code(404);

    echo '<!DOCTYPE html>';
    echo '<html lang="id">';
    echo '<head>';
    echo '<meta charset="UTF-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1.0">';
    echo '<title>404 - Halaman Tidak Ditemukan</title>';
    echo '</head>';

    echo '<body style="font-family: Arial; text-align: center; padding: 80px 20px;">';
    echo '<h1>404</h1>';
    echo '<h2>Halaman Tidak Ditemukan</h2>';
    echo '<p>Halaman yang kamu cari tidak tersedia.</p>';
    echo '<a href="index.php">Kembali ke Beranda</a>';
    echo '</body>';
    echo '</html>';

    exit;
}

// Memuat halaman
require $routes[$page];
