<?php
require_once __DIR__ . '/DB.php';
require_once __DIR__ . '/KontrakModelLowongan.php';
require_once __DIR__ . '/Lowongan.php';

class TabelLowongan extends DB implements KontrakModelLowongan {

    private function mapRowToLowongan(array $row): Lowongan {
        return new Lowongan(
            (int)$row['id'],
            $row['judul'],
            $row['departemen'],
            $row['tipe'],
            $row['lokasi'],
            (int)$row['kuota'],
            $row['batasLamaran']
        );
    }

    public function getAllLowongan(): array {
        $this->executeQuery("SELECT * FROM lowongan ORDER BY batasLamaran ASC, id ASC");

        $list = [];
        foreach ($this->getAllResult() as $row) {
            $list[] = $this->mapRowToLowongan($row);
        }
        return $list;
    }

    public function getLowonganById(int $id): ?Lowongan {
        $this->executeQuery("SELECT * FROM lowongan WHERE id = :id LIMIT 1", [':id' => $id]);
        $rows = $this->getAllResult();
        return empty($rows) ? null : $this->mapRowToLowongan($rows[0]);
    }

    public function addLowongan(string $judul, string $departemen, string $tipe, string $lokasi, int $kuota, string $batasLamaran): void {
        $query = "INSERT INTO lowongan (judul, departemen, tipe, lokasi, kuota, batasLamaran)
                  VALUES (:judul, :departemen, :tipe, :lokasi, :kuota, :batasLamaran)";
        $this->executeQuery($query, [
            ':judul'        => $judul,
            ':departemen'   => $departemen,
            ':tipe'         => $tipe,
            ':lokasi'       => $lokasi,
            ':kuota'        => $kuota,
            ':batasLamaran' => $batasLamaran,
        ]);
    }

    public function updateLowongan(int $id, string $judul, string $departemen, string $tipe, string $lokasi, int $kuota, string $batasLamaran): void {
        $query = "UPDATE lowongan
                  SET judul = :judul, departemen = :departemen, tipe = :tipe,
                      lokasi = :lokasi, kuota = :kuota, batasLamaran = :batasLamaran
                  WHERE id = :id";
        $this->executeQuery($query, [
            ':id'           => $id,
            ':judul'        => $judul,
            ':departemen'   => $departemen,
            ':tipe'         => $tipe,
            ':lokasi'       => $lokasi,
            ':kuota'        => $kuota,
            ':batasLamaran' => $batasLamaran,
        ]);
    }

    public function deleteLowongan(int $id): void {
        $this->executeQuery("DELETE FROM lowongan WHERE id = :id", [':id' => $id]);
    }
}
?>
