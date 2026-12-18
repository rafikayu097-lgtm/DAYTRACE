
<?php
session_start();
error_reporting(0);

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'pengguna') {
    header("Location: ../login.php");
    exit;
}

require_once "../config.php";
$db = new Database();

// Mengubah status aktivitas ketika checklist diklik
if (isset($_POST['ubah_status'])) {
    $id_aktivitas = $_POST['id_aktivitas'];

    $data = $db->get("activities", [
        'id' => $id_aktivitas,
        'user_id' => $_SESSION['id']
    ]);

    if ($data) {
        $status_baru = ($data['status'] == 'selesai') ? 'belum' : 'selesai';

        $db->save("activities", [
            'status' => $status_baru
        ], [
            'id' => $id_aktivitas,
            'user_id' => $_SESSION['id']
        ]);
    }

    header("Location: aktivitas.php");
    exit;
}

// Mengambil data aktivitas pengguna
$data_aktivitas = $db->getWhere("activities", [
    'user_id' => $_SESSION['id']
]);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aktivitas Saya | DAYTRACE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="../assets/css/aktivitas.css">
    <link rel="stylesheet" href="../assets/css/latar.css">
    
    </style>
</head>

<body>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="judul-halaman">Aktivitas Saya</h2>
            <p class="deskripsi-halaman mb-0">
                Atur dan pantau kegiatan sehari-harimu.
            </p>
        </div>

        <div class="d-flex align-items-center gap-2">
            <a href="index.php" class="btn btn-outline-secondary">
                Kembali
            </a>

            <a href="tambah-aktivitas.php" class="btn btn-tambah">
                + Tambah Aktivitas
            </a>
        </div>
    </div>

    <div class="row g-4">

        <?php if (count($data_aktivitas) > 0) { ?>

            <?php foreach ($data_aktivitas as $aktivitas) { ?>

                <div class="col-md-6 col-lg-4">

                    <div class="card kartu-aktivitas h-100 shadow-sm border-0">
                        <div class="card-body d-flex flex-column">

                            <div class="bagian-judul">
                                <h5 class="judul-aktivitas mb-0">
                                    <?php echo htmlspecialchars($aktivitas['nama_kegiatan']); ?>
                                </h5>

                                <form method="POST">
                                    <input type="hidden" name="id_aktivitas"
                                        value="<?php echo $aktivitas['id']; ?>">

                                    <button type="submit" name="ubah_status"
                                        class="checklist <?php echo ($aktivitas['status'] == 'selesai') ? 'checklist-selesai' : 'checklist-belum'; ?>"
                                        title="Klik untuk mengubah status">

                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            width="16" height="16" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor"
                                            stroke-width="3" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="m5 12 4 4L19 6"/>
                                        </svg>

                                    </button>
                                </form>
                            </div>

                            <p class="info-aktivitas mb-2">
                                <strong>Tanggal:</strong>
                                <?php echo htmlspecialchars($aktivitas['tanggal']); ?>
                            </p>

                            <p class="info-aktivitas mb-3">
                                <strong>Waktu:</strong>
                                <?php echo !empty($aktivitas['waktu']) ? htmlspecialchars($aktivitas['waktu']) : '-'; ?>
                            </p>

                            <p class="isi-aktivitas">
                                <?php echo nl2br(htmlspecialchars($aktivitas['deskripsi'] ?? '')); ?>
                            </p>

                            <div class="status-text mt-auto text-center">
                                <?php if ($aktivitas['status'] == 'selesai') { ?>
                                    <span class="badge status-selesai rounded-pill px-3 py-2">
                                        Selesai
                                    </span>
                                <?php } else { ?>
                                    <span class="badge status-belum rounded-pill px-3 py-2">
                                        Belum selesai
                                    </span>
                                <?php } ?>
                            </div>

                            <div class="mt-auto pt-2 aksi-kartu">
                                <a
                                    href="edit-aktivitas.php?id=<?php echo $aktivitas['id']; ?>"
                                    class="btn btn-edit btn-sm">
                                    Edit
                                </a>

                                <a
                                    href="hapus-aktivitas.php?id=<?php echo $aktivitas['id']; ?>"
                                    class="btn btn-hapus btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus aktivitas ini?')">
                                    Hapus
                                </a>
                            </div>

                        </div>
                    </div>

                </div>

            <?php } ?>

        <?php } else { ?>

            <div class="col-12 text-center py-5">
                <h5>Belum ada aktivitas.</h5>
                <p class="text-muted">
                    Yuk, mulai catat kegiatanmu!
                </p>
            </div>

        <?php } ?>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/tema.js"></script>
</body>
</html>
