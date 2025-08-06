<?php include 'header.php'; 

// İstatistikler için verileri çek
$mesaj_sayisi = $pdo->query("SELECT count(*) FROM mesajlar WHERE okundu = 0")->fetchColumn();
$hizmet_sayisi = $pdo->query("SELECT count(*) FROM hizmetler")->fetchColumn();
$resim_sayisi = $pdo->query("SELECT count(*) FROM galeri")->fetchColumn();
?>

<h2 class="text-3xl font-bold mb-6 text-gray-700">Kontrol Paneli</h2>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div class="bg-blue-500 text-white p-6 rounded-lg shadow-lg">
        <div class="flex items-center">
            <i class="fas fa-envelope fa-3x mr-4"></i>
            <div>
                <p class="text-4xl font-bold"><?= $mesaj_sayisi ?></p>
                <p class="text-blue-200">Yeni Mesaj</p>
            </div>
        </div>
    </div>
    <div class="bg-green-500 text-white p-6 rounded-lg shadow-lg">
        <div class="flex items-center">
            <i class="fas fa-concierge-bell fa-3x mr-4"></i>
            <div>
                <p class="text-4xl font-bold"><?= $hizmet_sayisi ?></p>
                <p class="text-green-200">Toplam Hizmet</p>
            </div>
        </div>
    </div>
    <div class="bg-yellow-500 text-white p-6 rounded-lg shadow-lg">
        <div class="flex items-center">
            <i class="fas fa-images fa-3x mr-4"></i>
            <div>
                <p class="text-4xl font-bold"><?= $resim_sayisi ?></p>
                <p class="text-yellow-200">Galeri Resmi</p>
            </div>
        </div>
    </div>
</div>

<div class="mt-8 bg-white p-6 rounded-lg shadow-lg">
    <h3 class="text-xl font-semibold mb-4 text-gray-700">Son Gelen Mesajlar</h3>
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white">
            <thead class="bg-gray-200">
                <tr>
                    <th class="py-2 px-4 text-left">Gönderen</th>
                    <th class="py-2 px-4 text-left">Konu</th>
                    <th class="py-2 px-4 text-left">Tarih</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT ad_soyad, konu, gonderim_tarihi FROM mesajlar ORDER BY id DESC LIMIT 5");
                while($mesaj = $stmt->fetch()):
                ?>
                <tr class="border-b">
                    <td class="py-2 px-4"><?= htmlspecialchars($mesaj['ad_soyad']) ?></td>
                    <td class="py-2 px-4"><?= htmlspecialchars($mesaj['konu']) ?></td>
                    <td class="py-2 px-4"><?= date('d.m.Y H:i', strtotime($mesaj['gonderim_tarihi'])) ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>