
<?php

class CustomerOrder
{
    /**
     * Mengambil daftar layanan aktif.
     */
    public static function getServices(PDO $pdo): array
    {
        $query = $pdo->prepare(
            "SELECT
                id_layanan,
                nama,
                harga,
                durasi_standar,
                satuan
            FROM layanan
            WHERE aktif = 1
            ORDER BY nama ASC"
        );

        $query->execute();

        return $query->fetchAll();
    }

    /**
     * Mengambil daftar pesanan milik pelanggan berdasarkan filter.
     */
    public static function getAllByCustomer(
        PDO $pdo,
        string $idPelanggan,
        string $filter = 'all'
    ): array {

        $sql = "
            SELECT
                id_pesanan,
                kode_pesanan,
                tanggal_pesan,
                estimasi_selesai,
                total_biaya,
                status,
                status_bayar
            FROM pesanan
            WHERE id_pelanggan = :id_pelanggan
        ";

        // Filter pesanan berdasarkan status.
        if ($filter === 'active') {
            $sql .= "
                AND status IN (
                    'Menunggu',
                    'Dicuci',
                    'Dikeringkan',
                    'Disetrika',
                    'Siap Diambil'
                )
            ";
        } elseif ($filter === 'history') {
            $sql .= " AND status = 'Diambil' ";
        }

        $sql .= " ORDER BY tanggal_pesan DESC";

        $query = $pdo->prepare($sql);

        $query->execute([
            'id_pelanggan' => $idPelanggan
        ]);

        return $query->fetchAll();
    }

    /**
     * Mengambil detail pesanan milik pelanggan tertentu.
     */
    public static function getByIdForCustomer(
        PDO $pdo,
        string $idPesanan,
        string $idPelanggan
    ): ?array {

        $query = $pdo->prepare(
            "SELECT
                ps.id_pesanan,
                ps.kode_pesanan,
                ps.tanggal_pesan,
                ps.estimasi_selesai,
                ps.total_biaya,
                ps.status,
                ps.status_bayar,
                pg.nama AS nama_pelanggan,
                pl.no_kontak,
                pl.alamat
            FROM pesanan ps
            INNER JOIN pengguna pg
                ON ps.id_pelanggan = pg.id_pengguna
            INNER JOIN pelanggan pl
                ON ps.id_pelanggan = pl.id_pengguna
            WHERE ps.id_pesanan = :id_pesanan
              AND ps.id_pelanggan = :id_pelanggan
            LIMIT 1"
        );

        $query->execute([
            'id_pesanan' => $idPesanan,
            'id_pelanggan' => $idPelanggan
        ]);

        $order = $query->fetch();

        return $order ?: null;
    }

    /**
     * Mengambil detail layanan dalam pesanan.
     */
    public static function getOrderDetails(
        PDO $pdo,
        string $idPesanan
    ): array {

        $query = $pdo->prepare(
            "SELECT
                dp.id_detail,
                dp.id_layanan,
                l.nama AS nama_layanan,
                dp.jumlah,
                dp.satuan,
                dp.harga_saat_pesan,
                dp.subtotal
            FROM detail_pesanan dp
            INNER JOIN layanan l
                ON dp.id_layanan = l.id_layanan
            WHERE dp.id_pesanan = :id_pesanan
            ORDER BY l.nama ASC"
        );

        $query->execute([
            'id_pesanan' => $idPesanan
        ]);

        return $query->fetchAll();
    }

    /**
     * Mengambil riwayat perubahan status pesanan.
     */
    public static function getOrderHistory(
        PDO $pdo,
        string $idPesanan
    ): array {

        $query = $pdo->prepare(
            "SELECT
                status,
                waktu_ubah,
                catatan
            FROM riwayat_status
            WHERE id_pesanan = :id_pesanan
            ORDER BY waktu_ubah ASC"
        );

        $query->execute([
            'id_pesanan' => $idPesanan
        ]);

        return $query->fetchAll();
    }

