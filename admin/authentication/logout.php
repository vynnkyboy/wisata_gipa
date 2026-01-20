<?php
session_start();
session_destroy();

// Hapus cookie jika ada "ingat saya"
setcookie("remember_email", "", time() - 3600, "/");

header("Location: /jogjaNature/index.php");
exit;
