
<?php

class Notification
{
    /**
     * Mengambil seluruh notifikasi milik pelanggan.
     */
    public static function getAllByCustomer(
        PDO $pdo,
        string $idPelanggan
    ): array {

        $query = $pdo->prepare(
            "SELECT
                n.id_notifikasi,
                n.id_pesanan,
                n.isi,
                n.waktu_kirim,
                n.status_kirim,
                ps.kode_pesanan,
                rs.waktu_ubah AS waktu_notifikasi
            FROM notifikasi n
            INNER JOIN pesanan ps
                ON n.id_pesanan = ps.id_pesanan
            LEFT JOIN riwayat_status rs
                ON rs.id_pesanan = n.id_pesanan
                AND rs.status = 'Siap Diambil'
            WHERE n.id_pelanggan = :id_pelanggan
            ORDER BY rs.waktu_ubah DESC
        "
        );

        $query->execute([
            'id_pelanggan' => $idPelanggan
        ]);

        return $query->fetchAll();
    }
}
