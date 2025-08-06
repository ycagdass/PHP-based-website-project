<?php
include 'header.php';

$error_message = '';
$success_message = '';

if (isset($_POST['sifre_degistir'])) {
    $mevcut_sifre = $_POST['mevcut_sifre'];
    $yeni_sifre = $_POST['yeni_sifre'];
    $yeni_sifre_tekrar = $_POST['yeni_sifre_tekrar'];
    $admin_id = $_SESSION['admin_id'];

    if (empty($mevcut_sifre) || empty($yeni_sifre) || empty($yeni_sifre_tekrar)) {
        $error_message = "Tüm alanlar doldurulmalıdır.";
    } elseif ($yeni_sifre !== $yeni_sifre_tekrar) {
        $error_message = "Yeni şifreler uyuşmuyor.";
    } else {
        $stmt = $pdo->prepare("SELECT sifre FROM adminler WHERE id = ?");
        $stmt->execute([$admin_id]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($mevcut_sifre, $admin['sifre'])) {
            $yeni_sifre_hash = password_hash($yeni_sifre, PASSWORD_DEFAULT);
            $update_stmt = $pdo->prepare("UPDATE adminler SET sifre = ? WHERE id = ?");
            $update_stmt->execute([$yeni_sifre_hash, $admin_id]);
            $success_message = "Şifreniz başarıyla değiştirildi.";
        } else {
            $error_message = "Mevcut şifreniz hatalı.";
        }
    }
}
?>

<h2 class="text-3xl font-bold mb-6 text-gray-700">Şifre Değiştir</h2>

<?php if ($error_message): ?>
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
        <?= $error_message ?>
    </div>
<?php endif; ?>
<?php if ($success_message): ?>
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
        <?= $success_message ?>
    </div>
<?php endif; ?>

<div class="bg-white p-6 rounded-lg shadow-lg max-w-lg mx-auto">
    <form action="sifre_degistir.php" method="POST">
        <div class="mb-4">
            <label for="mevcut_sifre" class="block text-gray-700">Mevcut Şifre</label>
            <input type="password" name="mevcut_sifre" id="mevcut_sifre" class="w-full mt-1 p-2 border rounded" required>
        </div>
        <div class="mb-4">
            <label for="yeni_sifre" class="block text-gray-700">Yeni Şifre</label>
            <input type="password" name="yeni_sifre" id="yeni_sifre" class="w-full mt-1 p-2 border rounded" required>
        </div>
        <div class="mb-6">
            <label for="yeni_sifre_tekrar" class="block text-gray-700">Yeni Şifre (Tekrar)</label>
            <input type="password" name="yeni_sifre_tekrar" id="yeni_sifre_tekrar" class="w-full mt-1 p-2 border rounded" required>
        </div>
        <button type="submit" name="sifre_degistir" class="w-full bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            Şifreyi Değiştir
        </button>
    </form>
</div>

<?php include 'footer.php'; ?>