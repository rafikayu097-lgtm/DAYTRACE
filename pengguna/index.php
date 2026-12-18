
<?php
session_start();
error_reporting(0);

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'pengguna') {
    header("Location: ../login.php");
    exit;
}

require_once "../config.php";
$db = new Database();
$id_user = $_SESSION['id'];

// Mengambil data pengguna
$tabel = ['journals', 'activities', 'goals', 'achievements'];
$data = [];
$total = [];

foreach ($tabel as $nama_tabel) {
    $data[$nama_tabel] = $db->getWhere($nama_tabel, ['user_id' => $id_user]);
    $data[$nama_tabel] = is_array($data[$nama_tabel]) ? $data[$nama_tabel] : [];
    $total[$nama_tabel] = $db->countWhere($nama_tabel, ['user_id' => $id_user]);

    shuffle($data[$nama_tabel]);
    $data[$nama_tabel] = array_slice($data[$nama_tabel], 0, 2);
}

// Notifikasi
$notifikasi = [];
$batas_aktivitas = date('Y-m-d', strtotime('+3 days'));
$batas_target = date('Y-m-d', strtotime('+7 days'));

foreach ($data['activities'] as $aktivitas) {
    // Data aktivitas diambil lagi agar notifikasi memeriksa seluruh data
}

$semua_aktivitas = $db->getWhere("activities", ['user_id' => $id_user]);
$semua_target = $db->getWhere("goals", ['user_id' => $id_user]);

foreach (is_array($semua_aktivitas) ? $semua_aktivitas : [] as $aktivitas) {
    if ($aktivitas['status'] == 'belum' && !empty($aktivitas['tanggal']) && $aktivitas['tanggal'] <= $batas_aktivitas) {
        $notifikasi[] = [
            'jenis' => 'Aktivitas',
            'judul' => $aktivitas['nama_kegiatan'],
            'pesan' => 'Aktivitas belum selesai. Jadwal: ' . date('d-m-Y', strtotime($aktivitas['tanggal']))
        ];
    }
}

foreach (is_array($semua_target) ? $semua_target : [] as $target) {
    if ($target['status'] == 'proses' && !empty($target['target_tanggal']) && $target['target_tanggal'] <= $batas_target) {
        $notifikasi[] = [
            'jenis' => 'Target',
            'judul' => $target['judul'],
            'pesan' => 'Target masih dalam proses. Batas: ' . date('d-m-Y', strtotime($target['target_tanggal']))
        ];
    }
}

$total_notifikasi = count($notifikasi);

// Data ringkasan
$ringkasan = [
    ['judul' => 'Total Jurnal', 'jumlah' => $total['journals'], 'ikon' => 'journal-text'],
    ['judul' => 'Total Aktivitas', 'jumlah' => $total['activities'], 'ikon' => 'calendar-check'],
    ['judul' => 'Total Target', 'jumlah' => $total['goals'], 'ikon' => 'bullseye'],
    ['judul' => 'Total Pencapaian', 'jumlah' => $total['achievements'], 'ikon' => 'trophy']
];

