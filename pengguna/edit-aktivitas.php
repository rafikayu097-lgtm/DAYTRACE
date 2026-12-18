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

if (!$data_aktivitas) {
    header("Location: aktivitas.php");
    exit;
}

$pesan = "";

if (isset($_POST['simpan'])) {

    $nama_kegiatan = trim($_POST['nama_kegiatan'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $tanggal = $_POST['tanggal'] ?? '';
    $waktu = $_POST['waktu'] ?? '';
    $status = $_POST['status'] ?? '';

    if ($nama_kegiatan == "" || $tanggal == "") {
        $pesan = "Nama kegiatan dan tanggal wajib diisi!";

    } elseif (!in_array($status, ['belum', 'selesai'])) {
        $pesan = "Status aktivitas tidak valid!";

    } else {

        $data = [
            'nama_kegiatan' => $nama_kegiatan,
            'deskripsi' => $deskripsi,
            'tanggal' => $tanggal,
            'waktu' => $waktu == "" ? null : $waktu,
            'status' => $status
        ];

        $hasil = $db->save("activities", $data, [
            'id' => $id,
            'user_id' => $_SESSION['id']
        ]);

        if ($hasil) {
            header("Location: aktivitas.php");
            exit;
        } else {
            $pesan = "Aktivitas gagal diperbarui!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Aktivitas | DAYTRACE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="../assets/css/aktivitas.css">
    <link rel="stylesheet" href="../assets/css/latar.css">
</head>

<body>

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-7">

            <div class="card form-aktivitas shadow-sm">
                <div class="card-body p-4 p-md-5">

                    <h3 class="judul-halaman mb-2">Edit Aktivitas</h3>

                    <p class="deskripsi-halaman mb-4">
                        Perbarui informasi kegiatanmu.
                    </p>

                    <?php if ($pesan != "") { ?>
                        <div class="alert alert-danger">
                            <?php echo htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8'); ?>
                        </div>
                    <?php } ?>

                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">Nama Kegiatan</label>

                            <input
                                type="text"
                                name="nama_kegiatan"
                                class="form-control"
                                value="<?php echo htmlspecialchars($_POST['nama_kegiatan'] ?? $data_aktivitas['nama_kegiatan'], ENT_QUOTES, 'UTF-8'); ?>"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>

                            <textarea
                                name="deskripsi"
                                class="form-control"
                                rows="4"><?php echo htmlspecialchars($_POST['deskripsi'] ?? $data_aktivitas['deskripsi'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanggal</label>

                            <input
                                type="date"
                                name="tanggal"
                                class="form-control"
                                value="<?php echo htmlspecialchars($_POST['tanggal'] ?? $data_aktivitas['tanggal'], ENT_QUOTES, 'UTF-8'); ?>"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Waktu (Opsional)</label>

                            <input
                                type="time"
                                name="waktu"
                                class="form-control"
                                value="<?php echo htmlspecialchars($_POST['waktu'] ?? $data_aktivitas['waktu'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Status</label>

                            <select name="status" class="form-select">

                                <option value="belum"
                                    <?php echo (($_POST['status'] ?? $data_aktivitas['status']) == 'belum') ? 'selected' : ''; ?>>
                                    Belum Selesai
                                </option>

                                <option value="selesai"
                                    <?php echo (($_POST['status'] ?? $data_aktivitas['status']) == 'selesai') ? 'selected' : ''; ?>>
                                    Selesai
                                </option>

                            </select>
                        </div>

                        <div class="d-flex gap-2 flex-wrap">

                            <button type="submit" name="simpan" class="btn btn-simpan px-4">
                                Simpan Perubahan
                            </button>

                            <a href="aktivitas.php" class="btn btn-kembali px-4">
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