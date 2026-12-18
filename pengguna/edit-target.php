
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

if (!$target) {
    header("Location: target.php");
    exit;
}

$pesan = "";

if (isset($_POST['simpan'])) {

    $judul = trim($_POST['judul'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $target_tanggal = $_POST['target_tanggal'] ?? '';
    $status = $_POST['status'] ?? '';

    if ($judul == "") {
        $pesan = "Judul target wajib diisi!";

    } elseif (!in_array($status, ['proses', 'tercapai'])) {
        $pesan = "Status target tidak valid!";

    } else {

        $data = [
            'judul' => $judul,
            'deskripsi' => $deskripsi,
            'target_tanggal' => $target_tanggal == "" ? null : $target_tanggal,
            'status' => $status
        ];

        $hasil = $db->save("goals", $data, [
            'id' => $id,
            'user_id' => $_SESSION['id']
        ]);

        if ($hasil) {

            // Jika status dikembalikan menjadi proses
            if ($target['status'] == 'tercapai' && $status == 'proses') {

                // Hapus pencapaian yang sebelumnya berasal dari target ini
                $db->del("achievements", [
                    'user_id' => $_SESSION['id'],
                    'judul' => $target['judul'],
                    'deskripsi' => $target['deskripsi']
                ]);

            }

            // Jika target tetap tercapai, perbarui data pencapaiannya
            elseif ($target['status'] == 'tercapai' && $status == 'tercapai') {

                $db->save("achievements", [
                    'judul' => $judul,
                    'deskripsi' => $deskripsi
                ], [
                    'user_id' => $_SESSION['id'],
                    'judul' => $target['judul'],
                    'deskripsi' => $target['deskripsi']
                ]);

            }

            header("Location: target.php");
            exit;

        } else {
            $pesan = "Target gagal diperbarui!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Target | DAYTRACE</title>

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

                    <h3 class="judul-halaman mb-2">Edit Target</h3>

                    <p class="deskripsi-halaman mb-4">
                        Perbarui target pribadimu.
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
                                value="<?php echo htmlspecialchars($_POST['judul'] ?? $target['judul'], ENT_QUOTES, 'UTF-8'); ?>"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>

                            <textarea
                                name="deskripsi"
                                class="form-control"
                                rows="4"><?php echo htmlspecialchars($_POST['deskripsi'] ?? $target['deskripsi'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanggal Target (Opsional)</label>

                            <input
                                type="date"
                                name="target_tanggal"
                                class="form-control"
                                value="<?php echo htmlspecialchars($_POST['target_tanggal'] ?? $target['target_tanggal'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Status</label>

                            <select name="status" class="form-select">

                                <option value="proses"
                                    <?php echo (($_POST['status'] ?? $target['status']) == 'proses') ? 'selected' : ''; ?>>
                                    Proses
                                </option>

                                <option value="tercapai"
                                    <?php echo (($_POST['status'] ?? $target['status']) == 'tercapai') ? 'selected' : ''; ?>>
                                    Tercapai
                                </option>

                            </select>
                        </div>

                        <div class="d-flex gap-2 flex-wrap">

                            <button type="submit" name="simpan" class="btn btn-simpan px-4">
                                Simpan Perubahan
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