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

    $judul = trim($_POST['judul']);
    $isi = trim($_POST['isi']);
    $tanggal = $_POST['tanggal'];
    $nama_foto = null;
    $lokasi_foto = null;

    if ($judul == "" || $isi == "" || $tanggal == "") {
        $pesan = "Semua kolom wajib diisi!";

    } else {

        // Proses upload foto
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

                    // Menggunakan ekstensi berdasarkan tipe gambar
                    $ekstensi = $tipe_diizinkan[$info_gambar['mime']];
                    $nama_file = uniqid() . "." . $ekstensi;

                    if (move_uploaded_file(
                        $_FILES['foto']['tmp_name'],
                        $folder_upload . $nama_file
                    )) {

                        $nama_foto = "assets/uploads/jurnal/" . $nama_file;
                        $lokasi_foto = $folder_upload . $nama_file;

                    } else {
                        $pesan = "Gagal menyimpan foto!";
                    }
                }
            }
        }
    }

    // Menyimpan data jurnal
    if ($pesan == "") {

        $data = [
            'user_id' => $_SESSION['id'],
            'judul' => $judul,
            'isi' => $isi,
            'foto' => $nama_foto,
            'tanggal' => $tanggal
        ];

        $hasil = $db->insert("journals", $data);

        if ($hasil == 1) {
            header("Location: jurnal.php");
            exit;

        } else {

            // Menghapus foto jika data gagal disimpan
            if ($lokasi_foto != null && file_exists($lokasi_foto)) {
                unlink($lokasi_foto);
            }

            $pesan = "Jurnal gagal disimpan!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Jurnal | DAYTRACE</title>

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
                        Tambah Jurnal
                    </h3>

                    <p class="deskripsi-halaman mb-4">
                        Abadikan cerita dan pengalaman harianmu.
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
                                placeholder="Contoh: Hari Pertama Kuliah"
                                value="<?php echo htmlspecialchars($_POST['judul'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanggal</label>

                            <input
                                type="date"
                                name="tanggal"
                                class="form-control"
                                value="<?php echo htmlspecialchars($_POST['tanggal'] ?? date('Y-m-d')); ?>"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Cerita</label>

                            <textarea
                                name="isi"
                                class="form-control"
                                rows="5"
                                placeholder="Ceritakan pengalamanmu hari ini..."
                                required><?php echo htmlspecialchars($_POST['isi'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Foto (Opsional)</label>

                            <input
                                type="file"
                                name="foto"
                                class="form-control"
                                accept=".jpg,.jpeg,.png,.webp">

                            <small class="text-muted">
                                Format JPG, PNG, WEBP. Maksimal 5 MB.
                            </small>
                        </div>

                        <div class="d-flex gap-2 flex-wrap">

                            <button
                                type="submit"
                                name="simpan"
                                class="btn btn-simpan px-4">
                                Simpan Jurnal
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/tema.js"></script>
</body>
</html>