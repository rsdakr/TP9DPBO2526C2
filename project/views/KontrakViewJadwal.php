<?php
/**
 * Kontrak View Jadwal Interview (Strict Passive View)
 * View tidak mengenal entitas domain, tidak melakukan loop, dan tidak menghitung agregat.
 */
interface KontrakViewJadwal {
    public function renderDaftar(string $tableRowsHtml, int $totalData): string;
    public function renderForm(
        string $title,
        string $action,
        array $formData = [],
        string $kandidatOptionsHtml = '',
        string $statusOptionsHtml = ''
    ): string;
}
?>
