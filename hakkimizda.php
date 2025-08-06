<?php
// --- FILE: public_html/hakkimizda.php ---
// Bu dosya, admin panelinden gelen HTML etiketli içeriğin sitede nasıl doğru görüneceğini gösterir.

include 'header.php';
$stmt = $pdo->query("SELECT * FROM sayfalar WHERE sayfa_adi = 'hakkimizda'");
$hakkimizda = $stmt->fetch();
?>

<div class="container mx-auto px-4 py-12">
    <div class="bg-white p-8 rounded-lg shadow-lg">
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-gray-800"><?= htmlspecialchars($hakkimizda['baslik']) ?></h1>
            <div class="w-24 h-1 bg-blue-600 mx-auto mt-4"></div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
            <div>
                <img src="<?= htmlspecialchars($hakkimizda['gorsel'] ? $hakkimizda['gorsel'] : 'https://placehold.co/600x400/94a3b8/ffffff?text=Hakkımızda') ?>" alt="Hakkımızda" class="rounded-lg shadow-md w-full">
            </div>
            <!-- DÜZELTME: İçerik, HTML etiketlerinin yorumlanması için 'prose' sınıfı ile birlikte doğrudan yazdırılıyor. -->
            <div class="prose max-w-none text-gray-700 leading-loose">
                <?= $hakkimizda['icerik'] ?>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>