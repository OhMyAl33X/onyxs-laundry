
<?php

class Order
{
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
                COALESCE(pg.nama, ps.nama_pelanggan) AS nama_pelanggan
            FROM pesanan ps
            LEFT JOIN pelanggan pl
                ON ps.id_pelanggan = pl.id_pengguna
            LEFT JOIN pengguna pg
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
                COALESCE(pg.nama, ps.nama_pelanggan) AS nama_pelanggan,
                pl.no_kontak,
                pl.alamat
            FROM pesanan ps
            LEFT JOIN pelanggan pl
                ON ps.id_pelanggan = pl.id_pengguna
            LEFT JOIN pengguna pg
                ON pl.id_pengguna = pg.id_pengguna
            WHERE ps.id_pesanan = :id
            LIMIT 1"
        );

        $query->execute(['id' => $id]);

        $order = $query->fetch();

        return $order ?: null;
    }

    public static function getDetails(PDO $pdo, string $id): array
    {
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
            WHERE dp.id_pesanan = :id"
        );

        $query->execute(['id' => $id]);

        return $query->fetchAll();
    }

    public static function getCustomers(PDO $pdo): array
    {
        $query = $pdo->prepare(
            "SELECT
                pg.id_pengguna,
                pg.nama,
                pl.no_kontak
            FROM pengguna pg
            INNER JOIN pelanggan pl
                ON pg.id_pengguna = pl.id_pengguna
            WHERE pg.peran = 'pelanggan'
            ORDER BY pg.nama ASC"
        );

        $query->execute();

        return $query->fetchAll();
    }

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

    public static function create(PDO $pdo, array $data): string
    {
        $idPelanggan = trim(
            (string) ($data['id_pelanggan'] ?? '')
        );

        $namaPelanggan = trim(
            (string) ($data['nama_pelanggan'] ?? '')
        );

        $itemsData = $data['items'] ?? [];

        /*
         * Jika id_pelanggan tersedia,
         * berarti pesanan berasal dari akun pelanggan.
         */
        if ($idPelanggan !== '') {
            $queryCustomer = $pdo->prepare(
                "SELECT
                    pg.id_pengguna,
                    pg.nama
                FROM pengguna pg
                INNER JOIN pelanggan pl
                    ON pg.id_pengguna = pl.id_pengguna
                WHERE pg.id_pengguna = :id
                  AND pg.peran = 'pelanggan'
                LIMIT 1"
            );

            $queryCustomer->execute([
                'id' => $idPelanggan
            ]);

            $customer = $queryCustomer->fetch();

            if (!$customer) {
                throw new InvalidArgumentException(
                    'Data pelanggan tidak ditemukan.'
                );
            }

            $namaPelanggan = $customer['nama'];

        } else {
            /*
             * Jika tidak ada id pelanggan,
             * gunakan nama manual untuk pesanan offline.
             */
            $idPelanggan = null;

            if (
                $namaPelanggan === '' ||
                mb_strlen($namaPelanggan) > 100
            ) {
                throw new InvalidArgumentException(
                    'Nama pelanggan wajib diisi dan maksimal 100 karakter.'
                );
            }
        }

        if (!is_array($itemsData) || empty($itemsData)) {
            throw new InvalidArgumentException(
                'Pesanan harus memiliki minimal satu layanan.'
            );
        }

        $items = [];
        $totalBiaya = 0;

        foreach ($itemsData as $item) {
            if (!is_array($item)) {
                throw new InvalidArgumentException(
                    'Format detail layanan tidak valid.'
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
                    'Layanan tidak ditemukan atau sudah tidak aktif.'
                );
            }

            $harga = (float) $service['harga'];
            $subtotal = round($jumlah * $harga, 2);

            $items[] = [
                'id_layanan' => $idLayanan,
                'jumlah' => $jumlah,
                'satuan' => $service['satuan'],
                'harga' => $harga,
                'subtotal' => $subtotal
            ];

            $totalBiaya += $subtotal;
        }

        $pdo->beginTransaction();

        try {
            $idPesanan = 'PSN' . bin2hex(random_bytes(6));

            $kodePesanan = 'ORD-' .
                date('YmdHis') . '-' .
                strtoupper(bin2hex(random_bytes(3)));

            $queryOrder = $pdo->prepare(
                "INSERT INTO pesanan (
                    id_pesanan,
                    kode_pesanan,
                    id_pelanggan,
                    nama_pelanggan,
                    tanggal_pesan,
                    estimasi_selesai,
                    total_biaya,
                    status,
                    status_bayar
                ) VALUES (
                    :id_pesanan,
                    :kode_pesanan,
                    :id_pelanggan,
                    :nama_pelanggan,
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
                'nama_pelanggan' => $namaPelanggan,
                'total_biaya' => $totalBiaya
            ]);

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

            foreach ($items as $item) {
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
