<?php
session_start();
error_reporting(0);

require_once "config.php";

$db = new Database();

$pesan = "";

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if ($email == "" || $password == "") {

        $pesan = "Email dan password wajib diisi!";

    } else {

        $data = $db->get("users", ['email' => $email]);

        if ($data && password_verify($password, $data['password'])) {

            session_regenerate_id(true);

            $_SESSION['login'] = true;
            $_SESSION['id'] = $data['id'];
            $_SESSION['nama'] = $data['nama'];
            $_SESSION['email'] = $data['email'];
            $_SESSION['role'] = $data['role'];

            if ($data['role'] == "admin") {
                header("Location: admin/index.php");
                exit;
            } else {
                header("Location: pengguna/index.php");
                exit;
            }

        } else {
            $pesan = "Email atau password salah!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - DAYTRACE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>

<body class="login-page">

    <main class="login-wrapper">

        <div class="login-card">

            <div class="login-header">

                <img src="assets/img/logo2.png" alt="Logo DAYTRACE" class="form-logo">

                <h1>DAYTRACE</h1>

                <p>Welcome back to your personal space.</p>

                <span>Continue your journey and keep your memories alive.</span>

            </div>

            <?php if ($pesan != "") { ?>

                <div class="alert alert-danger">
                    <?php echo $pesan; ?>
                </div>

            <?php } ?>

            <form method="POST" action="">

                <div class="mb-3">

                    <label class="form-label">Email</label>

                    <input type="email"
                        name="email"
                        class="form-control"
                        placeholder="Masukkan email"
                        required>

                </div>

                <div class="mb-4">

                    <label class="form-label">Password</label>

                    <input type="password"
                        name="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        required>

                </div>

                <button type="submit" name="login" class="login-submit">
                    Login
                </button>

            </form>

            <div class="login-footer">

                <p>
                    Belum punya akun?
                    <a href="register.php">Register</a>
                </p>

                <a href="index.php" class="back-home">
                    ← Kembali ke Beranda
                </a>

            </div>

        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>