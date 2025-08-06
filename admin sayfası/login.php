<?php
// Dosya yolu düzeltildi: config.php artık aynı klasörde aranıyor.
require_once 'config.php'; 

// Eğer zaten giriş yapmışsa, panele yönlendir
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: index.php");
    exit;
}

$error_message = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kullanici_adi = $_POST['kullanici_adi'];
    $sifre = $_POST['sifre'];

    $stmt = $pdo->prepare("SELECT * FROM adminler WHERE kullanici_adi = :kullanici_adi");
    $stmt->execute(['kullanici_adi' => $kullanici_adi]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($sifre, $admin['sifre'])) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_kullanici_adi'] = $admin['kullanici_adi'];
        header("Location: index.php");
        exit;
    } else {
        $error_message = "Kullanıcı adı veya şifre hatalı!";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Paneli Giriş</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
    <div class="w-full max-w-md bg-white p-8 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold text-center text-gray-700 mb-6">Admin Paneli Giriş</h2>
        <?php if ($error_message): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline"><?= $error_message ?></span>
            </div>
        <?php endif; ?>
        <form action="login.php" method="POST">
            <div class="mb-4">
                <label for="kullanici_adi" class="block text-gray-700 text-sm font-bold mb-2">Kullanıcı Adı</label>
                <input type="text" name="kullanici_adi" id="kullanici_adi" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
            </div>
            <div class="mb-6">
                <label for="sifre" class="block text-gray-700 text-sm font-bold mb-2">Şifre</label>
                <input type="password" name="sifre" id="sifre" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 mb-3 leading-tight focus:outline-none focus:shadow-outline" required>
            </div>
            <div class="flex items-center justify-between">
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline w-full">
                    Giriş Yap
                </button>
            </div>
        </form>
    </div>
</body>
</html>
