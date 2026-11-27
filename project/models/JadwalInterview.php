<?php
class JadwalInterview {
    private ?int $id;
    private int $kandidatId;
    private string $pewawancara;
    private string $tanggal;
    private string $jam;
    private string $ruangan;
    private string $status;
    private string $namaKandidat;
    private string $posisiKandidat;

    public function __construct(
        ?int $id,
        int $kandidatId,
        string $pewawancara,
        string $tanggal,
        string $jam,
        string $ruangan,
        string $status,
        string $namaKandidat = '',
        string $posisiKandidat = ''
    ) {
        $this->id = $id;
        $this->kandidatId = $kandidatId;
        $this->pewawancara = $pewawancara;
        $this->tanggal = $tanggal;
        $this->jam = $jam;
        $this->ruangan = $ruangan;
        $this->status = $status;
        $this->namaKandidat = $namaKandidat;
        $this->posisiKandidat = $posisiKandidat;
    }

    public function getId(): ?int { return $this->id; }
    public function getKandidatId(): int { return $this->kandidatId; }
    public function getPewawancara(): string { return $this->pewawancara; }
    public function getTanggal(): string { return $this->tanggal; }
    public function getJam(): string { return $this->jam; }
    public function getRuangan(): string { return $this->ruangan; }
    public function getStatus(): string { return $this->status; }
    public function getNamaKandidat(): string { return $this->namaKandidat; }
    public function getPosisiKandidat(): string { return $this->posisiKandidat; }

    public function setKandidatId(int $kandidatId): void { $this->kandidatId = $kandidatId; }
    public function setPewawancara(string $pewawancara): void { $this->pewawancara = $pewawancara; }
    public function setTanggal(string $tanggal): void { $this->tanggal = $tanggal; }
    public function setJam(string $jam): void { $this->jam = $jam; }
    public function setRuangan(string $ruangan): void { $this->ruangan = $ruangan; }
    public function setStatus(string $status): void { $this->status = $status; }
    public function setNamaKandidat(string $namaKandidat): void { $this->namaKandidat = $namaKandidat; }
    public function setPosisiKandidat(string $posisiKandidat): void { $this->posisiKandidat = $posisiKandidat; }
}
?>
