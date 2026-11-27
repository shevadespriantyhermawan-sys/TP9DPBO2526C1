<?php
interface KontrakModelLowongan {
    /** @return Lowongan[] */
    public function getAllLowongan(): array;
    public function getLowonganById(int $id): ?Lowongan;
    public function addLowongan(string $judul, string $departemen, string $tipe, string $lokasi, int $kuota, string $batasLamaran): void;
    public function updateLowongan(int $id, string $judul, string $departemen, string $tipe, string $lokasi, int $kuota, string $batasLamaran): void;
    public function deleteLowongan(int $id): void;
}
?>
