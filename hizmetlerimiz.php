<?php
// --- FILE: public_html/hizmetlerimiz.php ---
// Bu dosyanın içeriğini aşağıdakilerle değiştirin.

include 'header.php'; 
?>

<div class="container mx-auto px-4 py-12">
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-800">Hizmetlerimiz</h1>
        <p class="text-gray-500 mt-2">Halılarınıza ve evinize değer katan profesyonel çözümlerimiz.</p>
        <div class="w-24 h-1 bg-blue-600 mx-auto mt-4"></div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php
        $stmt = $pdo->query("SELECT * FROM hizmetler ORDER BY sira ASC");
        while ($hizmet = $stmt->fetch()) {
        ?>
        <div class="bg-white rounded-lg shadow-lg overflow-hidden transform hover:-translate-y-2 transition-transform duration-300">
            <img src="<?= htmlspecialchars($hizmet['gorsel'] ? $hizmet['gorsel'] : 'https://placehold.co/400x250/e2e8f0/334155?text=Hizmet') ?>" alt="<?= htmlspecialchars($hizmet['hizmet_adi']) ?>" class="w-full h-56 object-cover">
            <div class="p-6">
                <h3 class="text-2xl font-semibold text-gray-800 mb-3"><?= htmlspecialchars($hizmet['hizmet_adi']) ?></h3>
                <p class="text-gray-600 leading-relaxed"><?= htmlspecialchars($hizmet['aciklama']) ?></p>
            </div>
        </div>
        <?php } ?>
    </div>
</div>

<?php include 'footer.php'; ?>
