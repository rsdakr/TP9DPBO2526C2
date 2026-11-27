<?php
require_once __DIR__ . '/models/TabelJadwalInterview.php';
require_once __DIR__ . '/views/ViewJadwalInterview.php';
require_once __DIR__ . '/presenters/PresenterJadwalInterview.php';

$model = new TabelJadwalInterview('localhost', 'mvp_kandidat_db', 'root', '');
$view = new ViewJadwalInterview();
$presenter = new PresenterJadwalInterview($model, $view);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'tambah') {
        $kandidatId = (int)($_POST['kandidat_id'] ?? 0);
        $pewawancara = $_POST['pewawancara'] ?? '';
        $tanggal = $_POST['tanggal'] ?? '';
        $jam = $_POST['jam'] ?? '';
        $ruangan = $_POST['ruangan'] ?? '';
        $status = $_POST['status'] ?? 'Dijadwalkan';
        $presenter->tambahJadwal($kandidatId, $pewawancara, $tanggal, $jam, $ruangan, $status);
    } elseif ($action === 'ubah') {
        $id = (int)($_POST['id'] ?? 0);
        $kandidatId = (int)($_POST['kandidat_id'] ?? 0);
        $pewawancara = $_POST['pewawancara'] ?? '';
        $tanggal = $_POST['tanggal'] ?? '';
        $jam = $_POST['jam'] ?? '';
        $ruangan = $_POST['ruangan'] ?? '';
        $status = $_POST['status'] ?? 'Dijadwalkan';
        $presenter->ubahJadwal($id, $kandidatId, $pewawancara, $tanggal, $jam, $ruangan, $status);
    } elseif ($action === 'hapus') {
        $id = (int)($_POST['id'] ?? 0);
        $presenter->hapusJadwal($id);
    }
    header("Location: jadwal.php");
    exit();
} else {
    $screen = $_GET['screen'] ?? 'list';
    if ($screen === 'add') {
        echo $presenter->tampilkanFormJadwal();
    } elseif ($screen === 'edit' && isset($_GET['id'])) {
        echo $presenter->tampilkanFormJadwal((int)$_GET['id']);
    } else {
        echo $presenter->tampilkanJadwal();
    }
}
?>
