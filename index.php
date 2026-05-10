<?php
require_once 'config/database.php';

// Ambil parameter search dan kategori
$search = $_GET['search'] ?? '';
$category_id = $_GET['category'] ?? '';

// 1. Ambil Semua Kategori untuk Sidebar
$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();

// 2. Query Utama - Sesuaikan nama kolom dengan database (image_url)
$query = "SELECT b.id, b.title, b.author, b.rental_price, b.stock, b.image_url, c.name as category_name 
          FROM books b 
          JOIN categories c ON b.category_id = c.id 
          WHERE 1=1";
$params = [];

if (!empty($search)) {
    $query .= " AND (b.title ILIKE ? OR b.author ILIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if (!empty($category_id)) {
    $query .= " AND b.category_id = ?";
    $params[] = $category_id;
}

$query .= " ORDER BY b.id DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$books = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LIB-TECH | Perpustakaan Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 text-gray-800">

    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 h-16 flex justify-between items-center">
            <a href="index.php" class="text-2xl font-black text-blue-600 tracking-tighter">LIB<span class="text-gray-800">-TECH</span></a>
            <div class="flex gap-4">
                <a href="Auth/login.php" class="text-sm font-bold text-gray-600 pt-2">Login</a>
                <a href="Auth/register.php" class="bg-blue-600 text-white px-5 py-2 rounded-full text-sm font-bold hover:bg-blue-700 transition">Daftar</a>
            </div>
        </div>
    </nav>

    <header class="bg-blue-600 py-12 px-4 text-center text-white">
        <h1 class="text-3xl md:text-5xl font-extrabold mb-4">Cari Koleksi Buku</h1>
        <form action="index.php" method="GET" class="max-w-xl mx-auto relative">
            <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" 
                   placeholder="Cari judul atau penulis..." 
                   class="w-full pl-12 pr-4 py-3 rounded-xl text-gray-800 outline-none focus:ring-2 focus:ring-blue-300">
            <i class="fa-solid fa-magnifying-glass absolute left-4 top-4 text-gray-400"></i>
        </form>
    </header>

    <main class="max-w-7xl mx-auto px-4 py-10 flex flex-col md:flex-row gap-8">
        
        <aside class="w-full md:w-56">
            <h3 class="font-bold mb-4">Kategori</h3>
            <div class="flex flex-wrap md:flex-col gap-2">
                <a href="index.php" class="px-4 py-2 rounded-lg text-sm <?= empty($category_id) ? 'bg-blue-600 text-white' : 'bg-white' ?>">Semua</a>
                <?php foreach($categories as $cat): ?>
                    <a href="index.php?category=<?= $cat['id'] ?>" 
                       class="px-4 py-2 rounded-lg text-sm <?= $category_id == $cat['id'] ? 'bg-blue-600 text-white' : 'bg-white hover:bg-gray-100' ?>">
                        <?= htmlspecialchars($cat['name']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </aside>

        <section class="flex-1">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach($books as $b): ?>
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition">
                        <div class="h-56 bg-gray-200">
                            <?php 
                                // Cek data image_url dari database
                                $img = !empty($b['image_url']) ? $b['image_url'] : 'https://placehold.co/400x600?text=No+Cover';
                            ?>
                            <img src="<?= $img ?>" alt="Cover" class="w-full h-full object-cover">
                        </div>
                        
                        <div class="p-5">
                            <span class="text-[10px] font-bold text-blue-600 uppercase"><?= htmlspecialchars($b['category_name']) ?></span>
                            <h3 class="font-bold text-gray-800 truncate"><?= htmlspecialchars($b['title']) ?></h3>
                            <p class="text-xs text-gray-400 mb-4">Penulis: <?= htmlspecialchars($b['author']) ?></p>
                            
                            <div class="flex justify-between items-center mb-4">
                                <span class="text-blue-600 font-bold">Rp <?= number_format($b['rental_price'], 0, ',', '.') ?></span>
                                <span class="text-[10px] font-bold <?= $b['stock'] > 0 ? 'text-green-500' : 'text-red-500' ?>">
                                    STOK: <?= $b['stock'] ?>
                                </span>
                            </div>
                            
                            <a href="Auth/login.php" class="block text-center bg-blue-50 text-blue-600 py-2 rounded-lg text-xs font-bold hover:bg-blue-600 hover:text-white transition">Pinjam Buku</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </main>
</body>
</html>