
<?php

class NotificationService
{
    public static function createReadyNotification(
        PDO $pdo,
        string $idPesanan,
        string $idPelanggan
    ): void {

        $query = $pdo->prepare(
            "INSERT INTO notifikasi (
                id_notifikasi,
                id_pesanan,
                id_pelanggan,
                isi,
                waktu_kirim,
                status_kirim
            ) VALUES (
                :id_notifikasi,
                :id_pesanan,
                :id_pelanggan,
                :isi,
                NULL,
                'Menunggu'
            )"
        );

        $query->execute([
            'id_notifikasi' => 'NTF' . bin2hex(random_bytes(6)),
            'id_pesanan' => $idPesanan,
            'id_pelanggan' => $idPelanggan,
            'isi' => 'Pesanan ' . $idPesanan . ' sudah siap diambil.'
        ]);
    }
}
