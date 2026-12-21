
<?php

class Payment
{
    /**
     * Mengambil daftar pesanan beserta total pembayaran.
     * Mendukung pesanan online dan offline.
     */
    public static function getAllOrders(PDO $pdo): array
    {
        $query = $pdo->prepare(
            "SELECT
                ps.id_pesanan,
                ps.kode_pesanan,
                ps.tanggal_pesan,
                ps.total_biaya,
                ps.status,
                ps.status_bayar,
                COALESCE(
                    pg.nama,
                    ps.nama_pelanggan,
                    'Pelanggan'
                ) AS nama_pelanggan,
                COALESCE(SUM(
                    CASE
                        WHEN pb.status = 'Berhasil'
                        THEN pb.nominal
                        ELSE 0
                    END
                ), 0) AS total_dibayar
            FROM pesanan ps
            LEFT JOIN pelanggan pl
                ON ps.id_pelanggan = pl.id_pengguna
            LEFT JOIN pengguna pg
                ON pl.id_pengguna = pg.id_pengguna
            LEFT JOIN pembayaran pb
                ON ps.id_pesanan = pb.id_pesanan
            GROUP BY
                ps.id_pesanan,
                ps.kode_pesanan,
                ps.tanggal_pesan,
                ps.total_biaya,
                ps.status,
                ps.status_bayar,
                pg.nama,
                ps.nama_pelanggan
            ORDER BY ps.tanggal_pesan DESC"
        );

        $query->execute();

        return $query->fetchAll();
    }

    /**
     * Mencari pesanan berdasarkan kode pesanan.
     * Tetap dipertahankan untuk kompatibilitas.
     */
    public static function getOrderByCode(
        PDO $pdo,
        string $kodePesanan
    ): ?array {
        $query = $pdo->prepare(
            "SELECT
                ps.id_pesanan,
                ps.kode_pesanan,
                ps.tanggal_pesan,
                ps.total_biaya,
                ps.status,
                ps.status_bayar,
                COALESCE(
                    pg.nama,
                    ps.nama_pelanggan,
                    'Pelanggan'
                ) AS nama_pelanggan
            FROM pesanan ps
            LEFT JOIN pelanggan pl
                ON ps.id_pelanggan = pl.id_pengguna
            LEFT JOIN pengguna pg
                ON pl.id_pengguna = pg.id_pengguna
            WHERE ps.kode_pesanan = :kode_pesanan
            LIMIT 1"
        );

        $query->execute([
            'kode_pesanan' => $kodePesanan
        ]);

        $order = $query->fetch();

        return $order ?: null;
    }

    /**
     * Mencari pesanan berdasarkan nama pelanggan.
     * Mendukung pelanggan online dan offline.
     */
    public static function searchOrdersByCustomer(
        PDO $pdo,
        string $namaPelanggan
    ): array {
        $query = $pdo->prepare(
            "SELECT
                ps.id_pesanan,
                ps.kode_pesanan,
                ps.tanggal_pesan,
                ps.total_biaya,
                ps.status,
                ps.status_bayar,
                COALESCE(
                    pg.nama,
                    ps.nama_pelanggan,
                    'Pelanggan'
                ) AS nama_pelanggan,
                COALESCE((
                    SELECT SUM(pb.nominal)
                    FROM pembayaran pb
                    WHERE pb.id_pesanan = ps.id_pesanan
                      AND pb.status = 'Berhasil'
                ), 0) AS total_dibayar
            FROM pesanan ps
            LEFT JOIN pelanggan pl
                ON ps.id_pelanggan = pl.id_pengguna
            LEFT JOIN pengguna pg
                ON pl.id_pengguna = pg.id_pengguna
            WHERE COALESCE(
                pg.nama,
                ps.nama_pelanggan,
                'Pelanggan'
            ) LIKE :nama_pelanggan
            ORDER BY ps.tanggal_pesan DESC"
        );

        $query->execute([
            'nama_pelanggan' => '%' . $namaPelanggan . '%'
        ]);

        return $query->fetchAll();
    }

