<?php
require_once __DIR__ . '/KontrakPresenterJadwal.php';
require_once __DIR__ . '/../models/KontrakModelJadwal.php';
require_once __DIR__ . '/../views/KontrakViewJadwal.php';

class PresenterJadwalInterview implements KontrakPresenterJadwal {
    private KontrakModelJadwal $model;
    private KontrakViewJadwal $view;

    public function __construct(KontrakModelJadwal $model, KontrakViewJadwal $view) {
        $this->model = $model;
        $this->view = $view;
    }

    /**
     * Helper untuk merakit 1 baris HTML tabel jadwal interview.
     * Panggil dari dalam tampilkanJadwal() saat melakukan foreach.
     */
    private function buildRowHtml(int $no, JadwalInterview $jadwal): string {
        $id = (int)$jadwal->getId();
        $namaKandidat = htmlspecialchars($jadwal->getNamaKandidat());
        $posisiKandidat = htmlspecialchars($jadwal->getPosisiKandidat());
        $pewawancara = htmlspecialchars($jadwal->getPewawancara());
        $tanggal = htmlspecialchars($jadwal->getTanggal());
        $jam = htmlspecialchars($jadwal->getJam());
        $ruangan = htmlspecialchars($jadwal->getRuangan());
        $status = htmlspecialchars($jadwal->getStatus());

        $badgeColor = '#2563eb';
        $badgeBg = '#eff6ff';
        if ($status === 'Selesai') {
            $badgeColor = '#16a34a';
            $badgeBg = '#f0fdf4';
        } elseif ($status === 'Dibatalkan') {
            $badgeColor = '#dc2626';
            $badgeBg = '#fef2f2';
        }

        return "<tr>
            <td class='col-id'>{$no}</td>
            <td><strong>{$namaKandidat}</strong></td>
            <td>{$posisiKandidat}</td>
            <td>{$pewawancara}</td>
            <td>{$tanggal} <span style='color:#6b7280;font-size:12px;'>({$jam})</span></td>
            <td>{$ruangan}</td>
            <td><span style='display:inline-block;padding:2px 8px;border-radius:12px;font-size:12px;font-weight:600;color:{$badgeColor};background:{$badgeBg};'>{$status}</span></td>
            <td class='col-actions'>
                <a href='jadwal.php?screen=edit&id={$id}' class='btn btn-edit'>Edit</a>
                <form method='post' action='jadwal.php' style='display:inline;' onsubmit=\"return confirm('Hapus jadwal interview ini?')\">
                    <input type='hidden' name='action' value='hapus'>
                    <input type='hidden' name='id' value='{$id}'>
                    <button type='submit' class='btn btn-delete'>Hapus</button>
                </form>
            </td>
        </tr>";
    }

    public function tampilkanJadwal(): string {
        $listJadwal = $this->model->getAllJadwal();
        $totalJadwal = count($listJadwal);

        $rowsHtml = '';
        if (empty($listJadwal)) {
            $rowsHtml = '<tr><td colspan="8" style="text-align:center;color:#6b7280;padding:24px;">Belum ada jadwal interview.</td></tr>';
        } else {
            $no = 1;
            foreach ($listJadwal as $jadwal) {
                $rowsHtml .= $this->buildRowHtml($no, $jadwal);
                $no++;
            }
        }

        return $this->view->renderDaftar($rowsHtml, $totalJadwal);
    }

    public function tampilkanFormJadwal(?int $id = null): string {
        $formData = [];
        $title = "Tambah Jadwal Interview Baru";
        $action = "tambah";

        if ($id !== null) {
            $jadwal = $this->model->getJadwalById($id);
            if ($jadwal === null) {
                header("Location: jadwal.php");
                exit();
            }

            $formData = [
                'id'          => $jadwal->getId(),
                'kandidat_id' => $jadwal->getKandidatId(),
                'pewawancara' => $jadwal->getPewawancara(),
                'tanggal'     => $jadwal->getTanggal(),
                'jam'         => $jadwal->getJam(),
                'ruangan'     => $jadwal->getRuangan(),
                'status'      => $jadwal->getStatus(),
            ];
            $title = "Ubah Jadwal Interview";
            $action = "ubah";
        }

        // Siapkan HTML dropdown kandidat dari model
        $kandidatList = $this->model->getAllKandidatOptions();
        $selectedKandidatId = (int)($formData['kandidat_id'] ?? 0);
        $kandidatOptionsHtml = "<option value='' disabled " . ($selectedKandidatId === 0 ? 'selected' : '') . ">-- Pilih Kandidat --</option>";
        foreach ($kandidatList as $cand) {
            $cid = (int)$cand['id'];
            $selected = ($cid === $selectedKandidatId) ? 'selected' : '';
            $label = htmlspecialchars($cand['nama'] . ' - ' . $cand['posisi']);
            $kandidatOptionsHtml .= "<option value='{$cid}' {$selected}>{$label}</option>";
        }

        // Siapkan HTML dropdown status enum
        $statusList = ['Dijadwalkan', 'Selesai', 'Dibatalkan'];
        $selectedStatus = $formData['status'] ?? 'Dijadwalkan';
        $statusOptionsHtml = '';
        foreach ($statusList as $st) {
            $selected = ($st === $selectedStatus) ? 'selected' : '';
            $statusOptionsHtml .= "<option value='{$st}' {$selected}>{$st}</option>";
        }

        return $this->view->renderForm($title, $action, $formData, $kandidatOptionsHtml, $statusOptionsHtml);
    }

    public function tambahJadwal(
        int $kandidatId,
        string $pewawancara,
        string $tanggal,
        string $jam,
        string $ruangan,
        string $status
    ): void {
        $this->model->addJadwal($kandidatId, $pewawancara, $tanggal, $jam, $ruangan, $status);
        header("Location: jadwal.php");
        exit();
    }

    public function ubahJadwal(
        int $id,
        int $kandidatId,
        string $pewawancara,
        string $tanggal,
        string $jam,
        string $ruangan,
        string $status
    ): void {
        $this->model->updateJadwal($id, $kandidatId, $pewawancara, $tanggal, $jam, $ruangan, $status);
        header("Location: jadwal.php");
        exit();
    }

    public function hapusJadwal(int $id): void {
        $this->model->deleteJadwal($id);
        header("Location: jadwal.php");
        exit();
    }
}
?>
