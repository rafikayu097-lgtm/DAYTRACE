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

// Mengambil jurnal berdasarkan ID dan pemiliknya
$data_jurnal = $db->get("journals", [
    'id' => $id,
    'user_id' => $_SESSION['id']
]);

if (!$data_jurnal) {
    header("Location: jurnal.php");
    exit;
}

$pesan = "";

if (isset($_POST['simpan'])) {

    $judul = trim($_POST['judul']);
    $isi = trim($_POST['isi']);
    $tanggal = $_POST['tanggal'];
    $nama_foto = $data_jurnal['foto'];

    $lokasi_foto_baru = null;

    if ($judul == "" || $isi == "" || $tanggal == "") {
        $pesan = "Semua kolom wajib diisi!";

    } else {

        // Jika pengguna memilih foto baru
        if (!empty($_FILES['foto']['name'])) {

            $folder_upload = __DIR__ . "/../assets/uploads/jurnal/";
            $ukuran_maksimal = 5 * 1024 * 1024;

            if (!is_dir($folder_upload)) {
                mkdir($folder_upload, 0777, true);
            }

            if ($_FILES['foto']['error'] != UPLOAD_ERR_OK) {
                $pesan = "Foto gagal diunggah! Silakan coba lagi.";

            } elseif ($_FILES['foto']['size'] > $ukuran_maksimal) {
                $pesan = "Ukuran foto maksimal 5 MB!";

            } else {

                $info_gambar = getimagesize($_FILES['foto']['tmp_name']);

                $tipe_diizinkan = [
                    'image/jpeg' => 'jpg',
                    'image/png' => 'png',
                    'image/webp' => 'webp'
                ];

                if ($info_gambar === false ||
                    !isset($tipe_diizinkan[$info_gambar['mime']])) {

                    $pesan = "Format foto harus JPG, PNG, atau WEBP!";

                } else {

                    $ekstensi = $tipe_diizinkan[$info_gambar['mime']];
                    $nama_file = uniqid() . "." . $ekstensi;

                    if (move_uploaded_file(
                        $_FILES['foto']['tmp_name'],
                        $folder_upload . $nama_file
                    )) {

                        $nama_foto = "assets/uploads/jurnal/" . $nama_file;
                        $lokasi_foto_baru = $folder_upload . $nama_file;

                    } else {
                        $pesan = "Gagal menyimpan foto baru!";
                    }
                }
            }
        }
    }

    // Memperbarui data jurnal
    if ($pesan == "") {

        $data = [
            'judul' => $judul,
            'isi' => $isi,
            'tanggal' => $tanggal,
            'foto' => $nama_foto
        ];

        $hasil = $db->save("journals", $data, [
            'id' => $id,
            'user_id' => $_SESSION['id']
        ]);

        if ($hasil) {

            // Hapus foto lama setelah database berhasil diperbarui
            if ($lokasi_foto_baru != null &&
                !empty($data_jurnal['foto']) &&
                file_exists(__DIR__ . "/../" . $data_jurnal['foto'])) {

                unlink(__DIR__ . "/../" . $data_jurnal['foto']);
            }

            header("Location: jurnal.php");
            exit;

        } else {

            // Hapus foto baru jika database gagal diperbarui
            if ($lokasi_foto_baru != null &&
                file_exists($lokasi_foto_baru)) {

                unlink($lokasi_foto_baru);
            }

            $pesan = "Jurnal gagal diperbarui!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Jurnal | DAYTRACE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="../assets/css/jurnal.css">
    <link rel="stylesheet" href="../assets/css/latar.css">
</head>

<body>

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-7">

            <div class="card form-jurnal shadow-sm">
                <div class="card-body p-4 p-md-5">

                    <h3 class="judul-halaman mb-2">
                        Edit Jurnal
                    </h3>

                    <p class="deskripsi-halaman mb-4">
                        Perbarui cerita dan pengalamanmu.
                    </p>

                    <?php if ($pesan != "") { ?>
                        <div class="alert alert-danger">
                            <?php echo htmlspecialchars($pesan); ?>
                        </div>
                    <?php } ?>

                    <form method="POST" enctype="multipart/form-data">

                        <div class="mb-3">
                            <label class="form-label">Judul Jurnal</label>

                            <input
                                type="text"
                                name="judul"
                                class="form-control"
                                value="<?php echo htmlspecialchars($_POST['judul'] ?? $data_jurnal['judul'], ENT_QUOTES, 'UTF-8'); ?>"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanggal</label>

                            <input
                                type="date"
                                name="tanggal"
                                class="form-control"
                                value="<?php echo htmlspecialchars($_POST['tanggal'] ?? $data_jurnal['tanggal'], ENT_QUOTES, 'UTF-8'); ?>"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Cerita</label>

                            <textarea
                                name="isi"
                                class="form-control"
                                rows="5"
                                required><?php echo htmlspecialchars($_POST['isi'] ?? $data_jurnal['isi'], ENT_QUOTES, 'UTF-8'); ?></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Foto Saat Ini</label>

                            <?php if (!empty($data_jurnal['foto'])) { ?>
                                <div class="mb-3">
                                    <img
                                        src="../<?php echo htmlspecialchars($data_jurnal['foto'], ENT_QUOTES, 'UTF-8'); ?>"
                                        class="foto-jurnal">
                                </div>
                            <?php } else { ?>
                                <p class="text-muted">Belum ada foto.</p>
                            <?php } ?>

                            <label class="form-label">Ganti Foto (Opsional)</label>

                            <input
                                type="file"
                                name="foto"
                                class="form-control"
                                accept=".jpg,.jpeg,.png,.webp">

                            <small class="text-muted">
                                Format JPG, PNG, WEBP. Maksimal 5 MB.
                                Kosongkan jika tidak ingin mengganti foto.
                            </small>
                        </div>

                        <div class="d-flex gap-2 flex-wrap">

                            <button
                                type="submit"
                                name="simpan"
                                class="btn btn-simpan px-4">
                                Simpan Perubahan
                            </button>

                            <a href="jurnal.php" class="btn btn-kembali px-4">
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