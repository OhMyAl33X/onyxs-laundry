
<?php

class Report
{
    /**
     * Mengambil ringkasan transaksi.
     */
    public static function getSummary(PDO $pdo): array
    {
        $query = $pdo->query(
            "SELECT
                COUNT(*) AS total_pesanan,
                COALESCE(SUM(total_biaya), 0) AS total_tagihan,
                COALESCE(
                    SUM(
                        CASE
                            WHEN status_bayar <> 'Lunas' THEN 1
                            ELSE 0
                        END
                    ), 0
                ) AS pesanan_belum_lunas
            FROM pesanan"
        );

        $orderSummary = $query->fetch();

        $queryPayment = $pdo->query(
            "SELECT
                COALESCE(SUM(nominal), 0) AS total_pembayaran
            FROM pembayaran
            WHERE status = 'Berhasil'"
        );

        $paymentSummary = $queryPayment->fetch();

        return [
            'total_pesanan' => $orderSummary['total_pesanan'],
            'total_tagihan' => $orderSummary['total_tagihan'],
            'total_pembayaran' => $paymentSummary['total_pembayaran'],
            'pesanan_belum_lunas' => $orderSummary['pesanan_belum_lunas']
        ];
    }

    /**
     * Mengambil laporan transaksi berdasarkan periode pesanan.
     */
    public static function getTransactions(
        PDO $pdo,
        ?string $tanggalMulai = null,
        ?string $tanggalSelesai = null
    ): array {
        $sql = "
            SELECT
                ps.id_pesanan,
                ps.kode_pesanan,
                ps.tanggal_pesan,
                ps.total_biaya,
                ps.status,
                ps.status_bayar,
                pg.nama AS nama_pelanggan,
                COALESCE(SUM(
                    CASE
                        WHEN pb.status = 'Berhasil'
                        THEN pb.nominal
                        ELSE 0
                    END
                ), 0) AS total_dibayar
            FROM pesanan ps
            INNER JOIN pelanggan pl
                ON ps.id_pelanggan = pl.id_pengguna
            INNER JOIN pengguna pg
                ON pl.id_pengguna = pg.id_pengguna
            LEFT JOIN pembayaran pb
                ON ps.id_pesanan = pb.id_pesanan
            WHERE 1 = 1
        ";

        $params = [];

        if ($tanggalMulai !== null && $tanggalMulai !== '') {
            $sql .= " AND DATE(ps.tanggal_pesan) >= :tanggal_mulai";
            $params['tanggal_mulai'] = $tanggalMulai;
        }

        if ($tanggalSelesai !== null && $tanggalSelesai !== '') {
            $sql .= " AND DATE(ps.tanggal_pesan) <= :tanggal_selesai";
            $params['tanggal_selesai'] = $tanggalSelesai;
        }

        $sql .= "
            GROUP BY
                ps.id_pesanan,
                ps.kode_pesanan,
                ps.tanggal_pesan,
                ps.total_biaya,
                ps.status,
                ps.status_bayar,
                pg.nama
            ORDER BY ps.tanggal_pesan DESC
        ";

        $query = $pdo->prepare($sql);
        $query->execute($params);

        return $query->fetchAll();
    }

    /**
     * Mengambil laporan pendapatan berdasarkan tanggal pembayaran.
     */
    public static function getRevenue(
        PDO $pdo,
        ?string $tanggalMulai = null,
        ?string $tanggalSelesai = null
    ): array {

        $sql = "
            SELECT
                COUNT(*) AS jumlah_pembayaran,
                COALESCE(SUM(nominal), 0) AS total_pendapatan
            FROM pembayaran
            WHERE status = 'Berhasil'
        ";

        $params = [];

        if ($tanggalMulai !== null && $tanggalMulai !== '') {
            $sql .= " AND DATE(waktu_bayar) >= :tanggal_mulai";
            $params['tanggal_mulai'] = $tanggalMulai;
        }

        if ($tanggalSelesai !== null && $tanggalSelesai !== '') {
            $sql .= " AND DATE(waktu_bayar) <= :tanggal_selesai";
            $params['tanggal_selesai'] = $tanggalSelesai;
        }

        $query = $pdo->prepare($sql);
        $query->execute($params);

        return $query->fetch() ?: [
            'jumlah_pembayaran' => 0,
            'total_pendapatan' => 0
        ];
    }
}
