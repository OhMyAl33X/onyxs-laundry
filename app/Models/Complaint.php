
<?php

class Complaint
{
    /**
     * Mengambil semua komplain.
     */
    public static function getAll(PDO $pdo): array
    {
        $query = $pdo->prepare(
            "SELECT
                k.id_komplain,
                k.id_pelanggan,
                k.id_pesanan,
                k.isi,
                k.waktu_pengajuan,
                k.status_penanganan,
                pg.nama AS nama_pelanggan,
                ps.kode_pesanan
            FROM komplain k
            INNER JOIN pelanggan pl
                ON k.id_pelanggan = pl.id_pengguna
            INNER JOIN pengguna pg
                ON pl.id_pengguna = pg.id_pengguna
            LEFT JOIN pesanan ps
                ON k.id_pesanan = ps.id_pesanan
            ORDER BY k.waktu_pengajuan DESC"
        );

        $query->execute();

        return $query->fetchAll();
    }

    /**
     * Mengambil komplain milik pelanggan tertentu.
     */
    public static function getByCustomer(
        PDO $pdo,
        string $idPelanggan
    ): array {
        $query = $pdo->prepare(
            "SELECT
                k.id_komplain,
                k.id_pesanan,
                k.isi,
                k.waktu_pengajuan,
                k.status_penanganan,
                ps.kode_pesanan
            FROM komplain k
            LEFT JOIN pesanan ps
                ON k.id_pesanan = ps.id_pesanan
            WHERE k.id_pelanggan = :id_pelanggan
            ORDER BY k.waktu_pengajuan DESC"
        );

        $query->execute([
            'id_pelanggan' => $idPelanggan
        ]);

        return $query->fetchAll();
    }

    /**
     * Menyimpan komplain baru.
     */
    public static function create(
        PDO $pdo,
        string $idPelanggan,
        ?string $idPesanan,
        string $isi
    ): string {
        $isi = trim($isi);

        if ($isi === '') {
            throw new InvalidArgumentException(
                'Isi komplain tidak boleh kosong.'
            );
        }

        if ($idPesanan !== null && $idPesanan !== '') {
            $query = $pdo->prepare(
                "SELECT id_pesanan
                 FROM pesanan
                 WHERE id_pesanan = :id_pesanan
                   AND id_pelanggan = :id_pelanggan
                 LIMIT 1"
            );

            $query->execute([
                'id_pesanan' => $idPesanan,
                'id_pelanggan' => $idPelanggan
            ]);

            if (!$query->fetch()) {
                throw new InvalidArgumentException(
                    'Pesanan tidak ditemukan atau bukan milik kamu.'
                );
            }
        } else {
            $idPesanan = null;
        }

        $idKomplain = 'KMP' . bin2hex(random_bytes(6));

        $query = $pdo->prepare(
            "INSERT INTO komplain (
                id_komplain,
                id_pelanggan,
                id_pesanan,
                isi,
                waktu_pengajuan,
                status_penanganan
            ) VALUES (
                :id_komplain,
                :id_pelanggan,
                :id_pesanan,
                :isi,
                NOW(),
                'Diajukan'
            )"
        );

        $query->execute([
            'id_komplain' => $idKomplain,
            'id_pelanggan' => $idPelanggan,
            'id_pesanan' => $idPesanan,
            'isi' => $isi
        ]);

        return $idKomplain;
    }

    /**
     * Mengambil detail komplain milik pelanggan.
     */
    public static function getByIdForCustomer(
        PDO $pdo,
        string $idKomplain,
        string $idPelanggan
    ): ?array {
        $query = $pdo->prepare(
            "SELECT
                k.id_komplain,
                k.id_pesanan,
                k.isi,
                k.waktu_pengajuan,
                k.status_penanganan,
                ps.kode_pesanan
            FROM komplain k
            LEFT JOIN pesanan ps
                ON k.id_pesanan = ps.id_pesanan
            WHERE k.id_komplain = :id_komplain
              AND k.id_pelanggan = :id_pelanggan
            LIMIT 1"
        );

        $query->execute([
            'id_komplain' => $idKomplain,
            'id_pelanggan' => $idPelanggan
        ]);

        $complaint = $query->fetch();

        return $complaint ?: null;
    }


    /**
     * Memperbarui status penanganan komplain.
     */
    public static function updateStatus(
        PDO $pdo,
        string $idKomplain,
        string $status
    ): bool {
        $allowedStatus = [
            'Diajukan',
            'Diproses',
            'Selesai',
            'Ditolak'
        ];

        if (!in_array($status, $allowedStatus, true)) {
            throw new InvalidArgumentException(
                'Status komplain tidak valid.'
            );
        }

        $query = $pdo->prepare(
            "UPDATE komplain
             SET status_penanganan = :status
             WHERE id_komplain = :id_komplain"
        );

        $query->execute([
            'status' => $status,
            'id_komplain' => $idKomplain
        ]);

        return $query->rowCount() > 0;
    }

}
