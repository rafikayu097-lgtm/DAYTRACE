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
    header("Location: target.php");
    exit;
}

// Mengambil target berdasarkan ID dan pemiliknya
$target = $db->get("goals", [
    'id' => $id,
    'user_id' => $_SESSION['id']
]);

if ($target) {

    // Jika target sudah tercapai, hapus pencapaian yang terkait
    if ($target['status'] == 'tercapai') {

        $db->del("achievements", [
            'user_id' => $_SESSION['id'],
            'judul' => $target['judul'],
            'deskripsi' => $target['deskripsi']
        ]);

    }

    // Menghapus target
    $db->del("goals", [
        'id' => $id,
        'user_id' => $_SESSION['id']
    ]);
}

header("Location: target.php");
exit;
?>
