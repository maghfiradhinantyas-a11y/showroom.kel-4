<?php
require_once 'controllers/ManajemenShowroom.php';
$manager = new ManajemenShowroom();
$daftarKendaraan = $manager->loadDataInventaris();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Showroom Fiskal & Inventaris - Kelompok 4</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

    <div class="container mx-auto p-6">
        <header class="mb-8 text-center">
            <h1 class="text-3xl font-bold text-gray-800">Sistem Manajemen Inventaris & Fiskal Showroom</h1>
            <p class="text-gray-600 mt-2">Tugas Proyek PBO TRPL-1A — Kelompok 4</p>
        </header>

        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <table class="min-w-full leading-normal">
                <thead>
                    <tr class="bg-indigo-600 text-white text-left text-sm uppercase font-semibold">
                        <th class="px-5 py-3">Kendaraan</th>
                        <th class="px-5 py-3">Tahun</th>
                        <th class="px-5 py-3">Harga Dasar</th>
                        <th class="px-5 py-3">Spesifikasi Unik</th>
                        <th class="px-5 py-3 text-right">Beban Pajak Tahunan</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700 text-sm">
                    <?php foreach ($daftarKendaraan as $k): ?>
                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                            <td class="px-5 py-4 font-medium text-gray-900">
                                <?= $k->getBrand() . " - " . $k->getModel(); ?>
                            </td>
                            <td class="px-5 py-4"><?= $k->getTahun(); ?></td>
                            <td class="px-5 py-4">Rp <?= number_format($k->getHargaDasar(), 0, ',', '.'); ?></td>
                            <td class="px-5 py-4 italic text-blue-600">
                                <?= $k->tampilkanSpesifikasi(); ?>
                            </td>
                            <td class="px-5 py-4 text-right font-semibold text-red-600">
                                Rp <?= number_format($k->hitungPajakTahunan(), 0, ',', '.'); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>