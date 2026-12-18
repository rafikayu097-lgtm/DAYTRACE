<?php
session_start();
error_reporting(0);

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'pengguna') {
    header("Location: ../login.php");
    exit;
}

require_once "../config.php";
$db = new Database();

$data_pencapaian = $db->getWhere("achievements", [
    'user_id' => $_SESSION['id']
]);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pencapaian | DAYTRACE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="../assets/css/pencapaian.css">
    <link rel="stylesheet" href="../assets/css/latar.css">
</head>

<body>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h2 class="judul-halaman">Pencapaian Saya</h2>
            <p class="deskripsi-halaman mb-0">
                Simpan setiap keberhasilan kecil maupun besar.
            </p>
        </div>

        <div class="d-flex align-items-center gap-2">
            <a href="index.php" class="btn btn-outline-secondary">
                Kembali
            </a>

            <a href="tambah-pencapaian.php" class="btn btn-tambah">
                + Tambah Pencapaian
            </a>
        </div>

    </div>

    <div class="row g-4">

        <?php if (count($data_pencapaian) > 0) { ?>

            <?php foreach ($data_pencapaian as $pencapaian) { ?>

                <div class="col-md-6 col-lg-4">

                    <div class="card kartu-pencapaian h-100 shadow-sm border-0">

                        <div class="card-body d-flex flex-column">

                            <h5 class="judul-pencapaian mb-3">
                                <?php echo htmlspecialchars($pencapaian['judul']); ?>
                            </h5>

                            <p class="isi-pencapaian">
                                <?php echo nl2br(htmlspecialchars($pencapaian['deskripsi'])); ?>
                            </p>

                            <p class="tanggal-pencapaian">
                                <strong>Tanggal:</strong>
                                <?php echo date('d-m-Y', strtotime($pencapaian['tanggal'])); ?>
                            </p>

                            <div class="aksi-kartu">

                                <a href="edit-pencapaian.php?id=<?php echo $pencapaian['id']; ?>"
                                   class="btn btn-edit btn-sm">
                                    Edit
                                </a>

                                <a href="hapus-pencapaian.php?id=<?php echo $pencapaian['id']; ?>"
                                   class="btn btn-hapus btn-sm"
                                   onclick="return confirm('Yakin ingin menghapus pencapaian ini?')">
                                    Hapus
                                </a>

                            </div>

                        </div>
                    </div>

                </div>

            <?php } ?>

        <?php } else { ?>

            <div class="col-12 text-center py-5">
                <h5>Belum ada pencapaian.</h5>
                <p class="text-muted">
                    Yuk, abadikan keberhasilanmu!
                </p>
            </div>

        <?php } ?>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/tema.js"></script>
</body>
</html>