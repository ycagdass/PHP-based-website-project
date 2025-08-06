<?php
// --- FILE: admin/header.php ---
// ADMIN PANELİ HEADER DOSYASI
// Bu dosyanın içeriğini aşağıdakilerle değiştirin.

require_once 'config.php';
require_once 'auth_check.php';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Paneli</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
</head>
<body class="bg-gray-100">
<!-- DÜZELTME: Admin paneli mobil uyumlu hale getirildi -->
<div class="relative min-h-screen md:flex">
    <!-- Mobil için menü açma butonu -->
    <div class="bg-gray-800 text-gray-100 flex justify-between md:hidden">
        <a href="index.php" class="block p-4 text-white font-bold">Admin Paneli</a>
        <button id="admin-menu-button" class="mobile-menu-button p-4 focus:outline-none focus:bg-gray-700">
            <i class="fas fa-bars"></i>
        </button>
    </div>

    <!-- Sidebar -->
    <div id="admin-sidebar" class="bg-gray-800 text-white w-64 space-y-6 py-7 px-2 absolute inset-y-0 left-0 transform -translate-x-full md:relative md:translate-x-0 transition duration-200 ease-in-out z-20">
        <!-- Logo -->
        <a href="index.php" class="text-white flex items-center justify-center space-x-2 px-4">
             <img src="http://canpolathaliyikamakayseri.com.tr/uploads/logo.jpg" alt="Logo" class="h-14 w-auto">
        </a>
        
        <nav>
            <a href="index.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700">Kontrol Paneli</a>
            <a href="sayfa_yonetimi.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700">Sayfa Yönetimi</a>
            <a href="hizmet_yonetimi.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700">Hizmet Yönetimi</a>
            <a href="galeri_yonetimi.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700">Galeri Yönetimi</a>
            <a href="mesajlar.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700">Gelen Mesajlar</a>
            <a href="genel_ayarlar.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700">Genel Ayarlar</a>
            <a href="sifre_degistir.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700">Şifre Değiştir</a>
        </nav>
        <div class="absolute bottom-0 left-0 w-full p-4">
             <a href="logout.php" class="block text-center py-2.5 px-4 rounded transition duration-200 bg-red-500 hover:bg-red-600"><i class="fas fa-sign-out-alt mr-2"></i>Çıkış Yap</a>
        </div>
    </div>

    <!-- Ana İçerik -->
    <div class="flex-1 p-4 md:p-10 text-2xl font-bold">
        <main>
            <!-- Buraya sayfa içeriği gelecek -->