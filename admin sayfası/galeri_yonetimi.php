<?php
// --- DÜZELTME: Tüm PHP işlem mantığı (silme, ekleme) sayfanın en başına, HTML'den önceye alındı. ---
require_once 'config.php';
require_once 'auth_check.php';

// Resim Ekleme
if (isset($_POST['resim_ekle']) && isset($_FILES['resim']) && $_FILES['resim']['error'] == 0) {
    $upload_dir = '/home/fnkodkhs/public_html/uploads/gallery/';
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

    $resim_adi = time() . '_' . basename($_FILES['resim']['name']);
    $hedef_dosya = $upload_dir . $resim_adi;
    $aciklama = $_POST['aciklama'];

    if (move_uploaded_file($_FILES['resim']['tmp_name'], $hedef_dosya)) {
        $resim_yolu = 'uploads/gallery/' . $resim_adi;
        $stmt = $pdo->prepare("INSERT INTO galeri (resim_yolu, aciklama) VALUES (?, ?)");
        $stmt->execute([$resim_yolu, $aciklama]);
        
        $_SESSION['mesaj'] = ['type' => 'success', 'text' => 'Resim başarıyla eklendi.'];
        header("Location: galeri_yonetimi.php");
        exit();

    } else {
        $_SESSION['mesaj'] = ['type' => 'error', 'text' => 'Resim yüklenirken bir hata oluştu.'];
        header("Location: galeri_yonetimi.php");
        exit();
    }
}

// Resim Silme
if (isset($_GET['sil'])) {
    $id = $_GET['sil'];
    $stmt = $pdo->prepare("SELECT resim_yolu FROM galeri WHERE id = ?");
    $stmt->execute([$id]);
    $resim = $stmt->fetch();

    if ($resim) {
        $silinecek_dosya_yolu = '/home/fnkodkhs/public_html/' . $resim['resim_yolu'];
        if (file_exists($silinecek_dosya_yolu)) {
            unlink($silinecek_dosya_yolu);
        }
        $stmt = $pdo->prepare("DELETE FROM galeri WHERE id = ?");
        $stmt->execute([$id]);

        $_SESSION['mesaj'] = ['type' => 'success', 'text' => 'Resim başarıyla silindi.'];
        header("Location: galeri_yonetimi.php");
        exit();
    }
}

// --- HTML KISMI ARTIK BURADA BAŞLIYOR ---
include 'header.php';

// Veritabanından galeri resimlerini çek
$galeri = $pdo->query("SELECT * FROM galeri ORDER BY id DESC")->fetchAll();
?>

<h2 class="text-3xl font-bold mb-6 text-gray-700">Galeri Yönetimi</h2>

<?php 
// Session'dan gelen mesajı göster
if(isset($_SESSION['mesaj'])): 
?>
    <div class="p-4 mb-4 text-sm <?= $_SESSION['mesaj']['type'] == 'success' ? 'text-green-700 bg-green-100' : 'text-red-700 bg-red-100' ?> rounded-lg" role="alert">
        <?= $_SESSION['mesaj']['text']; ?>
    </div>
<?php 
    unset($_SESSION['mesaj']); // Mesajı gösterdikten sonra sil
endif; 
?>


<!-- Resim Ekleme Formu -->
<div class="bg-white p-6 rounded-lg shadow-lg mb-8">
    <h3 class="text-xl font-semibold mb-4">Yeni Resim Ekle</h3>
    <form action="galeri_yonetimi.php" method="POST" enctype="multipart/form-data">
        <div class="mb-4">
            <label for="resim" class="block text-gray-700">Resim Dosyası</label>
            <input type="file" name="resim" id="resim" class="w-full mt-1 p-2 border rounded" required>
        </div>
        <div class="mb-4">
            <label for="aciklama" class="block text-gray-700">Açıklama (İsteğe Bağlı)</label>
            <input type="text" name="aciklama" id="aciklama" class="w-full mt-1 p-2 border rounded">
        </div>
        <button type="submit" name="resim_ekle" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            Yükle
        </button>
    </form>
</div>

<!-- Mevcut Resimler -->
<h3 class="text-xl font-semibold mb-4">Mevcut Resimler</h3>
<div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
    <?php foreach ($galeri as $resim): ?>
    <div class="relative group">
        <img src="http://canpolathaliyikamakayseri.com.tr/<?= htmlspecialchars($resim['resim_yolu']) ?>" class="w-full h-32 object-cover rounded-lg shadow-md">
        <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
            <a href="galeri_yonetimi.php?sil=<?= $resim['id'] ?>" onclick="return confirm('Bu resmi silmek istediğinizden emin misiniz?')" class="text-white text-2xl">
                <i class="fas fa-trash-alt"></i>
            </a>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php include 'footer.php'; ?>
