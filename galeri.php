<?php include 'header.php'; ?>

<div class="container mx-auto px-4 py-12">
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-800">Galeri</h1>
        <p class="text-gray-500 mt-2">Çalışmalarımızdan ve tesisimizden bazı kareler.</p>
        <div class="w-24 h-1 bg-blue-600 mx-auto mt-4"></div>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        <?php
        // Veritabanından galeri resimlerini en yeniden eskiye doğru çek
        $stmt = $pdo->query("SELECT * FROM galeri ORDER BY id DESC");
        $galeri_resimleri = $stmt->fetchAll();

        // Eğer veritabanında resim varsa, onları listele
        if (count($galeri_resimleri) > 0) {
            foreach ($galeri_resimleri as $resim) {
        ?>
        <div>
            <!-- Resimlere tıklandığında büyümesi için FancyBox kütüphanesi kullanılıyor -->
            <a href="<?= htmlspecialchars($resim['resim_yolu']) ?>" data-fancybox="gallery" data-caption="<?= htmlspecialchars($resim['aciklama']) ?>">
                <img class="h-auto max-w-full rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300" src="<?= htmlspecialchars($resim['resim_yolu']) ?>" alt="<?= htmlspecialchars($resim['aciklama']) ?>">
            </a>
        </div>
        <?php
            }
        } else {
            // Eğer veritabanında hiç resim yoksa, bu mesajı göster
            echo '<p class="col-span-full text-center text-gray-500">Galeriye henüz resim eklenmemiş.</p>';
        }
        ?>
    </div>
</div>

<!-- FancyBox JS ve CSS dosyalarını internetten sayfaya dahil ediyoruz -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
<script>
  // FancyBox'ı bu sayfadaki resimler için başlat
  Fancybox.bind("[data-fancybox]", {
    // İsteğe bağlı ayarlar buraya eklenebilir
  });
</script>

<?php include 'footer.php'; ?>
