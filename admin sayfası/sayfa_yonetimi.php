<?php
// --- FILE: admin/sayfa_yonetimi.php ---
// Bu dosyanın içeriğini aşağıdakilerle değiştirin.
// DÜZELTME: TinyMCE editörü, kullanıcının sağladığı gelişmiş sürümle güncellendi.

require_once 'config.php';
require_once 'auth_check.php';

// Sayfa Güncelleme Mantığı
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['sayfa_guncelle'])) {
    $sayfa_id = $_POST['sayfa_id'];
    $baslik = $_POST['baslik'];
    $icerik = $_POST['icerik']; // TinyMCE'den gelen HTML içeriği
    $mevcut_gorsel = $_POST['mevcut_gorsel'];
    $gorsel_yolu = $mevcut_gorsel;

    // Görsel yükleme
    if (isset($_FILES['gorsel']) && $_FILES['gorsel']['error'] == 0) {
        $upload_dir = '/home/fnkodkhs/public_html/uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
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

    $stmt = $pdo->prepare("UPDATE sayfalar SET baslik = ?, icerik = ?, gorsel = ? WHERE id = ?");
    $stmt->execute([$baslik, $icerik, $gorsel_yolu, $sayfa_id]);
    
    $_SESSION['mesaj'] = ['type' => 'success', 'text' => 'Sayfa başarıyla güncellendi.'];
    header("Location: sayfa_yonetimi.php");
    exit();
}

// --- HTML KISMI BAŞLIYOR ---
include 'header.php';

$sayfalar = $pdo->query("SELECT * FROM sayfalar")->fetchAll();
?>

<h2 class="text-3xl font-bold mb-6 text-gray-700">Sayfa Yönetimi</h2>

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


<?php foreach ($sayfalar as $sayfa): ?>
<div class="bg-white p-6 rounded-lg shadow-lg mb-6">
    <h3 class="text-xl font-semibold mb-4 text-gray-800">"<?= ucfirst(str_replace('_', ' ', $sayfa['sayfa_adi'])) ?>" Sayfasını Düzenle</h3>
    <form action="sayfa_yonetimi.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="sayfa_id" value="<?= $sayfa['id'] ?>">
        <input type="hidden" name="mevcut_gorsel" value="<?= htmlspecialchars($sayfa['gorsel']) ?>">
        
        <div class="mb-4">
            <label for="baslik_<?= $sayfa['id'] ?>" class="block text-gray-700">Başlık</label>
            <input type="text" name="baslik" id="baslik_<?= $sayfa['id'] ?>" value="<?= htmlspecialchars($sayfa['baslik']) ?>" class="w-full mt-1 p-2 border rounded">
        </div>
        <div class="mb-4">
            <label for="icerik_<?= $sayfa['id'] ?>" class="block text-gray-700">İçerik</label>
            <!-- Bu textarea TinyMCE tarafından hedeflenecek -->
            <textarea name="icerik" id="icerik_<?= $sayfa['id'] ?>" rows="15" class="w-full mt-1 p-2 border rounded"><?= htmlspecialchars($sayfa['icerik']) ?></textarea>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700">Mevcut Görsel</label>
            <?php if ($sayfa['gorsel']): ?>
                <img src="http://canpolathaliyikamakayseri.com.tr/<?= htmlspecialchars($sayfa['gorsel']) ?>" alt="Mevcut Görsel" class="h-32 mt-2 rounded">
            <?php else: ?>
                <p class="text-gray-500">Görsel yok.</p>
            <?php endif; ?>
        </div>
        <div class="mb-4">
            <label for="gorsel_<?= $sayfa['id'] ?>" class="block text-gray-700">Yeni Görsel Yükle (Değiştirmek için)</label>
            <input type="file" name="gorsel" id="gorsel_<?= $sayfa['id'] ?>" class="w-full mt-1 p-2 border rounded">
        </div>
        <div>
            <button type="submit" name="sayfa_guncelle" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Güncelle
            </button>
        </div>
    </form>
</div>
<?php endforeach; ?>

<!-- GÜNCELLENMİŞ TinyMCE Zengin Metin Editörü Scriptleri -->
<script src="https://cdn.tiny.cloud/1/vsdgxeg9guyvxrcndcwxa38418izonf7457t84pi3mxwo5vu/tinymce/8/tinymce.min.js" referrerpolicy="origin" crossorigin="anonymous"></script>
<script>
  tinymce.init({
    selector: 'textarea', // Sayfadaki tüm textarea'ları hedefler
    plugins: [
      'anchor', 'autolink', 'charmap', 'codesample', 'emoticons', 'link', 'lists', 'media', 'searchreplace', 'table', 'visualblocks', 'wordcount',
      'checklist', 'mediaembed', 'casechange', 'formatpainter', 'pageembed', 'a11ychecker', 'tinymcespellchecker', 'permanentpen', 'powerpaste', 'advtable', 'advcode', 'advtemplate', 'ai', 'uploadcare', 'mentions', 'tinycomments', 'tableofcontents', 'footnotes', 'mergetags', 'autocorrect', 'typography', 'inlinecss', 'markdown','importword', 'exportword', 'exportpdf'
    ],
    toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link media table mergetags | addcomment showcomments | spellcheckdialog a11ycheck typography uploadcare | align lineheight | checklist numlist bullist indent outdent | emoticons charmap | removeformat',
    tinycomments_mode: 'embedded',
    tinycomments_author: 'Admin',
    mergetags_list: [
      { value: 'First.Name', title: 'First Name' },
      { value: 'Email', title: 'Email' },
    ],
    ai_request: (request, respondWith) => respondWith.string(() => Promise.reject('See docs to implement AI Assistant')),
    uploadcare_public_key: '46a5db26b76d08ee195a',
  });
</script>


<?php include 'footer.php'; ?>