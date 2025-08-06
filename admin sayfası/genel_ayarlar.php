<?php
// GÜNCELLEME MANTIĞI SAYFANIN EN BAŞINA TAŞINDI
require_once 'config.php'; // Önce config dosyasını dahil et
require_once 'auth_check.php'; // Sonra giriş kontrolü yap

// Ayarları güncelleme
if (isset($_POST['ayarlari_guncelle'])) {
    $site_baslik = $_POST['site_baslik'];
    $site_aciklama = $_POST['site_aciklama'];
    $telefon = $_POST['telefon'];
    $email = $_POST['email'];
    $adres = $_POST['adres'];
    $google_maps = $_POST['google_maps'];

    $stmt = $pdo->prepare("UPDATE ayarlar SET site_baslik=?, site_aciklama=?, telefon=?, email=?, adres=?, google_maps=? WHERE id=1");
    $stmt->execute([$site_baslik, $site_aciklama, $telefon, $email, $adres, $google_maps]);
    
    $_SESSION['mesaj'] = ['type' => 'success', 'text' => 'Ayarlar başarıyla güncellendi.'];
    header("Location: genel_ayarlar.php"); // Yönlendirme şimdi sorunsuz çalışacak
    exit();
}

// HTML KISMI AŞAĞIDA BAŞLIYOR
include 'header.php'; 

// Mevcut ayarları çek
$ayarlar = $pdo->query("SELECT * FROM ayarlar WHERE id = 1")->fetch();
?>

<h2 class="text-3xl font-bold mb-6 text-gray-700">Genel Ayarlar</h2>

<?php if(isset($_SESSION['mesaj'])): ?>
    <div class="p-4 mb-4 text-sm <?= $_SESSION['mesaj']['type'] == 'success' ? 'text-green-700 bg-green-100' : 'text-red-700 bg-red-100' ?> rounded-lg" role="alert">
        <?= $_SESSION['mesaj']['text']; ?>
    </div>
    <?php unset($_SESSION['mesaj']); ?>
<?php endif; ?>

<div class="bg-white p-6 rounded-lg shadow-lg">
    <form action="genel_ayarlar.php" method="POST">
        <div class="mb-4">
            <label for="site_baslik" class="block text-gray-700">Site Başlığı (Title)</label>
            <input type="text" name="site_baslik" id="site_baslik" value="<?= htmlspecialchars($ayarlar['site_baslik']) ?>" class="w-full mt-1 p-2 border rounded">
        </div>
        <div class="mb-4">
            <label for="site_aciklama" class="block text-gray-700">Site Açıklaması (Description)</label>
            <input type="text" name="site_aciklama" id="site_aciklama" value="<?= htmlspecialchars($ayarlar['site_aciklama']) ?>" class="w-full mt-1 p-2 border rounded">
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="mb-4">
                <label for="telefon" class="block text-gray-700">Telefon Numarası</label>
                <input type="text" name="telefon" id="telefon" value="<?= htmlspecialchars($ayarlar['telefon']) ?>" class="w-full mt-1 p-2 border rounded">
            </div>
            <div class="mb-4">
                <label for="email" class="block text-gray-700">E-posta Adresi</label>
                <input type="email" name="email" id="email" value="<?= htmlspecialchars($ayarlar['email']) ?>" class="w-full mt-1 p-2 border rounded">
            </div>
        </div>
        <div class="mb-4">
            <label for="adres" class="block text-gray-700">Adres</label>
            <textarea name="adres" id="adres" rows="3" class="w-full mt-1 p-2 border rounded"><?= htmlspecialchars($ayarlar['adres']) ?></textarea>
        </div>
        <div class="mb-4">
            <label for="google_maps" class="block text-gray-700">Google Haritalar Gömme Kodu (iframe)</label>
            <textarea name="google_maps" id="google_maps" rows="5" class="w-full mt-1 p-2 border rounded"><?= htmlspecialchars($ayarlar['google_maps']) ?></textarea>
        </div>
        <button type="submit" name="ayarlari_guncelle" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            Ayarları Kaydet
        </button>
    </form>
</div>

<?php include 'footer.php'; ?>
