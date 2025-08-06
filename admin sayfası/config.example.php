<?php
// Admin Panel Yapılandırma Dosyası
// BU DOSYAYI admin sayfası/config.php OLARAK KOPYALAYıN VE KENDİ BİLGİLERİNİZLE GÜNCELLEYİN

// Ana config dosyasını dahil et
require_once '../config.php';

// Admin panel özel ayarları
define('ADMIN_SESSION_TIMEOUT', 3600); // 1 saat (saniye cinsinden)
define('ADMIN_LOGIN_ATTEMPTS', 5); // Maksimum giriş denemesi
define('ADMIN_LOCKOUT_TIME', 900); // 15 dakika kilitleme süresi

// Admin panel için güvenlik başlıkları
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');

// Session timeout kontrolü
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > ADMIN_SESSION_TIMEOUT)) {
        // Session timeout
        session_destroy();
        header("Location: login.php?timeout=1");
        exit;
    }
    $_SESSION['last_activity'] = time();
}
?>