    /**
     * Membuat pesanan atas nama pelanggan yang login.
     */
    public static function create(
        PDO $pdo,
        string $idPelanggan,
        array $items
    ): string {

        if ($idPelanggan === '' || empty($items)) {
            throw new InvalidArgumentException(
                'Pilih minimal satu layanan.'
            );
        }

        // Memastikan pelanggan terdaftar.
        $queryCustomer = $pdo->prepare(
            "SELECT id_pengguna
             FROM pelanggan
             WHERE id_pengguna = :id
             LIMIT 1"
        );

        $queryCustomer->execute([
            'id' => $idPelanggan
        ]);

        if (!$queryCustomer->fetch()) {
            throw new InvalidArgumentException(
                'Data pelanggan tidak ditemukan.'
            );
        }

        $validatedItems = [];
        $totalBiaya = 0;

        // Validasi dan hitung seluruh layanan.
        foreach ($items as $item) {

            if (!is_array($item)) {
                throw new InvalidArgumentException(
                    'Format data layanan tidak valid.'
                );
            }

            $idLayanan = trim(
                (string) ($item['id_layanan'] ?? '')
            );

            $jumlah = filter_var(
                $item['jumlah'] ?? null,
                FILTER_VALIDATE_FLOAT
            );

            if (
                $idLayanan === '' ||
                $jumlah === false ||
                $jumlah <= 0
            ) {
                throw new InvalidArgumentException(
                    'Data layanan atau jumlah tidak valid.'
                );
            }

            $queryService = $pdo->prepare(
                "SELECT
                    id_layanan,
                    harga,
                    satuan
                 FROM layanan
                 WHERE id_layanan = :id
                   AND aktif = 1
                 LIMIT 1"
            );

            $queryService->execute([
                'id' => $idLayanan
            ]);

            $service = $queryService->fetch();

            if (!$service) {
                throw new InvalidArgumentException(
                    'Layanan tidak ditemukan atau tidak aktif.'
                );
            }

            $harga = (float) $service['harga'];
            $subtotal = round($jumlah * $harga, 2);

            $validatedItems[] = [
                'id_layanan' => $idLayanan,
                'jumlah' => $jumlah,
                'satuan' => $service['satuan'],
                'harga' => $harga,
                'subtotal' => $subtotal
            ];

            $totalBiaya += $subtotal;
        }

        if (empty($validatedItems)) {
            throw new InvalidArgumentException(
                'Pesanan harus memiliki minimal satu layanan.'
            );
        }

        $pdo->beginTransaction();

        try {

            $idPesanan = 'PSN' . bin2hex(random_bytes(6));

            $kodePesanan = 'ORD-' .
                date('YmdHis') . '-' .
                strtoupper(bin2hex(random_bytes(3)));

            // Menyimpan pesanan utama.
            $queryOrder = $pdo->prepare(
                "INSERT INTO pesanan (
                    id_pesanan,
                    kode_pesanan,
                    id_pelanggan,
                    tanggal_pesan,
                    estimasi_selesai,
                    total_biaya,
                    status,
                    status_bayar
                ) VALUES (
                    :id_pesanan,
                    :kode_pesanan,
                    :id_pelanggan,
                    NOW(),
                    NULL,
                    :total_biaya,
                    'Menunggu',
                    'Belum Dibayar'
                )"
            );

            $queryOrder->execute([
                'id_pesanan' => $idPesanan,
                'kode_pesanan' => $kodePesanan,
                'id_pelanggan' => $idPelanggan,
                'total_biaya' => $totalBiaya
            ]);

            // Menyimpan detail layanan.
            $queryDetail = $pdo->prepare(
                "INSERT INTO detail_pesanan (
                    id_detail,
                    id_pesanan,
                    id_layanan,
                    jumlah,
                    satuan,
                    harga_saat_pesan,
                    subtotal
                ) VALUES (
                    :id_detail,
                    :id_pesanan,
                    :id_layanan,
                    :jumlah,
                    :satuan,
                    :harga,
                    :subtotal
                )"
            );

            foreach ($validatedItems as $item) {

                $queryDetail->execute([
                    'id_detail' => 'DTL' . bin2hex(random_bytes(6)),
                    'id_pesanan' => $idPesanan,
                    'id_layanan' => $item['id_layanan'],
                    'jumlah' => $item['jumlah'],
                    'satuan' => $item['satuan'],
                    'harga' => $item['harga'],
                    'subtotal' => $item['subtotal']
                ]);
            }

            // Mencatat status awal pesanan.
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
                    'Menunggu',
                    NOW(),
                    :catatan
                )"
            );

            $queryHistory->execute([
                'id_riwayat' => 'RIW' . bin2hex(random_bytes(6)),
                'id_pesanan' => $idPesanan,
                'catatan' => 'Pesanan berhasil dibuat oleh pelanggan.'
            ]);

            $pdo->commit();

            return $idPesanan;

        } catch (Throwable $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $e;
        }
    }
}
