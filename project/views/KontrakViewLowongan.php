<?php
interface KontrakViewLowongan {
    public function renderDaftar(string $tableRowsHtml, int $totalData): string;
    public function renderForm(string $title, string $action, string $tipeOptionsHtml, array $formData = []): string;
}
?>
