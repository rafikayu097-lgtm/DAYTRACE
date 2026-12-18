
<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DAYTRACE - Your Personal Space</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
    <link rel="icon" type="image/png" href="assets/img/logo2.png">
</head>

<body class="landing-page">

    <main class="landing-wrapper">

        <div class="landing-container">

            <div class="landing-icon">
                <img src="assets/img/logo2.png" alt="Logo DAYTRACE" class="landing-logo">
            </div>
            
            <h1 class="landing-title">DAYTRACE</h1>
            <h2 class="landing-subtitle">
                Every day has a story worth remembering.
            </h2>

            <p class="landing-description">
                DAYTRACE adalah ruang digital untuk mencatat aktivitas,
                menyimpan cerita, mengelola tujuan, dan mengabadikan
                setiap pencapaian dalam kehidupan sehari-hari.<br>
                Ayo catat dan abadikan ceritamu sekarang !
            </p>

            <div class="landing-buttons">
                <a href="login.php" class="landing-btn landing-btn-login">
                    Login
                </a>

                <a href="register.php" class="landing-btn landing-btn-register">
                    Register
                </a>
            </div>

        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
