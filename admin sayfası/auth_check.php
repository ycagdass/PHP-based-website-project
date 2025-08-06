<?php
// Bu dosya, giriş yapmayan kullanıcıların admin paneli sayfalarına erişimini engeller.
// Her admin sayfasının başına `require_once 'auth_check.php';` olarak eklenmelidir.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}
?>