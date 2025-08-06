<?php include 'header.php'; ?>

<div class="container mx-auto px-4 py-12">
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-800">İletişim</h1>
        <p class="text-gray-500 mt-2">Soru, görüş ve fiyat teklifi için bize ulaşın.</p>
        <div class="w-24 h-1 bg-blue-600 mx-auto mt-4"></div>
    </div>

    <div class="bg-white p-8 rounded-lg shadow-lg">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <!-- İletişim Formu -->
            <div>
                <h3 class="text-2xl font-semibold mb-6">Mesaj Gönderin</h3>
                <?php if(isset($_SESSION['form_mesaj'])): ?>
                    <div class="p-4 mb-4 text-sm <?= strpos($_SESSION['form_mesaj'], 'başarıyla') !== false ? 'text-green-700 bg-green-100' : 'text-red-700 bg-red-100' ?> rounded-lg" role="alert">
                        <?= $_SESSION['form_mesaj']; ?>
                    </div>
                    <?php unset($_SESSION['form_mesaj']); ?>
                <?php endif; ?>

                <form action="form_handler.php" method="POST">
                    <div class="mb-4">
                        <label for="ad_soyad" class="block text-gray-700 mb-2">Adınız Soyadınız</label>
                        <input type="text" id="ad_soyad" name="ad_soyad" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    <div class="mb-4">
                        <label for="email" class="block text-gray-700 mb-2">E-posta Adresiniz</label>
                        <input type="email" id="email" name="email" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    <div class="mb-4">
                        <label for="telefon" class="block text-gray-700 mb-2">Telefon Numaranız</label>
                        <input type="tel" id="telefon" name="telefon" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="mb-4">
                        <label for="konu" class="block text-gray-700 mb-2">Konu</label>
                        <input type="text" id="konu" name="konu" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    <div class="mb-4">
                        <label for="mesaj" class="block text-gray-700 mb-2">Mesajınız</label>
                        <textarea id="mesaj" name="mesaj" rows="5" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required></textarea>
                    </div>
                    <div>
                        <button type="submit" class="w-full bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition duration-300 font-semibold">Gönder</button>
                    </div>
                </form>
            </div>

            <!-- İletişim Bilgileri ve Harita -->
            <div>
                <h3 class="text-2xl font-semibold mb-6">Bize Ulaşın</h3>
                <div class="space-y-4 text-gray-700">
                    <p class="flex items-center"><i class="fa fa-map-marker-alt mr-4 text-2xl text-blue-600"></i> <?= htmlspecialchars($ayarlar['adres']) ?></p>
                    <p class="flex items-center"><i class="fa fa-phone mr-4 text-2xl text-blue-600"></i> <?= htmlspecialchars($ayarlar['telefon']) ?></p>
                    <p class="flex items-center"><i class="fa fa-envelope mr-4 text-2xl text-blue-600"></i> <?= htmlspecialchars($ayarlar['email']) ?></p>
                </div>
                <div class="mt-8 rounded-lg overflow-hidden shadow-md">
                    <?= $ayarlar['google_maps'] ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>