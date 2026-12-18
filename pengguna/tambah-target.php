<?php
session_start();
error_reporting(0);

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'pengguna') {
    header("Location: ../login.php");
    exit;
}

require_once "../config.php";
$db = new Database();

$pesan = "";

if (isset($_POST['simpan'])) {

    $judul = trim($_POST['judul'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $target_tanggal = $_POST['target_tanggal'] ?? '';

    if ($judul == "") {
        $pesan = "Judul target wajib diisi!";

    } else {

        $data = [
            'user_id' => $_SESSION['id'],
            'judul' => $judul,
            'deskripsi' => $deskripsi,
            'target_tanggal' => $target_tanggal == "" ? null : $target_tanggal,
            'status' => 'proses'
        ];

        $hasil = $db->insert("goals", $data);

        if ($hasil == 1) {
            header("Location: target.php");
            exit;
        } else {
            $pesan = "Target gagal disimpan!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Target | DAYTRACE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="../assets/css/target.css">
    <link rel="stylesheet" href="../assets/css/latar.css">
</head>

<body>

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-7">

            <div class="card form-target shadow-sm">
                <div class="card-body p-4 p-md-5">

                    <h3 class="judul-halaman mb-2">Tambah Target</h3>

                    <p class="deskripsi-halaman mb-4">
                        Tuliskan target yang ingin kamu capai.
                    </p>

                    <?php if ($pesan != "") { ?>
                        <div class="alert alert-danger">
                            <?php echo htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8'); ?>
                        </div>
                    <?php } ?>

                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">Judul Target</label>

                            <input
                                type="text"
                                name="judul"
                                class="form-control"
                                placeholder="Contoh: Belajar bahasa Inggris"
                                value="<?php echo htmlspecialchars($_POST['judul'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>

                            <textarea
                                name="deskripsi"
                                class="form-control"
                                rows="4"
                                placeholder="Ceritakan target yang ingin dicapai..."><?php echo htmlspecialchars($_POST['deskripsi'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Tanggal Target (Opsional)</label>

                            <input
                                type="date"
                                name="target_tanggal"
                                class="form-control"
                                value="<?php echo htmlspecialchars($_POST['target_tanggal'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>

                        <div class="d-flex gap-2 flex-wrap">

                            <button type="submit" name="simpan" class="btn btn-simpan px-4">
                                Simpan Target
                            </button>

                            <a href="target.php" class="btn btn-kembali px-4">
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