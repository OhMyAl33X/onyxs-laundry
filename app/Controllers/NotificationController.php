
<?php

require_once __DIR__ . '/../Models/Notification.php';

class NotificationController
{
    /**
     * Menampilkan daftar notifikasi milik pelanggan.
     */
    public static function index(PDO $pdo): void
    {
        $user = Auth::user();

        $notifications = Notification::getAllByCustomer(
            $pdo,
            $user['id_pengguna']
        );

        require __DIR__ . '/../../views/customer/notifications/index.php';
    }
}
