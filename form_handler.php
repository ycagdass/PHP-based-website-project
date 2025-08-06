<?php
// Bu dosyanın en başında hiçbir boşluk veya yazı olmamalıdır.
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Form verilerini al ve temizle (htmlspecialchars ile güvenlik sağlandı)
    $ad_soyad = isset($_POST['ad_soyad']) ? htmlspecialchars(trim($_POST['ad_soyad'])) : '';
    $email = isset($_POST['email']) ? filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL) : false;
    $telefon = isset($_POST['telefon']) ? htmlspecialchars(trim($_POST['telefon'])) : '';
    $konu = isset($_POST['konu']) ? htmlspecialchars(trim($_POST['konu'])) : '';
    $mesaj = isset($_POST['mesaj']) ? htmlspecialchars(trim($_POST['mesaj'])) : '';

    // Doğrulama
    if (empty($ad_soyad) || empty($email) || empty($konu) || empty($mesaj)) {
        $_SESSION['form_mesaj'] = "Hata: Lütfen tüm zorunlu alanları doldurun.";
        header("Location: iletisim.php");
        exit();
    }

    if (!$email) {
        $_SESSION['form_mesaj'] = "Hata: Lütfen geçerli bir e-posta adresi girin.";
        header("Location: iletisim.php");
        exit();
    }

    // Veritabanına ekle
    try {
        $sql = "INSERT INTO mesajlar (ad_soyad, email, telefon, konu, mesaj) VALUES (:ad_soyad, :email, :telefon, :konu, :mesaj)";
        $stmt = $pdo->prepare($sql);

        $stmt->bindParam(':ad_soyad', $ad_soyad);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':telefon', $telefon);
        $stmt->bindParam(':konu', $konu);
        $stmt->bindParam(':mesaj', $mesaj);

        $stmt->execute();

        $_SESSION['form_mesaj'] = "Mesajınız başarıyla gönderildi. En kısa sürede size geri dönüş yapacağız.";
        header("Location: iletisim.php");
        exit();

    } catch (PDOException $e) {
        // Gerçekte, hatayı loglamak daha iyidir.
        // error_log("Form gönderme hatası: " . $e->getMessage());
        $_SESSION['form_mesaj'] = "Bir hata oluştu. Lütfen daha sonra tekrar deneyin.";
        header("Location: iletisim.php");
        exit();
    }
} else {
    // POST isteği değilse, ana sayfaya yönlendir
    header("Location: index.php");
    exit();
}
?>
