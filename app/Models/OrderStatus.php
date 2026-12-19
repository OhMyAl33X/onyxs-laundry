
<?php

require_once __DIR__ . '/../Services/NotificationService.php';

class OrderStatus
{
    private const STATUSES = [
        'Menunggu',
        'Dicuci',
        'Dikeringkan',
        'Disetrika',
        'Siap Diambil',
        'Diambil'
    ];

    public static function getAll(PDO $pdo): array
    {
        $query = $pdo->prepare(
            "SELECT
                ps.id_pesanan,
                ps.kode_pesanan,
                ps.tanggal_pesan,
                ps.estimasi_selesai,
                ps.total_biaya,
                ps.status,
                ps.status_bayar,
                pg.nama AS nama_pelanggan
            FROM pesanan ps
            INNER JOIN pelanggan pl
                ON ps.id_pelanggan = pl.id_pengguna
            INNER JOIN pengguna pg
                ON pl.id_pengguna = pg.id_pengguna
            ORDER BY ps.tanggal_pesan DESC"
        );

        $query->execute();
        return $query->fetchAll();
    }

    public static function getById(PDO $pdo, string $id): ?array
    {
        $query = $pdo->prepare(
            "SELECT
                ps.*,
                pg.nama AS nama_pelanggan,
                pl.no_kontak,
                pl.alamat
            FROM pesanan ps
            INNER JOIN pelanggan pl
                ON ps.id_pelanggan = pl.id_pengguna
            INNER JOIN pengguna pg
                ON pl.id_pengguna = pg.id_pengguna
            WHERE ps.id_pesanan = :id
            LIMIT 1"
        );

        $query->execute(['id' => $id]);
        $order = $query->fetch();

        return $order ?: null;
    }

    public static function getHistory(PDO $pdo, string $id): array
    {
        $query = $pdo->prepare(
            "SELECT
                id_riwayat,
                status,
                waktu_ubah,
                catatan
            FROM riwayat_status
            WHERE id_pesanan = :id
            ORDER BY waktu_ubah ASC, id_riwayat ASC"
        );

        $query->execute(['id' => $id]);

        return $query->fetchAll();
    }

    public static function getNextStatus(string $currentStatus): ?string
    {
        $position = array_search(
            $currentStatus,
            self::STATUSES,
            true
        );

        if ($position === false) {
            return null;
        }

        return self::STATUSES[$position + 1] ?? null;
    }

    public static function updateStatus(
        PDO $pdo,
        string $id,
        string $newStatus,
        ?string $catatan = null
    ): bool {

        if (!in_array($newStatus, self::STATUSES, true)) {
            throw new InvalidArgumentException(
                'Status pesanan tidak valid.'
            );
        }

        $pdo->beginTransaction();

        try {
            $queryOrder = $pdo->prepare(
                "SELECT id_pesanan, id_pelanggan, status
                 FROM pesanan
                 WHERE id_pesanan = :id
                 FOR UPDATE"
            );

            $queryOrder->execute(['id' => $id]);
            $order = $queryOrder->fetch();

            if (!$order) {
                throw new InvalidArgumentException(
                    'Pesanan tidak ditemukan.'
                );
            }

            $expectedStatus = self::getNextStatus($order['status']);

            if (
                $expectedStatus === null ||
                $newStatus !== $expectedStatus
            ) {
                throw new InvalidArgumentException(
                    'Perubahan status tidak sesuai urutan pengerjaan.'
                );
            }

            $queryUpdate = $pdo->prepare(
                "UPDATE pesanan
                 SET status = :status
                 WHERE id_pesanan = :id"
            );

            $queryUpdate->execute([
                'status' => $newStatus,
                'id' => $id
            ]);

            $queryHistory = $pdo->prepare(
                "INSERT INTO riwayat_status (
                    id_riwayat,
                    id_pesanan,
                    status,
                    waktu_ubah,
                    catatan
                ) VALUES (
                    :id_riwayat,
                    :id_pesanan,
                    :status,
                    NOW(),
                    :catatan
                )"
            );

            $queryHistory->execute([
                'id_riwayat' => 'RWT' . bin2hex(random_bytes(6)),
                'id_pesanan' => $id,
                'status' => $newStatus,
                'catatan' => $catatan
            ]);

            if ($newStatus === 'Siap Diambil') {
                NotificationService::createReadyNotification(
                    $pdo,
                    $id,
                    $order['id_pelanggan']
                );
            }

            $pdo->commit();

            return true;

        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $e;
        }
    }
}
