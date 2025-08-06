</main>
    <footer class="bg-gray-800 text-white mt-12">
        <div class="container mx-auto px-4 py-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">Canpolat Halı Yıkama</h3>
                    <p class="text-gray-400"><?= htmlspecialchars($ayarlar['site_aciklama']) ?></p>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">Hızlı Menü</h3>
                    <ul class="space-y-2">
                        <li><a href="index.php" class="hover:text-blue-400">Ana Sayfa</a></li>
                        <li><a href="hakkimizda.php" class="hover:text-blue-400">Hakkımızda</a></li>
                        <li><a href="hizmetlerimiz.php" class="hover:text-blue-400">Hizmetlerimiz</a></li>
                        <li><a href="galeri.php" class="hover:text-blue-400">Galeri</a></li>
                        <li><a href="iletisim.php" class="hover:text-blue-400">İletişim</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">İletişim Bilgileri</h3>
                    <ul class="space-y-2 text-gray-400">
                        <li class="flex items-start"><i class="fa fa-map-marker-alt mt-1 mr-3 text-blue-400"></i><span><?= htmlspecialchars($ayarlar['adres']) ?></span></li>
                        <li class="flex items-center"><i class="fa fa-phone mr-3 text-blue-400"></i><a href="tel:<?= htmlspecialchars($ayarlar['telefon']) ?>" class="hover:text-white"><?= htmlspecialchars($ayarlar['telefon']) ?></a></li>
                        <li class="flex items-center"><i class="fa fa-envelope mr-3 text-blue-400"></i><a href="mailto:<?= htmlspecialchars($ayarlar['email']) ?>" class="hover:text-white"><?= htmlspecialchars($ayarlar['email']) ?></a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-6 text-center text-gray-500">
                <p>&copy; <?= date('Y') ?> Canpolat Halı Yıkama. Tüm hakları saklıdır.</p>
            </div>
        </div>
    </footer>
    <script>
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            var menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });

        // Aktif sayfa linkini işaretleme
        const currentPage = window.location.pathname.split("/").pop();
        const navLinks = document.querySelectorAll('header a');
        navLinks.forEach(link => {
            if (link.getAttribute('href') === currentPage) {
                link.classList.add('active');
            }
        });
    </script>
</body>
</html>