<?php
session_start();

if (!isset($_SESSION['id']) || !isset($_SESSION['role'])) {
    header("Location: /tiket_online_ananda/admin/authentication/login.php"); //
    exit;
}
?>
