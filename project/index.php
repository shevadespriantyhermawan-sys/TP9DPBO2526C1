<?php
require_once __DIR__ . '/models/TabelKandidat.php';
require_once __DIR__ . '/views/ViewKandidat.php';
require_once __DIR__ . '/presenters/PresenterKandidat.php';
require_once __DIR__ . '/models/TabelLowongan.php';
require_once __DIR__ . '/views/ViewLowongan.php';
require_once __DIR__ . '/presenters/PresenterLowongan.php';

$db = ['localhost', 'mvp_kandidat_db', 'root', ''];

$module = $_GET['module'] ?? 'kandidat';
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$action = $_POST['action'] ?? '';
$id = (int)($_POST['id'] ?? 0);
$screen = $_GET['screen'] ?? 'list';

try {
    if ($module === 'lowongan') {
        $presenter = new PresenterLowongan(new TabelLowongan(...$db), new ViewLowongan());

        if ($isPost) {
            $data = [
                (string)($_POST['judul'] ?? ''),
                (string)($_POST['departemen'] ?? ''),
                (string)($_POST['tipe'] ?? ''),
                (string)($_POST['lokasi'] ?? ''),
                (int)($_POST['kuota'] ?? 0),
                (string)($_POST['batasLamaran'] ?? ''),
            ];
            if ($action === 'tambah') {
                $presenter->tambahLowongan(...$data);
            } elseif ($action === 'ubah' && $id > 0) {
                $presenter->ubahLowongan($id, ...$data);
            } elseif ($action === 'hapus' && $id > 0) {
                $presenter->hapusLowongan($id);
            }
            header("Location: index.php?module=lowongan");
            exit();
        }

        if ($screen === 'add') {
            echo $presenter->tampilkanFormLowongan();
        } elseif ($screen === 'edit' && isset($_GET['id'])) {
            echo $presenter->tampilkanFormLowongan((int)$_GET['id']);
        } else {
            echo $presenter->tampilkanLowongan();
        }
    } else {
        $presenter = new PresenterKandidat(new TabelKandidat(...$db), new ViewKandidat());

        if ($isPost) {
            $data = [
                (string)($_POST['nama'] ?? ''),
                (string)($_POST['posisi'] ?? ''),
                (string)($_POST['domisili'] ?? ''),
                (int)($_POST['skorTes'] ?? 0),
                (int)($_POST['pengalamanTahun'] ?? 0),
            ];
            if ($action === 'tambah') {
                $presenter->tambahKandidat(...$data);
            } elseif ($action === 'ubah' && $id > 0) {
                $presenter->ubahKandidat($id, ...$data);
            } elseif ($action === 'hapus' && $id > 0) {
                $presenter->hapusKandidat($id);
            }
            header("Location: index.php");
            exit();
        }

        if ($screen === 'add') {
            echo $presenter->tampilkanFormKandidat();
        } elseif ($screen === 'edit' && isset($_GET['id'])) {
            echo $presenter->tampilkanFormKandidat((int)$_GET['id']);
        } else {
            echo $presenter->tampilkanKandidat();
        }
    }
} catch (InvalidArgumentException $e) {
    http_response_code(422);
    echo htmlspecialchars($e->getMessage()) . ' <a href="javascript:history.back()">Kembali</a>';
}
?>
