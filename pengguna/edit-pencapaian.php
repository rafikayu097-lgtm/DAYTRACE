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

if (!$pencapaian) {
    header("Location: pencapaian.php");
    exit;
}

$pesan = "";

$judul = $pencapaian['judul'];
$deskripsi = $pencapaian['deskripsi'];
$tanggal = $pencapaian['tanggal'];

if (isset($_POST['simpan'])) {

    $judul = trim($_POST['judul'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $tanggal = $_POST['tanggal'] ?? '';

    if ($judul == "" || $tanggal == "") {
        $pesan = "Judul dan tanggal pencapaian wajib diisi!";
    } else {

        $data = [
            'judul' => $judul,
            'deskripsi' => $deskripsi,
            'tanggal' => $tanggal
        ];

        $hasil = $db->save("achievements", $data, [
            'id' => $id,
            'user_id' => $_SESSION['id']
        ]);

        if ($hasil) {
            header("Location: pencapaian.php");
            exit;
        } else {
            $pesan = "Pencapaian gagal diperbarui!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pencapaian | DAYTRACE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="../assets/css/pencapaian.css">
    <link rel="stylesheet" href="../assets/css/latar.css">
</head>

<body>

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-7">

            <div class="card form-pencapaian shadow-sm">
                <div class="card-body p-4 p-md-5">

                    <h3 class="judul-halaman mb-2">Edit Pencapaian</h3>

                    <p class="deskripsi-halaman mb-4">
                        Perbarui catatan keberhasilanmu.
                    </p>

                    <?php if ($pesan != "") { ?>
                        <div class="alert alert-danger">
                            <?php echo htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8'); ?>
                        </div>
                    <?php } ?>

                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">Judul Pencapaian</label>

                            <input
                                type="text"
                                name="judul"
                                class="form-control"
                                value="<?php echo htmlspecialchars($judul, ENT_QUOTES, 'UTF-8'); ?>"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>

                            <textarea
                                name="deskripsi"
                                class="form-control"
                                rows="4"><?php echo htmlspecialchars($deskripsi, ENT_QUOTES, 'UTF-8'); ?></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Tanggal Pencapaian</label>

                            <input
                                type="date"
                                name="tanggal"
                                class="form-control"
                                value="<?php echo htmlspecialchars($tanggal, ENT_QUOTES, 'UTF-8'); ?>"
                                required>
                        </div>

                        <div class="d-flex gap-2 flex-wrap">

                            <button type="submit" name="simpan" class="btn btn-simpan px-4">
                                Simpan Perubahan
                            </button>

                            <a href="pencapaian.php" class="btn btn-kembali px-4">
                                Kembali
                            </a>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>
<script src="../assets/js/tema.js"></script>
</body>
</html>