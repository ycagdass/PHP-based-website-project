<?php
// Veritabanı Bağlantı Bilgileri
// BU DOSYAYI config.php OLARAK KOPYALAYıN VE KENDİ BİLGİLERİNİZLE GÜNCELLEYİN
define('DB_HOST', 'localhost');
define('DB_USER', 'veritabani_kullanici_adi');
define('DB_PASS', 'veritabani_sifresi');
define('DB_NAME', 'veritabani_adi');

// Saat dilimini ayarlama
date_default_timezone_set('Europe/Istanbul');

// Hata raporlamayı aç (geliştirme aşamasında faydalıdır)
// Canlı sunucuda bu ayarları kapatın
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Session başlatma
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// PDO ile Veritabanı Bağlantısı
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("VERİTABANI BAĞLANTI HATASI: " . $e->getMessage());
}

// Site ayarları
define('SITE_URL', 'https://yourwebsite.com'); // Kendi site URL'nizi yazın
define('UPLOAD_DIR', 'uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB

// Email ayarları (iletişim formu için)
define('CONTACT_EMAIL', 'info@yourwebsite.com'); // İletişim e-postası
define('SITE_NAME', 'Canpolat Halı Yıkama'); // Site adı
?>
