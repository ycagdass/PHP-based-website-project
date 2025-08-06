<?php
include 'header.php';

// Mesaj Silme
if (isset($_GET['sil'])) {
    $id = $_GET['sil'];
    $stmt = $pdo->prepare("DELETE FROM mesajlar WHERE id = ?");
    $stmt->execute([$id]);
    $_SESSION['mesaj'] = ['type' => 'success', 'text' => 'Mesaj başarıyla silindi.'];
    header("Location: mesajlar.php");
    exit();
}

$mesajlar = $pdo->query("SELECT * FROM mesajlar ORDER BY gonderim_tarihi DESC")->fetchAll();
?>

<h2 class="text-3xl font-bold mb-6 text-gray-700">Gelen Mesajlar</h2>

<?php if(isset($_SESSION['mesaj'])): ?>
    <div class="p-4 mb-4 text-sm <?= $_SESSION['mesaj']['type'] == 'success' ? 'text-green-700 bg-green-100' : 'text-red-700 bg-red-100' ?> rounded-lg" role="alert">
        <?= $_SESSION['mesaj']['text']; ?>
    </div>
    <?php unset($_SESSION['mesaj']); ?>
<?php endif; ?>

<div class="bg-white p-6 rounded-lg shadow-lg">
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white">
            <thead class="bg-gray-200">
                <tr>
                    <th class="py-2 px-4 text-left">Durum</th>
                    <th class="py-2 px-4 text-left">Gönderen</th>
                    <th class="py-2 px-4 text-left">Konu</th>
                    <th class="py-2 px-4 text-left">Tarih</th>
                    <th class="py-2 px-4 text-left">İşlemler</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($mesajlar as $mesaj): ?>
                <tr class="border-b <?= $mesaj['okundu'] ? 'bg-gray-50' : 'bg-blue-50 font-bold' ?>">
                    <td class="py-2 px-4">
                        <?php if(!$mesaj['okundu']): ?>
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Yeni</span>
                        <?php else: ?>
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Okundu</span>
                        <?php endif; ?>
                    </td>
                    <td class="py-2 px-4"><?= htmlspecialchars($mesaj['ad_soyad']) ?></td>
                    <td class="py-2 px-4"><?= htmlspecialchars($mesaj['konu']) ?></td>
                    <td class="py-2 px-4"><?= date('d.m.Y H:i', strtotime($mesaj['gonderim_tarihi'])) ?></td>
                    <td class="py-2 px-4">
                        <a href="mesaj_detay.php?id=<?= $mesaj['id'] ?>" class="text-blue-600 hover:text-blue-800 mr-3"><i class="fas fa-eye"></i> Oku</a>
                        <a href="mesajlar.php?sil=<?= $mesaj['id'] ?>" onclick="return confirm('Bu mesajı silmek istediğinizden emin misiniz?')" class="text-red-600 hover:text-red-800"><i class="fas fa-trash-alt"></i> Sil</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>