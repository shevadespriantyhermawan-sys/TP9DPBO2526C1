<?php
require_once __DIR__ . '/KontrakPresenterLowongan.php';
require_once __DIR__ . '/../models/KontrakModelLowongan.php';
require_once __DIR__ . '/../views/KontrakViewLowongan.php';

class PresenterLowongan implements KontrakPresenterLowongan {
    private const DAFTAR_TIPE = ['Full-time', 'Part-time', 'Kontrak', 'Magang'];

    public function __construct(
        private KontrakModelLowongan $model,
        private KontrakViewLowongan $view
    ) {}

    public function tampilkanLowongan(): string {
        $list = $this->model->getAllLowongan();

        $rowsHtml = '';
        if (empty($list)) {
            $rowsHtml = '<tr><td colspan="8" style="text-align:center;color:#6b7280;padding:24px;">Belum ada data lowongan.</td></tr>';
        } else {
            $no = 1;
            foreach ($list as $lowongan) {
                $rowsHtml .= $this->buildRowHtml($no++, $lowongan);
            }
        }

        return $this->view->renderDaftar($rowsHtml, count($list));
    }

    public function tampilkanFormLowongan(?int $id = null): string {
        if ($id === null) {
            return $this->view->renderForm("Tambah Lowongan Baru", "tambah", $this->buildTipeOptions(''));
        }

        $lowongan = $this->model->getLowonganById($id);
        if ($lowongan === null) {
            $this->kembaliKeDaftar();
        }

        return $this->view->renderForm("Ubah Data Lowongan", "ubah", $this->buildTipeOptions($lowongan->getTipe()), [
            'id'           => $lowongan->getId(),
            'judul'        => $lowongan->getJudul(),
            'departemen'   => $lowongan->getDepartemen(),
            'lokasi'       => $lowongan->getLokasi(),
            'kuota'        => $lowongan->getKuota(),
            'batasLamaran' => $lowongan->getBatasLamaran(),
        ]);
    }

    public function tambahLowongan(string $judul, string $departemen, string $tipe, string $lokasi, int $kuota, string $batasLamaran): void {
        $this->validasi($judul, $departemen, $tipe, $lokasi, $kuota, $batasLamaran);
        $this->model->addLowongan(trim($judul), trim($departemen), $tipe, trim($lokasi), $kuota, $batasLamaran);
        $this->kembaliKeDaftar();
    }

    public function ubahLowongan(int $id, string $judul, string $departemen, string $tipe, string $lokasi, int $kuota, string $batasLamaran): void {
        $this->validasi($judul, $departemen, $tipe, $lokasi, $kuota, $batasLamaran);
        $this->model->updateLowongan($id, trim($judul), trim($departemen), $tipe, trim($lokasi), $kuota, $batasLamaran);
        $this->kembaliKeDaftar();
    }

    public function hapusLowongan(int $id): void {
        $this->model->deleteLowongan($id);
        $this->kembaliKeDaftar();
    }

    private function validasi(string $judul, string $departemen, string $tipe, string $lokasi, int $kuota, string $batasLamaran): void {
        if (trim($judul) === '' || trim($departemen) === '' || trim($lokasi) === '') {
            throw new InvalidArgumentException("Judul, departemen, dan lokasi wajib diisi.");
        }
        if (!in_array($tipe, self::DAFTAR_TIPE, true)) {
            throw new InvalidArgumentException("Tipe pekerjaan tidak dikenal.");
        }
        if ($kuota < 1) {
            throw new InvalidArgumentException("Kuota minimal 1 orang.");
        }
        $tanggal = DateTime::createFromFormat('Y-m-d', $batasLamaran);
        if ($tanggal === false || $tanggal->format('Y-m-d') !== $batasLamaran) {
            throw new InvalidArgumentException("Batas lamaran tidak valid.");
        }
    }

    private function buildTipeOptions(string $terpilih): string {
        $html = '';
        foreach (self::DAFTAR_TIPE as $tipe) {
            $selected = $tipe === $terpilih ? ' selected' : '';
            $html .= "<option value='{$tipe}'{$selected}>{$tipe}</option>";
        }
        return $html;
    }

    private function buildRowHtml(int $no, Lowongan $lowongan): string {
        $id = (int)$lowongan->getId();
        $judul = htmlspecialchars($lowongan->getJudul());
        $departemen = htmlspecialchars($lowongan->getDepartemen());
        $tipe = htmlspecialchars($lowongan->getTipe());
        $lokasi = htmlspecialchars($lowongan->getLokasi());
        $kuota = number_format($lowongan->getKuota()) . ' Orang';
        $batas = date('d-m-Y', strtotime($lowongan->getBatasLamaran()));

        return "<tr>
            <td class='col-id'>{$no}</td>
            <td><strong>{$judul}</strong></td>
            <td>{$departemen}</td>
            <td>{$tipe}</td>
            <td>{$lokasi}</td>
            <td>{$kuota}</td>
            <td>{$batas}</td>
            <td class='col-actions'>
                <a href='index.php?module=lowongan&screen=edit&id={$id}' class='btn btn-edit'>Edit</a>
                <form method='post' action='index.php?module=lowongan' style='display:inline;' onsubmit=\"return confirm('Hapus lowongan ini?')\">
                    <input type='hidden' name='action' value='hapus'>
                    <input type='hidden' name='id' value='{$id}'>
                    <button type='submit' class='btn btn-delete'>Hapus</button>
                </form>
            </td>
        </tr>";
    }

    private function kembaliKeDaftar(): never {
        header("Location: index.php?module=lowongan");
        exit();
    }
}
?>
