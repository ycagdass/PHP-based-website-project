<?php
// Bu dosya, admin şifresini otomatik olarak sıfırlar.
// Çalıştırdıktan sonra güvenlik için bu dosyayı sunucudan silin.

echo '<!DOCTYPE html><html lang="tr"><head><meta charset="UTF-8"><title>Şifre Sıfırlama</title><style>body{font-family: sans-serif; padding: 20px;}</style></head><body>';
echo '<h1>Admin Şifre Sıfırlama Scripti</h1>';

// Veritabanı bağlantısını dahil et
require_once 'config.php';

// Yeni şifreyi belirle
$yeni_sifre_duz = 'admin123';
$yeni_sifre_hash = password_hash($yeni_sifre_duz, PASSWORD_DEFAULT);

echo "<p>Yeni şifre <strong>'{$yeni_sifre_duz}'</strong> olarak ayarlanmaya çalışılıyor...</p>";

try {
    // 'admin' kullanıcısının şifresini güncelle
    $stmt = $pdo->prepare("UPDATE adminler SET sifre = :sifre WHERE kullanici_adi = 'admin'");
    $stmt->execute([
        'sifre' => $yeni_sifre_hash
    ]);

    // Güncellemenin başarılı olup olmadığını kontrol et
    $etkilenen_satir_sayisi = $stmt->rowCount();

    if ($etkilenen_satir_sayisi > 0) {
        echo '<h2 style="color: green;">BAŞARILI!</h2>';
        echo "<p>Admin şifresi başarıyla güncellendi.</p>";
        echo "<p><strong>Kullanıcı Adı:</strong> admin</p>";
        echo "<p><strong>Yeni Şifre:</strong> {$yeni_sifre_duz}</p>";
        echo '<p><a href="login.php">Şimdi giriş yapmayı deneyin.</a></p>';
    } else {
        echo '<h2 style="color: red;">HATA!</h2>';
        echo "<p>'admin' kullanıcısı veritabanında bulunamadı veya şifre zaten aynıydı. Güncelleme yapılamadı.</p>";
        echo "<p>Lütfen phpMyAdmin üzerinden 'adminler' tablosunda 'admin' adında bir kullanıcı olduğundan emin olun.</p>";
    }

} catch (PDOException $e) {
    echo '<h2 style="color: red;">VERİTABANI HATASI!</h2>';
    echo "<p>Şifre güncellenirken bir hata oluştu: " . $e->getMessage() . "</p>";
}

echo '</body></html>';
?>
