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
    header("Location: pencapaian.php");
    exit;
}

// Mengambil pencapaian berdasarkan ID dan pemiliknya
$pencapaian = $db->get("achievements", [
    'id' => $id,
    'user_id' => $_SESSION['id']
]);

// Menghapus pencapaian jika ditemukan
if ($pencapaian) {
    $db->del("achievements", [
        'id' => $id,
        'user_id' => $_SESSION['id']
    ]);
}

header("Location: pencapaian.php");
exit;
?>
