<?php
session_start();
require_once '../../config/database.php';

// 1. Laporan Buku Populer (Top 5 paling sering dipinjam)
$popular_books = $pdo->query("
    SELECT b.title, COUNT(l.id) as total_borrowed 
    FROM books b 
    JOIN loans l ON b.id = l.book_id 
    GROUP BY b.id, b.title 
    ORDER BY total_borrowed DESC 
    LIMIT 5
")->fetchAll();

// 2. Statistik Denda
$fine_stats = $pdo->query("
    SELECT 
        SUM(fine) FILTER (WHERE fine_paid = TRUE) as total_lunas,
        SUM(fine) FILTER (WHERE fine_paid = FALSE) as total_piutang
    FROM loans
")->fetch();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Laporan & Statistik</title>
</head>
<body class="bg-gray-50 flex">
     <?php include dirname(__DIR__, 2) . '/layout/sidebar.php'; ?>
    <div class="flex-1 p-10">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Laporan Perpustakaan</h1>

        <!-- Ringkasan Denda -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
            <div class="bg-green-50 p-6 rounded-2xl border border-green-100">
                <p class="text-green-600 text-xs font-bold uppercase tracking-wider">Total Denda Terbayar</p>
                <p class="text-2xl font-bold text-green-700">Rp <?= number_format($fine_stats['total_lunas'] ?? 0, 0, ',', '.') ?></p>
            </div>
            <div class="bg-red-50 p-6 rounded-2xl border border-red-100">
                <p class="text-red-600 text-xs font-bold uppercase tracking-wider">Total Denda Belum Bayar</p>
                <p class="text-2xl font-bold text-red-700">Rp <?= number_format($fine_stats['total_piutang'] ?? 0, 0, ',', '.') ?></p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Tombol Cetak -->
            <div class="bg-white p-6 rounded-2xl border shadow-sm text-center">
                <i class="fa-solid fa-print text-3xl text-blue-500 mb-4"></i>
                <h3 class="font-bold mb-4">Cetak Semua Transaksi</h3>
                <button onclick="window.print()" class="w-full py-2 bg-blue-600 text-white rounded-lg font-bold hover:bg-blue-700 transition">Print Laporan</button>
            </div>

            <!-- List Buku Populer -->
            <div class="md:col-span-2 bg-white p-6 rounded-2xl border shadow-sm">
                <h3 class="font-bold mb-4 text-gray-700">Top 5 Buku Terlaris</h3>
                <div class="space-y-4">
                    <?php foreach($popular_books as $book): ?>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600"><?= htmlspecialchars($book['title']) ?></span>
                        <div class="flex items-center gap-4">
                            <div class="w-32 bg-gray-100 h-2 rounded-full overflow-hidden">
                                <div class="bg-blue-500 h-full" style="width: <?= ($book['total_borrowed'] / $popular_books[0]['total_borrowed']) * 100 ?>%"></div>
                            </div>
                            <span class="text-xs font-bold text-gray-800"><?= $book['total_borrowed'] ?> Pinjaman</span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>