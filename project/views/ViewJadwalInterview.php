<?php
require_once __DIR__ . '/KontrakViewJadwal.php';

class ViewJadwalInterview implements KontrakViewJadwal {
    private string $skinPath;
    private string $formPath;

    public function __construct(string $skinPath = '', string $formPath = '') {
        $this->skinPath = $skinPath ?: __DIR__ . '/../template/skin_jadwal.html';
        $this->formPath = $formPath ?: __DIR__ . '/../template/form_jadwal.html';
    }

    public function renderDaftar(string $tableRowsHtml, int $totalData): string {
        $template = file_get_contents($this->skinPath);

        $tokens = [
            '{{TABLE_ROWS}}' => $tableRowsHtml,
            '{{TOTAL_DATA}}' => (string)$totalData,
        ];

        return str_replace(array_keys($tokens), array_values($tokens), $template);
    }

    public function renderForm(
        string $title,
        string $action,
        array $formData = [],
        string $kandidatOptionsHtml = '',
        string $statusOptionsHtml = ''
    ): string {
        $template = file_get_contents($this->formPath);

        $tokens = [
            '{{FORM_TITLE}}'       => htmlspecialchars($title),
            '{{ACTION}}'           => htmlspecialchars($action),
            '{{ID}}'               => htmlspecialchars((string)($formData['id'] ?? '')),
            '{{KANDIDAT_OPTIONS}}' => $kandidatOptionsHtml,
            '{{STATUS_OPTIONS}}'   => $statusOptionsHtml,
            '{{PEWAWANCARA}}'      => htmlspecialchars($formData['pewawancara'] ?? ''),
            '{{TANGGAL}}'          => htmlspecialchars($formData['tanggal'] ?? date('Y-m-d')),
            '{{JAM}}'              => htmlspecialchars($formData['jam'] ?? '09:00'),
            '{{RUANGAN}}'          => htmlspecialchars($formData['ruangan'] ?? ''),
        ];

        return str_replace(array_keys($tokens), array_values($tokens), $template);
    }
}
?>
