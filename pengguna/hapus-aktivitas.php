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
    header("Location: aktivitas.php");
    exit;
}

// Mengambil aktivitas milik pengguna
$data_aktivitas = $db->get("activities", [
    'id' => $id,
    'user_id' => $_SESSION['id']
]);

if ($data_aktivitas) {

    // Menghapus aktivitas dari database
    $db->del("activities", [
        'id' => $id,
        'user_id' => $_SESSION['id']
    ]);
}

header("Location: aktivitas.php");
exit;
?>
