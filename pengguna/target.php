
<?php
session_start();
error_reporting(0);

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'pengguna') {
    header("Location: ../login.php");
    exit;
}

require_once "../config.php";
$db = new Database();

// Mengubah status target
if (isset($_POST['ubah_status'])) {

    $id_target = $_POST['id_target'];
    $pilihan = $_POST['pilihan_pencapaian'];

    $target_data = $db->get("goals", [
        'id' => $id_target,
        'user_id' => $_SESSION['id']
    ]);

    if ($target_data && $target_data['status'] == 'proses') {

        // Mengubah status target menjadi tercapai
        $db->save("goals", [
            'status' => 'tercapai'
        ], [
            'id' => $id_target,
            'user_id' => $_SESSION['id']
        ]);

        // Memasukkan ke pencapaian hanya jika pengguna memilih Ya
        if ($pilihan == 'ya') {

            $cek_pencapaian = $db->get("achievements", [
                'user_id' => $_SESSION['id'],
                'judul' => $target_data['judul'],
                'deskripsi' => $target_data['deskripsi']
            ]);

            if (!$cek_pencapaian) {
                $db->insert("achievements", [
                    'user_id' => $_SESSION['id'],
                    'judul' => $target_data['judul'],
                    'deskripsi' => $target_data['deskripsi'],
                    'tanggal' => date('Y-m-d')
                ]);
            }
        }
    }

    header("Location: target.php");
    exit;
}


// Mengambil data target pengguna
$data_target = $db->getWhere("goals", [
    'user_id' => $_SESSION['id']
]);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Target Pribadi | DAYTRACE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="../assets/css/target.css">
    <link rel="stylesheet" href="../assets/css/latar.css">
</head>

<body>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h2 class="judul-halaman">Target Pribadi</h2>
            <p class="deskripsi-halaman mb-0">
                Atur dan pantau target yang ingin kamu capai.
            </p>
        </div>

        <div class="d-flex align-items-center gap-2">
            <a href="index.php" class="btn btn-outline-secondary">
                Kembali
            </a>

            <a href="tambah-target.php" class="btn btn-tambah">
                + Tambah Target
            </a>
        </div>

    </div>

    <div class="row g-4">

        <?php if (count($data_target) > 0) { ?>

            <?php foreach ($data_target as $target) { ?>

                <div class="col-md-6 col-lg-4">

                    <div class="card kartu-target h-100 shadow-sm border-0">

                        <div class="card-body d-flex flex-column">

                            <div class="bagian-judul">

                                <h5 class="judul-target mb-0">
                                    <?php echo htmlspecialchars($target['judul']); ?>
                                </h5>

                                <?php if ($target['status'] == 'tercapai') { ?>

                                    <button type="button"
                                        class="checklist checklist-tercapai"
                                        disabled
                                        title="Target sudah tercapai">

                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            width="16" height="16" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor"
                                            stroke-width="3" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="m5 12 4 4L19 6"/>
                                        </svg>

                                    </button>

                                <?php } else { ?>
                                    <form method="POST"
                                        onsubmit="document.getElementById('pilihan_pencapaian_<?php echo $target['id']; ?>').value = confirm('Apakah target ini ingin dimasukkan ke halaman Pencapaian?\n\nKlik OK untuk Ya, atau Cancel untuk Tidak.') ? 'ya' : 'tidak'; return true;">

                                        <input type="hidden" name="id_target"
                                            value="<?php echo $target['id']; ?>">

                                        <input type="hidden" name="pilihan_pencapaian"
                                            id="pilihan_pencapaian_<?php echo $target['id']; ?>"
                                            value="tidak">

                                        <button type="submit" name="ubah_status"
                                            class="checklist checklist-belum"
                                            title="Tandai target tercapai">

                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                width="16" height="16" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor"
                                                stroke-width="3" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path d="m5 12 4 4L19 6"/>
                                            </svg>

                                        </button>

                                    </form>

                                <?php } ?>

                            </div>

                            <p class="isi-target">
                                <?php echo nl2br(htmlspecialchars($target['deskripsi'])); ?>
                            </p>

                            <p class="info-target mb-3">
                                <strong>Tanggal Target:</strong><br>
                                <?php echo $target['target_tanggal'] ? date('d-m-Y', strtotime($target['target_tanggal'])) : '-'; ?>
                            </p>

                            <div class="status-target mt-auto text-center">

                                <?php if ($target['status'] == 'tercapai') { ?>

                                    <span class="badge status-tercapai rounded-pill px-3 py-2">
                                        Tercapai
                                    </span>

                                <?php } else { ?>

                                    <span class="badge status-proses rounded-pill px-3 py-2">
                                        Belum tercapai
                                    </span>

                                <?php } ?>

                            </div>

                            <div class="mt-auto pt-3 aksi-kartu">

                                <a href="edit-target.php?id=<?php echo $target['id']; ?>"
                                   class="btn btn-edit btn-sm">
                                    Edit
                                </a>

                                <a href="hapus-target.php?id=<?php echo $target['id']; ?>"
                                   class="btn btn-hapus btn-sm"
                                   onclick="return confirm('Yakin ingin menghapus target ini?')">
                                    Hapus
                                </a>

                            </div>

                        </div>
                    </div>

                </div>

            <?php } ?>

        <?php } else { ?>

            <div class="col-12 text-center py-5">
                <h5>Belum ada target pribadi.</h5>
                <p class="text-muted">
                    Yuk, tambahkan target pertamamu!
                </p>
            </div>

        <?php } ?>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/tema.js"></script>
</body>
</html>