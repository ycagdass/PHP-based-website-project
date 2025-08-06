<?php
// --- FILE: public_html/header.php ---
// ANA SİTE HEADER DOSYASI
// Bu dosyanın içeriğini aşağıdakilerle değiştirin.

require_once 'config.php'; 
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($ayarlar['site_baslik']) ?></title>
    <meta name="description" content="<?= htmlspecialchars($ayarlar['site_aciklama']) ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <style>
        .active {
            color: #2563eb; /* blue-600 */
            font-weight: bold;
        }
    </style>
</head>
<body class="bg-gray-100 font-sans">
    <header class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-2">
                <!-- DÜZELTME: Yazı yerine logo eklendi ve mobil/pc için boyut ayarlandı -->
                <a href="index.php">
                    <img src="uploads/logo.jpg" alt="Canpolat Halı Yıkama Logosu" class="h-12 md:h-16 w-auto">
                </a>
                <div class="hidden md:flex items-center space-x-6">
                    <a href="index.php" class="text-gray-600 hover:text-blue-600">Ana Sayfa</a>
                    <a href="hakkimizda.php" class="text-gray-600 hover:text-blue-600">Hakkımızda</a>
                    <a href="hizmetlerimiz.php" class="text-gray-600 hover:text-blue-600">Hizmetlerimiz</a>
                    <a href="galeri.php" class="text-gray-600 hover:text-blue-600">Galeri</a>
                    <a href="iletisim.php" class="text-gray-600 hover:text-blue-600">İletişim</a>
                </div>
                <div class="flex items-center space-x-4">
                     <a href="tel:<?= htmlspecialchars($ayarlar['telefon']) ?>" class="bg-green-500 text-white px-4 py-2 rounded-full hover:bg-green-600 transition duration-300 flex items-center space-x-2 text-sm md:text-base">
                        <i class="fa fa-phone"></i>
                        <span class="hidden sm:inline"><?= htmlspecialchars($ayarlar['telefon']) ?></span>
                    </a>
                    <button id="mobile-menu-button" class="md:hidden text-gray-700 focus:outline-none">
                        <i class="fa fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t">
            <a href="index.php" class="block py-3 px-4 text-base text-gray-700 hover:bg-gray-200">Ana Sayfa</a>
            <a href="hakkimizda.php" class="block py-3 px-4 text-base text-gray-700 hover:bg-gray-200">Hakkımızda</a>
            <a href="hizmetlerimiz.php" class="block py-3 px-4 text-base text-gray-700 hover:bg-gray-200">Hizmetlerimiz</a>
            <a href="galeri.php" class="block py-3 px-4 text-base text-gray-700 hover:bg-gray-200">Galeri</a>
            <a href="iletisim.php" class="block py-3 px-4 text-base text-gray-700 hover:bg-gray-200">İletişim</a>
        </div>
    </header>
    <main>