    /**
     * Mengambil detail pesanan berdasarkan ID.
     */
    public static function getOrderById(
        PDO $pdo,
        string $idPesanan
    ): ?array {
        $query = $pdo->prepare(
            "SELECT
                ps.id_pesanan,
                ps.kode_pesanan,
                ps.tanggal_pesan,
                ps.total_biaya,
                ps.status,
                ps.status_bayar,
                COALESCE(
                    pg.nama,
                    ps.nama_pelanggan,
                    'Pelanggan'
                ) AS nama_pelanggan
            FROM pesanan ps
            LEFT JOIN pelanggan pl
                ON ps.id_pelanggan = pl.id_pengguna
            LEFT JOIN pengguna pg
                ON pl.id_pengguna = pg.id_pengguna
            WHERE ps.id_pesanan = :id_pesanan
            LIMIT 1"
        );

        $query->execute([
            'id_pesanan' => $idPesanan
        ]);

        $order = $query->fetch();

        return $order ?: null;
    }

    /**
     * Mengambil riwayat pembayaran suatu pesanan.
     */
    public static function getPaymentsByOrder(
        PDO $pdo,
        string $idPesanan
    ): array {
        $query = $pdo->prepare(
            "SELECT
                id_pembayaran,
                nominal,
                waktu_bayar,
                status
            FROM pembayaran
            WHERE id_pesanan = :id_pesanan
            ORDER BY waktu_bayar DESC"
        );

        $query->execute([
            'id_pesanan' => $idPesanan
        ]);

        return $query->fetchAll();
    }

    /**
     * Menyimpan pembayaran DP atau pelunasan.
     */
    public static function create(
        PDO $pdo,
        string $idPesanan,
        float $nominal
    ): void {
        if ($nominal <= 0) {
            throw new InvalidArgumentException(
                'Nominal pembayaran harus lebih dari nol.'
            );
        }

        try {
            $pdo->beginTransaction();

            // Mengunci data pesanan.
            $query = $pdo->prepare(
                "SELECT
                    total_biaya,
                    status_bayar
                FROM pesanan
                WHERE id_pesanan = :id_pesanan
                FOR UPDATE"
            );

            $query->execute([
                'id_pesanan' => $idPesanan
            ]);

            $order = $query->fetch();

            if (!$order) {
                throw new InvalidArgumentException(
                    'Pesanan tidak ditemukan.'
                );
            }

            // Menghitung total pembayaran sebelumnya.
            $query = $pdo->prepare(
                "SELECT COALESCE(SUM(nominal), 0)
                 FROM pembayaran
                 WHERE id_pesanan = :id_pesanan
                   AND status = 'Berhasil'"
            );

            $query->execute([
                'id_pesanan' => $idPesanan
            ]);

            $totalDibayar = (float) $query->fetchColumn();
            $totalTagihan = (float) $order['total_biaya'];

            if ($totalDibayar >= $totalTagihan) {
                throw new InvalidArgumentException(
                    'Pesanan sudah lunas.'
                );
            }

            if (($totalDibayar + $nominal) > $totalTagihan) {
                throw new InvalidArgumentException(
                    'Nominal pembayaran melebihi sisa tagihan.'
                );
            }

            // Menentukan status pembayaran.
            $totalSetelahBayar = $totalDibayar + $nominal;

            if ($totalSetelahBayar >= $totalTagihan) {
                $statusBayar = 'Lunas';
            } else {
                $statusBayar = 'Dibayar Sebagian';
            }

            // Menyimpan transaksi pembayaran.
            $query = $pdo->prepare(
                "INSERT INTO pembayaran (
                    id_pembayaran,
                    id_pesanan,
                    nominal,
                    waktu_bayar,
                    status
                ) VALUES (
                    :id_pembayaran,
                    :id_pesanan,
                    :nominal,
                    NOW(),
                    'Berhasil'
                )"
            );

            $query->execute([
                'id_pembayaran' => 'BYR' . bin2hex(random_bytes(6)),
                'id_pesanan' => $idPesanan,
                'nominal' => $nominal
            ]);

            // Memperbarui status pembayaran pesanan.
            $query = $pdo->prepare(
                "UPDATE pesanan
                 SET status_bayar = :status_bayar
                 WHERE id_pesanan = :id_pesanan"
            );

            $query->execute([
                'status_bayar' => $statusBayar,
                'id_pesanan' => $idPesanan
            ]);

            $pdo->commit();

        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $e;
        }
    }

    /**
     * Mengambil kode pesanan berdasarkan ID pesanan.
     */
    public static function getOrderCodeById(
        PDO $pdo,
        string $idPesanan
    ): string {
        $query = $pdo->prepare(
            "SELECT kode_pesanan
             FROM pesanan
             WHERE id_pesanan = :id_pesanan
             LIMIT 1"
        );

        $query->execute([
            'id_pesanan' => $idPesanan
        ]);

        return (string) $query->fetchColumn();
    }
}
