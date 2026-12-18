<?php
session_start();
error_reporting(0);

require_once "config.php";
$db = new Database();

$pesan = "";
$jenis_pesan = "";

if (isset($_POST['daftar'])) {

    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi'];

    if ($nama == "" || $email == "" || $password == "" || $konfirmasi == "") {
        $pesan = "Semua kolom wajib diisi!";
        $jenis_pesan = "danger";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Format email tidak valid!";
        $jenis_pesan = "danger";

    } elseif (strlen($password) < 6) {
        $pesan = "Password minimal 6 karakter!";
        $jenis_pesan = "danger";

    } elseif ($password != $konfirmasi) {
        $pesan = "Konfirmasi password tidak cocok!";
        $jenis_pesan = "danger";

    } else {

        $data = [
            'nama' => $nama,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => 'pengguna'
        ];

        if ($db->insert("users", $data) == 1) {

            $user = $db->get("users", ['email' => $email]);

            if ($user) {
                session_regenerate_id(true);

                $_SESSION['login'] = true;
                $_SESSION['id'] = $user['id'];
                $_SESSION['nama'] = $user['nama'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];

                header("Location: pengguna/index.php");
                exit;
            }

            $pesan = "Pendaftaran berhasil, tetapi login otomatis gagal.";
            $jenis_pesan = "warning";

        } else {
            $pesan = "Pendaftaran gagal. Email mungkin sudah digunakan.";
            $jenis_pesan = "danger";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - DAYTRACE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>

<body class="register-page">

    <main class="register-wrapper">

        <div class="register-card">

            <div class="register-header">
                <img src="assets/img/logo2.png" alt="Logo DAYTRACE" class="form-logo">
                <h1>DAYTRACE</h1>
                <p>Create your personal account.</p>
                <span>Start documenting your everyday journey.</span>
            </div>

            <?php if ($pesan != "") { ?>
                <div class="alert alert-<?php echo $jenis_pesan; ?>">
                    <?php echo htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php } ?>

            <form method="POST" action="">

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control"
                        placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                        placeholder="Masukkan email" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control"
                        placeholder="Minimal 6 karakter" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="konfirmasi" class="form-control"
                        placeholder="Ulangi password" required>
                </div>

                <button type="submit" name="daftar" class="register-submit">
                    Register
                </button>

            </form>

            <div class="register-footer">
                <p>
                    Sudah punya akun?
                    <a href="login.php">Login</a>
                </p>

                <a href="index.php" class="back-home">
                    ← Kembali ke Beranda
                </a>
            </div>

        </div>

    </main>

</body>
</html>