// Data pratinjau
$bagian = [
    [
        'judul' => 'Cerita dari Jurnalmu',
        'deskripsi' => 'Beberapa catatan dari perjalananmu.',
        'data' => $data['journals'],
        'kosong' => 'Kamu belum memiliki catatan jurnal.',
        'nama' => 'judul',
        'isi' => 'isi',
        'tanggal' => 'tanggal',
        'link' => 'jurnal.php',
        'tombol' => 'Lihat Jurnal',
        'foto' => true
    ],
    [
        'judul' => 'Aktivitasmu',
        'deskripsi' => 'Lihat kembali kegiatan yang kamu catat.',
        'data' => $data['activities'],
        'kosong' => 'Belum ada aktivitas yang dicatat.',
        'nama' => 'nama_kegiatan',
        'isi' => 'deskripsi',
        'tanggal' => 'tanggal',
        'link' => 'aktivitas.php',
        'tombol' => 'Lihat Aktivitas',
        'foto' => false
    ],
    [
        'judul' => 'Target yang Kamu Buat',
        'deskripsi' => 'Terus bergerak menuju tujuanmu.',
        'data' => $data['goals'],
        'kosong' => 'Belum ada target yang dibuat.',
        'nama' => 'judul',
        'isi' => 'deskripsi',
        'tanggal' => 'target_tanggal',
        'link' => 'target.php',
        'tombol' => 'Lihat Target',
        'foto' => false
    ],
    [
        'judul' => 'Pencapaianmu',
        'deskripsi' => 'Setiap keberhasilan layak dirayakan.',
        'data' => $data['achievements'],
        'kosong' => 'Belum ada pencapaian yang dicatat.',
        'nama' => 'judul',
        'isi' => 'deskripsi',
        'tanggal' => 'tanggal',
        'link' => 'pencapaian.php',
        'tombol' => 'Lihat Pencapaian',
        'foto' => false
    ]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pengguna | DAYTRACE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/dashboard.css?v=<?= filemtime('../assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="../assets/css/latar.css">
</head>

<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <a href="index.php" class="brand">
        <img src="../assets/img/logo2.png" alt="Logo DAYTRACE" class="logo-sidebar">
        <span>DAYTRACE</span>
    </a>

    <div class="menu-label">MENU UTAMA</div>
    <a href="index.php" class="menu-link active">
        <i class="bi bi-house-door"></i><span>Beranda</span>
    </a>

    <div class="menu-label">FITUR</div>

    <?php
    $menu = [
        ['jurnal.php', 'journal-text', 'Jurnal'],
        ['aktivitas.php', 'calendar-check', 'Aktivitas'],
        ['target.php', 'bullseye', 'Target'],
        ['pencapaian.php', 'trophy', 'Pencapaian']
    ];

    foreach ($menu as $item) {
    ?>
        <a href="<?php echo $item[0]; ?>" class="menu-link">
            <i class="bi bi-<?php echo $item[1]; ?>"></i>
            <span><?php echo $item[2]; ?></span>
        </a>
    <?php } ?>

    <div class="sidebar-bottom">
        <div class="menu-label">AKUN</div>
        <a href="../logout.php" class="menu-link" onclick="return confirm('Yakin ingin logout?')">
            <i class="bi bi-box-arrow-left"></i><span>Logout</span>
        </a>
    </div>
</aside>

<!-- KONTEN UTAMA -->
<main class="main-content">

    <!-- TOPBAR -->
    <div class="topbar">
        <div class="dropdown">
            <button class="topbar-button" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-bell"></i>
                <?php if ($total_notifikasi > 0) { ?>
                    <span class="notification-dot"></span>
                <?php } ?>
            </button>

            <ul class="dropdown-menu dropdown-menu-end p-2">
                <li class="px-2 py-2">
                    <strong>Notifikasi</strong>
                    <small class="d-block text-secondary">
                        <?php echo $total_notifikasi; ?> pengingat
                    </small>
                </li>

                <li><hr class="dropdown-divider"></li>

                <?php if ($total_notifikasi > 0) { ?>
                    <?php foreach ($notifikasi as $notif) { ?>
                        <li>
                            <div class="dropdown-item">
                                <strong><?php echo htmlspecialchars($notif['jenis']); ?></strong>
                                <div class="fw-semibold"><?php echo htmlspecialchars($notif['judul']); ?></div>
                                <small><?php echo htmlspecialchars($notif['pesan']); ?></small>
                            </div>
                        </li>
                    <?php } ?>
                <?php } else { ?>
                    <li>
                        <div class="dropdown-item text-center">
                            <i class="bi bi-check-circle text-success"></i>
                            <p class="mb-0 mt-2">Belum ada pengingat untuk saat ini.</p>
                        </div>
                    </li>
                <?php } ?>
            </ul>
        </div>

        <button class="topbar-button" type="button" id="themeButton" title="Ganti tema">
            <i class="bi bi-moon-stars" id="themeIcon"></i>
        </button>
    </div>

    <!-- SAMBUTAN -->
    <section class="welcome welcome-banner">
        <div class="welcome-content">
            <h2>Halo, <?php echo htmlspecialchars($_SESSION['nama']); ?>!</h2>
            <p class="mb-2">Selamat datang kembali di ruang pribadi DAYTRACE.</p>
            <p class="mb-0">Setiap hari punya cerita, aktivitas, dan pencapaian yang layak dikenang.</p>
        </div>
    </section>

    <!-- RINGKASAN -->
    <section class="mb-4">
        <h4 class="section-title">Ringkasan Aktivitasmu</h4>
        <p class="section-description">Lihat perkembangan catatan pribadimu.</p>

        <div class="row g-3">
            <?php foreach ($ringkasan as $item) { ?>
                <div class="col-6 col-lg-3">
                    <div class="summary-card p-3">
                        <div class="summary-icon">
                            <i class="bi bi-<?php echo $item['ikon']; ?>"></i>
                        </div>
                        <p class="summary-text mb-1"><?php echo $item['judul']; ?></p>
                        <h3 class="summary-number"><?php echo $item['jumlah']; ?></h3>
                    </div>
                </div>
            <?php } ?>
        </div>
    </section>

    <!-- PRATINJAU FITUR -->
    <?php foreach ($bagian as $fitur) { ?>
        <section class="mb-4">
            <h4 class="section-title"><?php echo $fitur['judul']; ?></h4>
            <p class="section-description"><?php echo $fitur['deskripsi']; ?></p>

            <div class="row g-3">
                <?php if (count($fitur['data']) > 0) { ?>
                    <?php foreach ($fitur['data'] as $item) { ?>
                        <div class="col-md-6">
                            <div class="content-card p-3">

                                <?php if ($fitur['foto'] && !empty($item['foto'])) { ?>
                                    <img src="../<?php echo htmlspecialchars($item['foto']); ?>"
                                         alt="Foto jurnal" class="foto-jurnal-beranda">
                                <?php } ?>

                                <span class="content-date">
                                    <i class="bi bi-calendar3"></i>
                                    <?php if ($fitur['tanggal'] == 'target_tanggal') { ?>
                                        Batas waktu:
                                    <?php } ?>
                                    <?php
                                    $tgl = $item[$fitur['tanggal']];
                                    echo empty($tgl) || $tgl == '0000-00-00' ? '-' : date('d-m-Y', strtotime($tgl));
                                    ?>                                </span>

                                <h6 class="mt-2"><?php echo htmlspecialchars($item[$fitur['nama']]); ?></h6>
                                <p><?php echo htmlspecialchars(substr($item[$fitur['isi']], 0, 120)); ?>...</p>

                               
                                </a>
                            </div>
                        </div>
                    <?php } ?>
                <?php } else { ?>
                    <div class="col-12">
                        <p class="empty-text"><?php echo $fitur['kosong']; ?></p>
                    </div>
                <?php } ?>
            </div>
        </section>
    <?php } ?>

    <footer class="footer text-center">
        <small>© 2026 DAYTRACE — Every day has a story worth remembering.</small>
    </footer>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/dashboard.js"></script>
<script src="../assets/js/tema.js"></script>
</body>
</html>
