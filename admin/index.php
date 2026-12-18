<?php
session_start();
error_reporting(0);

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

require_once "../config.php";
$db = new Database();

// Menghitung jumlah data
$total_pengguna = $db->countWhere("users", ['role' => 'pengguna']);

// Ringkasan: judul, jumlah, ikon
$data_sistem = [
    ['Jurnal', count($db->show("journals")), 'journal-text'],
    ['Aktivitas', count($db->show("activities")), 'calendar-check'],
    ['Target', count($db->show("goals")), 'bullseye'],
    ['Pencapaian', count($db->show("achievements")), 'trophy']
];
$ringkasan = array_merge([['Pengguna', $total_pengguna, 'people']], $data_sistem);

// Nilai terbesar untuk skala grafik (minimal 1 agar tidak dibagi nol)
$terbesar = max(1, ...array_column($data_sistem, 1));

// Daftar pengguna, yang terbaru di atas (hanya jumlah data, bukan isinya)
$pengguna = $db->sql(
    "SELECT u.nama, u.email,
        (SELECT COUNT(*) FROM journals WHERE user_id = u.id) AS jurnal,
        (SELECT COUNT(*) FROM activities WHERE user_id = u.id) AS aktivitas,
        (SELECT COUNT(*) FROM goals WHERE user_id = u.id) AS target,
        (SELECT COUNT(*) FROM achievements WHERE user_id = u.id) AS pencapaian
     FROM users u
     WHERE u.role = 'pengguna'
     ORDER BY u.id DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | DAYTRACE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/dashboard.css?v=<?= filemtime('../assets/css/dashboard.css') ?>" rel="stylesheet">
    <link href="../assets/css/admin.css?v=<?= filemtime('../assets/css/admin.css') ?>" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/latar.css">
</head>

<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <a href="index.php" class="brand">
        <img src="../assets/img/logo2.png" alt="Logo DAYTRACE" class="logo-sidebar" width="56" height="56">
        <span>DAYTRACE</span>
    </a>

    <div class="menu-label">ADMIN</div>
        <a href="#beranda" class="menu-link active">
            <i class="bi bi-house-door"></i><span>Beranda</span>
        </a>

        <a href="#statistik" class="menu-link">
            <i class="bi bi-bar-chart"></i><span>Statistik</span>
        </a>

        <a href="#pengguna" class="menu-link">
            <i class="bi bi-people"></i><span>Data Pengguna</span>
        </a>

    <div class="sidebar-bottom">
        <div class="menu-label">AKUN</div>
        <a href="../logout.php" class="menu-link" onclick="return confirm('Yakin ingin logout?')">
            <i class="bi bi-box-arrow-left"></i><span>Logout</span>
        </a>
    </div>
</aside>

<!-- KONTEN UTAMA -->
<main class="main-content" id="beranda">

    <div class="topbar">
        <button class="topbar-button" type="button" id="themeButton" title="Ganti tema">
            <i class="bi bi-moon-stars" id="themeIcon"></i>
        </button>
    </div>

    <!-- SAMBUTAN -->
    <section class="welcome welcome-banner">
        <div class="welcome-content">
            <h2>Halo, <?= htmlspecialchars($_SESSION['nama']) ?>!</h2>
            <p class="mb-2">Selamat datang di halaman administrator DAYTRACE.</p>
            <p class="mb-0">Pantau ringkasan data yang tersimpan dalam sistem DAYTRACE.</p>
        </div>
    </section>

    <!-- RINGKASAN -->
    <section class="mb-4">
        <h4 class="section-title">Ringkasan Sistem</h4>
        <p class="section-description">Informasi jumlah data yang tercatat dalam DAYTRACE.</p>

        <div class="row row-cols-2 row-cols-md-3 row-cols-xl-5 g-3">
            <?php foreach ($ringkasan as [$judul, $jumlah, $ikon]) { ?>
                <div class="col">
                    <div class="summary-card p-3">
                        <div class="summary-icon"><i class="bi bi-<?= $ikon ?>"></i></div>
                        <p class="summary-text mb-1">Total <?= $judul ?></p>
                        <h3 class="summary-number"><?= $jumlah ?></h3>
                    </div>
                </div>
            <?php } ?>
        </div>
    </section>

    <!-- GRAFIK -->
    <section class="mb-4" id="statistik">
        <h4 class="section-title">Statistik Data</h4>
        <p class="section-description">Perbandingan jumlah data di setiap fitur.</p>

        <div class="panel">
            <?php foreach ($data_sistem as [$judul, $jumlah]) { ?>
                <div class="baris-grafik">
                    <span><?= $judul ?></span>
                    <div class="jalur"><div class="isi-jalur" style="width: <?= round($jumlah / $terbesar * 100) ?>%"></div></div>
                    <strong><?= $jumlah ?></strong>
                </div>
            <?php } ?>
        </div>
    </section>

    <!-- DATA PENGGUNA -->
    <section class="mb-4" id="pengguna">
        <h4 class="section-title">Data Pengguna</h4>
        <p class="section-description">Daftar akun dan jumlah data miliknya.</p>

        <div class="panel table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Jurnal</th>
                        <th>Aktivitas</th>
                        <th>Target</th>
                        <th>Pencapaian</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pengguna as $no => $user) { ?>
                        <tr>
                            <td><?= $no + 1 ?></td>
                            <td><?= htmlspecialchars($user['nama']) ?></td>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                            <td><?= $user['jurnal'] ?></td>
                            <td><?= $user['aktivitas'] ?></td>
                            <td><?= $user['target'] ?></td>
                            <td><?= $user['pencapaian'] ?></td>
                        </tr>
                    <?php } ?>

                    <?php if (empty($pengguna)) { ?>
                        <tr><td colspan="7" class="text-center">Belum ada pengguna.</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </section>

    <footer class="footer text-center">
        <small>© 2026 DAYTRACE — Every day has a story worth remembering.</small>
    </footer>

</main>

<script>
// Tema gelap dan terang, pilihannya sama dengan halaman pengguna
const themeIcon = document.getElementById('themeIcon');
let tema = localStorage.getItem('daytrace-theme') || 'light';

function aturTema() {
    document.documentElement.setAttribute('data-theme', tema);
    document.documentElement.setAttribute('data-bs-theme', tema);
    themeIcon.className = tema === 'dark' ? 'bi bi-sun' : 'bi bi-moon-stars';
}

aturTema();

document.getElementById('themeButton').addEventListener('click', () => {
    tema = tema === 'light' ? 'dark' : 'light';
    localStorage.setItem('daytrace-theme', tema);
    aturTema();
});
</script>

<script>
// Navigasi sidebar dan menu aktif
const menuLinks = document.querySelectorAll('.sidebar .menu-link[href^="#"]');

menuLinks.forEach(link => {
    link.addEventListener('click', function(e) {
        e.preventDefault();

        const tujuan = document.querySelector(this.getAttribute('href'));

        if (!tujuan) return;

        // Memindahkan tanda menu aktif
        menuLinks.forEach(menu => menu.classList.remove('active'));
        this.classList.add('active');

        // Menggulir halaman ke bagian yang dipilih
        tujuan.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    });
});
</script>
</body>
</html>