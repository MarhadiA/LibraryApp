<?php
session_start();
require_once '../../config/database.php';

// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: /Auth/login.php");
    exit;
}

// Ambil data buku terbaru 
$query = "SELECT b.*, c.name as category_name FROM books b 
          LEFT JOIN categories c ON b.category_id = c.id 
          ORDER BY b.created_at DESC";
$books = $pdo->query($query)->fetchAll();
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Katalog Buku | Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>
<body class="bg-gray-50 flex min-h-screen">

    <?php include '../../layout/sidebar.php'; ?>

    <div class="flex-1 p-10">
        <div class="flex justify-between items-center mb-10">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Manajemen Koleksi</h1>
                <p class="text-gray-500">Kelola buku, stok, dan harga sewa harian.</p>
            </div>
  
            <a href="add.php" class="bg-blue-600 text-white px-6 py-3 rounded-2xl font-bold hover:bg-blue-700 transition flex items-center gap-2 shadow-lg shadow-blue-200">
                <i class="fa-solid fa-plus"></i> Tambah Buku
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            <?php foreach ($books as $b): ?>
            <div class="bg-white rounded-3xl border border-gray-100 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group">
                <div class="relative h-64 bg-gray-200 overflow-hidden">
                    <?php if (!empty($b['image_url'])): ?>
                        <img src="<?= htmlspecialchars($b['image_url']) ?>" alt="Cover" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    <?php else: ?>
                        <div class="w-full h-full flex flex-col items-center justify-center text-gray-400">
                            <i class="fa-solid fa-image text-4xl mb-2"></i>
                            <span class="text-xs italic">No Image</span>
                        </div>
                    <?php endif; ?>
                    
                    <div class="absolute top-4 left-4">
                        <span class="px-3 py-1 rounded-lg text-[10px] font-black uppercase shadow-sm <?= $b['stock'] > 0 ? 'bg-emerald-500 text-white' : 'bg-red-500 text-white' ?>">
                            <?= $b['stock'] > 0 ? 'Stok: ' . $b['stock'] : 'Habis' ?>
                        </span>
                    </div>

                    <div class="absolute inset-0 bg-black/40 flex items-center justify-center gap-4 opacity-0 group-hover:opacity-100 transition-opacity">
                        <a href="edit.php?id=<?= $b['id'] ?>" class="w-10 h-10 bg-white text-blue-600 rounded-full flex items-center justify-center hover:bg-blue-600 hover:text-white transition">
                            <i class="fa-solid fa-pen"></i>
                        </a>
                        <a href="delete.php?id=<?= $b['id'] ?>" onclick="return confirm('Hapus buku ini?')" class="w-10 h-10 bg-white text-red-600 rounded-full flex items-center justify-center hover:bg-red-600 hover:text-white transition">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                    </div>
                </div>

                <div class="p-6">
                    <div class="mb-1">
                        <span class="text-[10px] font-bold text-blue-500 uppercase tracking-widest"><?= htmlspecialchars($b['category_name'] ?? 'Umum') ?></span>
                    </div>
                    <h3 class="font-bold text-gray-800 text-lg truncate mb-1" title="<?= htmlspecialchars($b['title']) ?>">
                        <?= htmlspecialchars($b['title']) ?>
                    </h3>
                    <p class="text-xs text-gray-500 mb-4 flex items-center gap-1">
                        <i class="fa-solid fa-user-nib text-[10px]"></i> <?= htmlspecialchars($b['author'] ?? 'Anonim') ?>
                    </p>
                    
                    <div class="flex items-center justify-between pt-4 border-t border-gray-50">
                        <div>
                            <p class="text-[9px] text-gray-400 uppercase font-bold">Harga Sewa</p>
                            <p class="font-black text-emerald-600 text-sm">Rp <?= number_format($b['rental_price'], 0, ',', '.') ?></p>
                        </div>
                        <div class="text-right text-gray-400">
                            <i class="fa-solid fa-location-dot text-xs"></i>
                            <span class="text-[10px] font-bold uppercase"><?= htmlspecialchars($b['location'] ?? 'RAK-?') ?></span>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($books)): ?>
            <div class="text-center py-20">
                <i class="fa-solid fa-book-open text-6xl text-gray-200 mb-4"></i>
                <p class="text-gray-400 italic">Belum ada koleksi buku. Klik "Tambah Buku" untuk memulai.</p>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>