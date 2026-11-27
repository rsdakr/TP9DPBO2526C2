<?php
require_once __DIR__ . '/DB.php';
require_once __DIR__ . '/KontrakModelJadwal.php';
require_once __DIR__ . '/JadwalInterview.php';

class TabelJadwalInterview extends DB implements KontrakModelJadwal {

    public function __construct(
        string $host = "localhost",
        string $db_name = "mvp_kandidat_db",
        string $username = "root",
        string $password = ""
    ) {
        parent::__construct($host, $db_name, $username, $password);
    }

    private function mapRowToJadwal(array $row): JadwalInterview {
        return new JadwalInterview(
            (int)$row['id'],
            (int)$row['kandidat_id'],
            $row['pewawancara'],
            $row['tanggal'],
            $row['jam'],
            $row['ruangan'],
            $row['status'],
            $row['namaKandidat'] ?? '',
            $row['posisiKandidat'] ?? ''
        );
    }

    public function getAllJadwal(): array {
        $query = "SELECT j.*, k.nama AS namaKandidat, k.posisi AS posisiKandidat 
                  FROM jadwal_interview j 
                  JOIN kandidat k ON j.kandidat_id = k.id 
                  ORDER BY j.tanggal ASC, j.jam ASC, j.id ASC";
        $this->executeQuery($query);
        $rows = $this->getAllResult();

        $list = [];
        foreach ($rows as $row) {
            $list[] = $this->mapRowToJadwal($row);
        }
        return $list;
    }

    public function getJadwalById(int $id): ?JadwalInterview {
        $query = "SELECT j.*, k.nama AS namaKandidat, k.posisi AS posisiKandidat 
                  FROM jadwal_interview j 
                  JOIN kandidat k ON j.kandidat_id = k.id 
                  WHERE j.id = :id LIMIT 1";
        $this->executeQuery($query, [':id' => $id]);
        $rows = $this->getAllResult();
        if (empty($rows)) {
            return null;
        }
        return $this->mapRowToJadwal($rows[0]);
    }

    public function getAllKandidatOptions(): array {
        $query = "SELECT id, nama, posisi FROM kandidat ORDER BY nama ASC";
        $this->executeQuery($query);
        return $this->getAllResult();
    }

    public function addJadwal(
        int $kandidatId,
        string $pewawancara,
        string $tanggal,
        string $jam,
        string $ruangan,
        string $status
    ): void {
        $query = "INSERT INTO jadwal_interview (kandidat_id, pewawancara, tanggal, jam, ruangan, status) 
                  VALUES (:kandidat_id, :pewawancara, :tanggal, :jam, :ruangan, :status)";
        $this->executeQuery($query, [
            ':kandidat_id' => $kandidatId,
            ':pewawancara' => $pewawancara,
            ':tanggal'     => $tanggal,
            ':jam'         => $jam,
            ':ruangan'     => $ruangan,
            ':status'      => $status,
        ]);
    }

    public function updateJadwal(
        int $id,
        int $kandidatId,
        string $pewawancara,
        string $tanggal,
        string $jam,
        string $ruangan,
        string $status
    ): void {
        $query = "UPDATE jadwal_interview 
                  SET kandidat_id = :kandidat_id, pewawancara = :pewawancara, 
                      tanggal = :tanggal, jam = :jam, ruangan = :ruangan, status = :status 
                  WHERE id = :id";
        $this->executeQuery($query, [
            ':id'          => $id,
            ':kandidat_id' => $kandidatId,
            ':pewawancara' => $pewawancara,
            ':tanggal'     => $tanggal,
            ':jam'         => $jam,
            ':ruangan'     => $ruangan,
            ':status'      => $status,
        ]);
    }

    public function deleteJadwal(int $id): void {
        $query = "DELETE FROM jadwal_interview WHERE id = :id";
        $this->executeQuery($query, [':id' => $id]);
    }
}
?>
