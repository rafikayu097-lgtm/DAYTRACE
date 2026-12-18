<?php
session_start();
error_reporting(0);

// Cek login
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'pengguna') {
    header("Location: ../login.php");
    exit;
}

require_once "../config.php";
$db = new Database();

// Ambil jurnal milik pengguna
$data_jurnal = $db->getWhere("journals", ['user_id' => $_SESSION['id']]);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jurnal Saya | DAYTRACE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/jurnal.css?v=<?= filemtime('../assets/css/jurnal.css') ?>" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/latar.css">
</head>

<body>

<div class="container py-5">

    <!-- HEADER HALAMAN -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="judul-halaman">Jurnal Saya</h2>
            <p class="deskripsi-halaman mb-0">Semua cerita dan pengalaman yang kamu simpan.</p>
        </div>

        <div class="d-flex align-items-center gap-2">
            <a href="index.php" class="btn btn-outline-secondary">Kembali</a>
            <a href="tambah-jurnal.php" class="btn btn-tambah">+ Tambah Jurnal</a>
        </div>
    </div>

    <!-- DAFTAR JURNAL -->
    <div class="row g-4">

        <?php if (count($data_jurnal) > 0) { ?>
            <?php foreach ($data_jurnal as $jurnal) { ?>

                <div class="col-md-6 col-lg-4">
                    <div class="card kartu-jurnal h-100 shadow-sm border-0">

                        <!-- Foto -->
                        <?php if (!empty($jurnal['foto'])) { ?>
                            <img src="../<?= htmlspecialchars($jurnal['foto']) ?>" class="foto-jurnal-kartu" alt="Foto jurnal">
                        <?php } else { ?>
                            <div class="tanpa-foto">Belum ada foto</div>
                        <?php } ?>

                        <!-- Isi kartu -->
                        <div class="card-body d-flex flex-column">
                            <h5 class="judul-jurnal mb-3"><?= htmlspecialchars($jurnal['judul']) ?></h5>
                            <p class="tanggal-jurnal mb-2"><?= htmlspecialchars($jurnal['tanggal']) ?></p>
                            <p class="isi-jurnal"><?= htmlspecialchars($jurnal['isi']) ?></p>

                            <div class="aksi-kartu">
                                <a href="edit-jurnal.php?id=<?= $jurnal['id'] ?>" class="btn btn-edit btn-sm">Edit</a>
                                <a href="hapus-jurnal.php?id=<?= $jurnal['id'] ?>" class="btn btn-hapus btn-sm"
                                   onclick="return confirm('Yakin ingin menghapus jurnal ini?')">Hapus</a>
                            </div>
                        </div>

                    </div>
                </div>

            <?php } ?>
        <?php } else { ?>

            <!-- Jika belum ada jurnal -->
            <div class="col-12 text-center py-5">
                <h5>Belum ada jurnal.</h5>
                <p class="text-muted">Yuk, mulai abadikan cerita harianmu!</p>
            </div>

        <?php } ?>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/tema.js"></script>
</body>
</html>