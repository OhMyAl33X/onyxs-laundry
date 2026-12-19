
<?php

require_once __DIR__ . '/../Models/CustomerService.php';

class CustomerServiceController
{
    /**
     * Menampilkan daftar layanan untuk pelanggan.
     */
    public static function index(PDO $pdo): void
    {
        $services = CustomerService::getActiveServices($pdo);

        require __DIR__ . '/../../views/customer/services/index.php';
    }
}
