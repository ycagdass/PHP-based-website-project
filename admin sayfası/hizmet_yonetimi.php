<?php
// --- FILE: admin/hizmet_yonetimi.php ---
// Bu dosyanın içeriğini aşağıdakilerle değiştirin.

// --- DÜZELTME: Tüm PHP işlem mantığı (silme, ekleme) sayfanın en başına, HTML'den önceye alındı. ---
require_once 'config.php';
require_once 'auth_check.php';

// Hizmet Silme
if (isset($_GET['sil'])) {
    $id = $_GET['sil'];
    $stmt = $pdo->prepare("SELECT gorsel FROM hizmetler WHERE id = ?");
    $stmt->execute([$id]);
    $hizmet = $stmt->fetch();
    if ($hizmet && $hizmet['gorsel']) {
        $silinecek_dosya_yolu = '/home/fnkodkhs/public_html/' . $hizmet['gorsel'];
        if(file_exists($silinecek_dosya_yolu)){
            unlink($silinecek_dosya_yolu);
        }
    }

    $stmt = $pdo->prepare("DELETE FROM hizmetler WHERE id = ?");
    $stmt->execute([$id]);
    $_SESSION['mesaj'] = ['type' => 'success', 'text' => 'Hizmet başarıyla silindi.'];
    header("Location: hizmet_yonetimi.php");
    exit();
}

// Hizmet Ekleme
if (isset($_POST['hizmet_ekle'])) {
    $hizmet_adi = $_POST['hizmet_adi'];
    $aciklama = $_POST['aciklama'];
    $sira = $_POST['sira'];
    $gorsel_yolu = '';

    if (isset($_FILES['gorsel']) && $_FILES['gorsel']['error'] == 0) {
        $upload_dir = '/home/fnkodkhs/public_html/uploads/';
        $gorsel_adi = time() . '_' . basename($_FILES['gorsel']['name']);
        $hedef_dosya = $upload_dir . $gorsel_adi;
        if (move_uploaded_file($_FILES['gorsel']['tmp_name'], $hedef_dosya)) {
            $gorsel_yolu = 'uploads/' . $gorsel_adi;
        }
    }

    $stmt = $pdo->prepare("INSERT INTO hizmetler (hizmet_adi, aciklama, gorsel, sira) VALUES (?, ?, ?, ?)");
    $stmt->execute([$hizmet_adi, $aciklama, $gorsel_yolu, $sira]);
    $_SESSION['mesaj'] = ['type' => 'success', 'text' => 'Yeni hizmet başarıyla eklendi.'];
    header("Location: hizmet_yonetimi.php");
    exit();
}

// --- HTML KISMI ARTIK BURADA BAŞLIYOR ---
include 'header.php';

// Veritabanından hizmetleri çek
$hizmetler = $pdo->query("SELECT * FROM hizmetler ORDER BY sira ASC")->fetchAll();
?>

<h2 class="text-3xl font-bold mb-6 text-gray-700">Hizmet Yönetimi</h2>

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

<!-- Yeni Hizmet Ekleme Formu -->
<div class="bg-white p-6 rounded-lg shadow-lg mb-8">
    <h3 class="text-xl font-semibold mb-4">Yeni Hizmet Ekle</h3>
    <form action="hizmet_yonetimi.php" method="POST" enctype="multipart/form-data">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="mb-4">
                <label for="hizmet_adi" class="block text-gray-700">Hizmet Adı</label>
                <input type="text" name="hizmet_adi" id="hizmet_adi" class="w-full mt-1 p-2 border rounded" required>
            </div>
            <div class="mb-4">
                <label for="sira" class="block text-gray-700">Sıra Numarası</label>
                <input type="number" name="sira" id="sira" value="0" class="w-full mt-1 p-2 border rounded" required>
            </div>
        </div>
        <div class="mb-4">
            <label for="aciklama" class="block text-gray-700">Açıklama</label>
            <textarea name="aciklama" id="aciklama" rows="4" class="w-full mt-1 p-2 border rounded"></textarea>
        </div>
        <div class="mb-4">
            <label for="gorsel" class="block text-gray-700">Görsel</label>
            <input type="file" name="gorsel" id="gorsel" class="w-full mt-1 p-2 border rounded">
        </div>
        <button type="submit" name="hizmet_ekle" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            Ekle
        </button>
    </form>
</div>

<!-- Mevcut Hizmetler Listesi -->
<div class="bg-white p-6 rounded-lg shadow-lg">
    <h3 class="text-xl font-semibold mb-4">Mevcut Hizmetler</h3>
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white">
            <thead class="bg-gray-200">
                <tr>
                    <th class="py-2 px-4 text-left">Sıra</th>
                    <th class="py-2 px-4 text-left">Hizmet Adı</th>
                    <th class="py-2 px-4 text-left">İşlemler</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($hizmetler as $hizmet): ?>
                <tr class="border-b">
                    <td class="py-2 px-4"><?= htmlspecialchars($hizmet['sira']) ?></td>
                    <td class="py-2 px-4"><?= htmlspecialchars($hizmet['hizmet_adi']) ?></td>
                    <td class="py-2 px-4">
                        <a href="hizmet_duzenle.php?id=<?= $hizmet['id'] ?>" class="text-blue-600 hover:text-blue-800 mr-3"><i class="fas fa-edit"></i> Düzenle</a>
                        <a href="hizmet_yonetimi.php?sil=<?= $hizmet['id'] ?>" onclick="return confirm('Bu hizmeti silmek istediğinizden emin misiniz?')" class="text-red-600 hover:text-red-800"><i class="fas fa-trash-alt"></i> Sil</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
