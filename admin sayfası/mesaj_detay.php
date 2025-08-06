<?php
include 'header.php';

if (!isset($_GET['id'])) {
    header("Location: mesajlar.php");
    exit();
}

$id = $_GET['id'];

// Mesajı okundu olarak işaretle
$pdo->prepare("UPDATE mesajlar SET okundu = 1 WHERE id = ?")->execute([$id]);

// Mesaj bilgilerini çek
$stmt = $pdo->prepare("SELECT * FROM mesajlar WHERE id = ?");
$stmt->execute([$id]);
$mesaj = $stmt->fetch();

if (!$mesaj) {
    header("Location: mesajlar.php");
    exit();
}
?>

<h2 class="text-3xl font-bold mb-6 text-gray-700">Mesaj Detayı</h2>

<div class="bg-white p-6 rounded-lg shadow-lg">
    <div class="border-b pb-4 mb-4">
        <p><strong>Gönderen:</strong> <?= htmlspecialchars($mesaj['ad_soyad']) ?></p>
        <p><strong>E-posta:</strong> <a href="mailto:<?= htmlspecialchars($mesaj['email']) ?>" class="text-blue-600"><?= htmlspecialchars($mesaj['email']) ?></a></p>
        <p><strong>Telefon:</strong> <?= htmlspecialchars($mesaj['telefon'] ?: 'Belirtilmemiş') ?></p>
        <p><strong>Tarih:</strong> <?= date('d.m.Y H:i', strtotime($mesaj['gonderim_tarihi'])) ?></p>
        <p><strong>Konu:</strong> <?= htmlspecialchars($mesaj['konu']) ?></p>
    </div>
    <div>
        <h4 class="font-semibold mb-2">Mesaj İçeriği:</h4>
        <p class="text-gray-700 whitespace-pre-wrap"><?= htmlspecialchars($mesaj['mesaj']) ?></p>
    </div>
    <div class="mt-6">
        <a href="mesajlar.php" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
            <i class="fas fa-arrow-left"></i> Geri Dön
        </a>
    </div>
</div>

<?php include 'footer.php'; ?>
