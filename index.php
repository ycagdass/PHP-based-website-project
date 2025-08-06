<?php
// --- FILE: public_html/index.php ---
// Bu dosya, ana sayfa içeriğinin nasıl gösterileceğini gösterir.

include 'header.php';
$stmt = $pdo->query("SELECT * FROM sayfalar WHERE sayfa_adi = 'anasayfa'");
$anasayfa = $stmt->fetch();
?>

<!-- Hero Section -->
<div class="bg-cover bg-center h-96" style="background-image: url('<?= htmlspecialchars($anasayfa['gorsel'] ? $anasayfa['gorsel'] : 'https://placehold.co/1920x768/3b82f6/ffffff?text=Canpolat+Halı+Yıkama') ?>');">
    <div class="bg-black bg-opacity-50 h-full flex items-center justify-center">
        <div class="text-center text-white p-4">
            <h1 class="text-4xl md:text-6xl font-bold mb-4">Profesyonel Halı Temizliği</h1>
            <p class="text-lg md:text-2xl mb-6">Kayseri'de Güvenilir ve Hijyenik Çözümler</p>
            <a href="iletisim.php" class="bg-blue-600 text-white px-8 py-3 rounded-full hover:bg-blue-700 transition duration-300 text-lg font-semibold">Hemen Fiyat Alın</a>
        </div>
    </div>
</div>

<!-- Ana Sayfa İçerik -->
<div class="container mx-auto px-4 py-12">
    <div class="text-center mb-12">
        <h2 class="text-3xl font-bold text-gray-800"><?= htmlspecialchars($anasayfa['baslik']) ?></h2>
        <div class="w-24 h-1 bg-blue-600 mx-auto mt-4"></div>
    </div>
    <!-- DÜZELTME: İçerik, HTML etiketlerinin yorumlanması için 'prose' sınıfı ile birlikte doğrudan yazdırılıyor. -->
    <div class="max-w-3xl mx-auto text-gray-600 leading-relaxed text-center prose">
         <?= $anasayfa['icerik'] ?>
    </div>
</div>

<!-- Hizmetler Özet -->
<div class="bg-white py-12">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800">Hizmetlerimiz</h2>
            <p class="text-gray-500 mt-2">Sunduğumuz profesyonel temizlik çözümleri</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <?php
            $stmt = $pdo->query("SELECT * FROM hizmetler ORDER BY sira ASC LIMIT 4");
            while ($hizmet = $stmt->fetch()) {
            ?>
            <div class="bg-gray-50 p-6 rounded-lg shadow-lg text-center hover:shadow-xl transition-shadow duration-300">
                <img src="<?= htmlspecialchars($hizmet['gorsel'] ? $hizmet['gorsel'] : 'https://placehold.co/300x200/e2e8f0/334155?text=Hizmet') ?>" alt="<?= htmlspecialchars($hizmet['hizmet_adi']) ?>" class="w-full h-40 object-cover rounded-md mb-4">
                <h3 class="text-xl font-semibold text-gray-800 mb-2"><?= htmlspecialchars($hizmet['hizmet_adi']) ?></h3>
                <p class="text-gray-600 text-sm"><?= htmlspecialchars(substr($hizmet['aciklama'], 0, 100)) ?>...</p>
            </div>
            <?php } ?>
        </div>
        <div class="text-center mt-8">
            <a href="hizmetlerimiz.php" class="text-blue-600 hover:underline font-semibold">Tüm Hizmetlerimizi Görün &rarr;</a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
