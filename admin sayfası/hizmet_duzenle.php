<?php
// --- FILE: admin/hizmet_duzenle.php ---
// Bu dosyanın içeriğini aşağıdakilerle değiştirin.

// --- DÜZELTME: Tüm PHP işlem mantığı (güncelleme) sayfanın en başına, HTML'den önceye alındı. ---
require_once 'config.php';
require_once 'auth_check.php';

if (!isset($_GET['id'])) {
    header("Location: hizmet_yonetimi.php");
    exit();
}

$id = $_GET['id'];

// Hizmet Güncelleme
if (isset($_POST['hizmet_guncelle'])) {
    $hizmet_adi = $_POST['hizmet_adi'];
    $aciklama = $_POST['aciklama'];
    $sira = $_POST['sira'];
    $mevcut_gorsel = $_POST['mevcut_gorsel'];
    $gorsel_yolu = $mevcut_gorsel;

    if (isset($_FILES['gorsel']) && $_FILES['gorsel']['error'] == 0) {
        $upload_dir = '/home/fnkodkhs/public_html/uploads/';
        $gorsel_adi = time() . '_' . basename($_FILES['gorsel']['name']);
        $hedef_dosya = $upload_dir . $gorsel_adi;
        if (move_uploaded_file($_FILES['gorsel']['tmp_name'], $hedef_dosya)) {
            $gorsel_yolu = 'uploads/' . $gorsel_adi;
            if ($mevcut_gorsel) {
                $eski_dosya_yolu = '/home/fnkodkhs/public_html/' . $mevcut_gorsel;
                if(file_exists($eski_dosya_yolu)){
                    unlink($eski_dosya_yolu);
                }
            }
        }
    }

    $stmt = $pdo->prepare("UPDATE hizmetler SET hizmet_adi=?, aciklama=?, gorsel=?, sira=? WHERE id=?");
    $stmt->execute([$hizmet_adi, $aciklama, $gorsel_yolu, $sira, $id]);
    $_SESSION['mesaj'] = ['type' => 'success', 'text' => 'Hizmet başarıyla güncellendi.'];
    header("Location: hizmet_yonetimi.php");
    exit();
}

// --- HTML KISMI ARTIK BURADA BAŞLIYOR ---
include 'header.php';

// Düzenlenecek hizmetin bilgilerini çek
$stmt = $pdo->prepare("SELECT * FROM hizmetler WHERE id = ?");
$stmt->execute([$id]);
$hizmet = $stmt->fetch();

if (!$hizmet) {
    header("Location: hizmet_yonetimi.php");
    exit();
}
?>

<h2 class="text-3xl font-bold mb-6 text-gray-700">Hizmet Düzenle</h2>

<div class="bg-white p-6 rounded-lg shadow-lg">
    <form action="hizmet_duzenle.php?id=<?= $id ?>" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="mevcut_gorsel" value="<?= htmlspecialchars($hizmet['gorsel']) ?>">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="mb-4">
                <label for="hizmet_adi" class="block text-gray-700">Hizmet Adı</label>
                <input type="text" name="hizmet_adi" id="hizmet_adi" value="<?= htmlspecialchars($hizmet['hizmet_adi']) ?>" class="w-full mt-1 p-2 border rounded" required>
            </div>
            <div class="mb-4">
                <label for="sira" class="block text-gray-700">Sıra Numarası</label>
                <input type="number" name="sira" id="sira" value="<?= htmlspecialchars($hizmet['sira']) ?>" class="w-full mt-1 p-2 border rounded" required>
            </div>
        </div>
        <div class="mb-4">
            <label for="aciklama" class="block text-gray-700">Açıklama</label>
            <textarea name="aciklama" id="aciklama" rows="4" class="w-full mt-1 p-2 border rounded"><?= htmlspecialchars($hizmet['aciklama']) ?></textarea>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700">Mevcut Görsel</label>
            <?php if ($hizmet['gorsel']): ?>
                <img src="http://canpolathaliyikamakayseri.com.tr/<?= htmlspecialchars($hizmet['gorsel']) ?>" alt="Mevcut Görsel" class="h-32 mt-2 rounded">
            <?php else: ?>
                <p class="text-gray-500">Görsel yok.</p>
            <?php endif; ?>
        </div>
        <div class="mb-4">
            <label for="gorsel" class="block text-gray-700">Yeni Görsel Yükle</label>
            <input type="file" name="gorsel" id="gorsel" class="w-full mt-1 p-2 border rounded">
        </div>
        <div class="flex items-center">
            <button type="submit" name="hizmet_guncelle" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Güncelle
            </button>
            <a href="hizmet_yonetimi.php" class="ml-4 text-gray-600 hover:text-gray-800">İptal</a>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>