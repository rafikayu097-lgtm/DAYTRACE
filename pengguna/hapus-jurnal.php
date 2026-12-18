<?php
session_start();
error_reporting(0);

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'pengguna') {
    header("Location: ../login.php");
    exit;
}

require_once "../config.php";
$db = new Database();

$id = $_GET['id'] ?? '';

if ($id == '') {
    header("Location: jurnal.php");
    exit;
}

// Mengambil jurnal milik pengguna yang sedang login
$data_jurnal = $db->get("journals", [
    'id' => $id,
    'user_id' => $_SESSION['id']
]);

if ($data_jurnal) {

    // Menghapus data jurnal dari database
    $hasil = $db->del("journals", [
        'id' => $id,
        'user_id' => $_SESSION['id']
    ]);

    // Jika data berhasil dihapus, hapus juga file fotonya
    if ($hasil && !empty($data_jurnal['foto'])) {
        $lokasi_foto = "../" . $data_jurnal['foto'];

        if (file_exists($lokasi_foto)) {
            unlink($lokasi_foto);
        }
    }
}

header("Location: jurnal.php");
exit;
?>
