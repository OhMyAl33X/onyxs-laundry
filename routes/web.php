
<?php

return [
    'home' => __DIR__ . '/../views/home.php',

    'login' => __DIR__ . '/../views/auth/login.php',

    // Dashboard berdasarkan peran
    'dashboard-pelanggan' => __DIR__ . '/../views/customer/dashboard.php',
    'dashboard-admin' => __DIR__ . '/../views/admin/dashboard.php',
    'dashboard-petugas' => __DIR__ . '/../views/staff/dashboard.php',
    'dashboard-pemilik' => __DIR__ . '/../views/owner/dashboard.php',

    // Manajemen pembayaran
    'admin-payments' => __DIR__ . '/../views/admin/payments/index.php',
    'admin-payment-search' => __DIR__ . '/../views/admin/payments/search.php',

    // Komplain pelanggan
    'customer-complaints' => __DIR__ . '/../views/customer/complaints/index.php',
    'customer-complaint-create' => __DIR__ . '/../views/customer/complaints/create.php',
    'customer-complaint-detail' => __DIR__ . '/../views/customer/complaints/detail.php',

    // Komplain admin
    'admin-complaints' => __DIR__ . '/../views/admin/complaints/index.php',
];
