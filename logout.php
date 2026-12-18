<?php
session_start();

// Menghapus semua data session
session_unset();

// Mengakhiri session
session_destroy();

// Mengarahkan kembali ke halaman utama
header("Location: index.php");
exit;
?>