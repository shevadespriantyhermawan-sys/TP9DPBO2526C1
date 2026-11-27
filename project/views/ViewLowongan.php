<?php
require_once __DIR__ . '/KontrakViewLowongan.php';

class ViewLowongan implements KontrakViewLowongan {
    private string $skinPath = __DIR__ . '/../template/skin_lowongan.html';
    private string $formPath = __DIR__ . '/../template/form_lowongan.html';

    public function renderDaftar(string $tableRowsHtml, int $totalData): string {
        return strtr(file_get_contents($this->skinPath), [
            '{{TABLE_ROWS}}' => $tableRowsHtml,
            '{{TOTAL_DATA}}' => (string)$totalData,
        ]);
    }

    public function renderForm(string $title, string $action, string $tipeOptionsHtml, array $formData = []): string {
        return strtr(file_get_contents($this->formPath), [
            '{{FORM_TITLE}}'    => htmlspecialchars($title),
            '{{ACTION}}'        => htmlspecialchars($action),
            '{{TIPE_OPTIONS}}'  => $tipeOptionsHtml,
            '{{ID}}'            => htmlspecialchars((string)($formData['id'] ?? '')),
            '{{JUDUL}}'         => htmlspecialchars($formData['judul'] ?? ''),
            '{{DEPARTEMEN}}'    => htmlspecialchars($formData['departemen'] ?? ''),
            '{{LOKASI}}'        => htmlspecialchars($formData['lokasi'] ?? ''),
            '{{KUOTA}}'         => htmlspecialchars((string)($formData['kuota'] ?? 1)),
            '{{BATAS_LAMARAN}}' => htmlspecialchars($formData['batasLamaran'] ?? ''),
        ]);
    }
}
?>
