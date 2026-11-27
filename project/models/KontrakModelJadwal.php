<?php
require_once __DIR__ . '/JadwalInterview.php';

interface KontrakModelJadwal {
    /**
     * Mengambil seluruh data jadwal interview beserta relasi kandidat.
     * @return JadwalInterview[]
     */
    public function getAllJadwal(): array;

    /**
     * Mengambil satu data jadwal interview berdasarkan ID beserta relasi kandidat.
     */
    public function getJadwalById(int $id): ?JadwalInterview;

    /**
     * Mengambil seluruh kandidat untuk pilihan dropdown relasi.
     */
    public function getAllKandidatOptions(): array;

    public function addJadwal(
        int $kandidatId,
        string $pewawancara,
        string $tanggal,
        string $jam,
        string $ruangan,
        string $status
    ): void;

    public function updateJadwal(
        int $id,
        int $kandidatId,
        string $pewawancara,
        string $tanggal,
        string $jam,
        string $ruangan,
        string $status
    ): void;

    public function deleteJadwal(int $id): void;
}
?>
