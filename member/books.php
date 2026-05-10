<?php
session_start();
require_once '../config/database.php';

// Proteksi Member
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'member') {
    header("Location: /Auth/login.php");
    exit;
}

// Fitur Pencarian
$search = $_GET['search'] ?? '';
$query = "SELECT * FROM books WHERE title ILIKE :search OR author ILIKE :search ORDER BY title ASC";
$stmt = $pdo->prepare($query);
$stmt->execute(['search' => "%$search%"]);
$books = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Buku | LIB-TECH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in { animation: fadeInDown 0.5s ease-out; }
    </style>
</head>
<body class="bg-gray-100 flex min-h-screen">
    
    <?php include dirname(__DIR__) . '/layout/sidebar.php'; ?>

    <div class="flex-1 p-10">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-800 tracking-tight">Katalog Buku</h1>
                <p class="text-gray-500">Halo, <?= htmlspecialchars($_SESSION['username'] ?? 'Member') ?>! Cari buku favoritmu di sini.</p>
            </div>
            
            <form method="GET" class="flex gap-2 w-full md:w-auto">
                <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" 
                       placeholder="Cari judul atau penulis..." 
                       class="px-4 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 w-full md:w-64 bg-white shadow-sm transition-all">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-xl hover:bg-blue-700 transition font-bold shadow-md active:scale-95">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </form>
        </div>

        <?php if (isset($_GET['message'])): ?>
            <div class="mb-8 p-4 rounded-2xl animate-fade-in flex items-center justify-between shadow-lg border-l-8 
                <?= $_GET['status'] === 'success' ? 'bg-green-50 border-green-500 text-green-800' : 'bg-red-50 border-red-500 text-red-800' ?>">
                <div class="flex items-center gap-4">
                    <div class="<?= $_GET['status'] === 'success' ? 'bg-green-500' : 'bg-red-500' ?> p-2 rounded-full text-white shadow-sm">
                        <i class="fa-solid <?= $_GET['status'] === 'success' ? 'fa-check-circle' : 'fa-triangle-exclamation' ?> text-xl"></i>
                    </div>
                    <div>
                        <p class="font-black leading-none mb-1"><?= $_GET['status'] === 'success' ? 'Berhasil!' : 'Ups, Gagal!' ?></p>
                        <p class="text-sm font-medium opacity-90"><?= htmlspecialchars($_GET['message']) ?></p>
                    </div>
                </div>
                <button onclick="this.parentElement.remove()" class="hover:rotate-90 transition-transform duration-300 p-2">
                    <i class="fa-solid fa-xmark text-lg opacity-50 hover:opacity-100"></i>
                </button>
            </div>
        <?php endif; ?>

        <?php if (count($books) > 0): ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                <?php foreach ($books as $book): ?>
                    <div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-gray-200 hover:shadow-2xl transition-all duration-300 group flex flex-col">
                        
                        <div class="h-80 bg-gray-200 flex items-center justify-center overflow-hidden relative">
                            <?php 
                            $rawPath = trim($book['image_url'] ?? ''); 
                            
                            if (empty($rawPath)) {
                                $displayUrl = "https://placehold.co/400x600?text=No+Cover";
                            } elseif (strpos($rawPath, 'data:image') === 0) {
                                $displayUrl = $rawPath; 
                            } elseif (filter_var($rawPath, FILTER_VALIDATE_URL)) {
                                $displayUrl = $rawPath;
                            } else {
                                $displayUrl = "/assets/img/covers/" . $rawPath;
                            }
                            ?>

                            <img src="<?= $displayUrl ?>" 
                                 alt="<?= htmlspecialchars($book['title']) ?>" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition duration-700"
                                 onerror="this.onerror=null; this.src='https://placehold.co/400x600?text=Cover+Bermasalah';">
                            
                            <div class="absolute top-4 right-4">
                                <span class="px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider shadow-lg <?= $book['stock'] > 0 ? 'bg-green-500 text-white' : 'bg-red-500 text-white' ?>">
                                    <?= $book['stock'] > 0 ? 'Tersedia: '.$book['stock'] : 'Habis' ?>
                                </span>
                            </div>
                        </div>

                        <div class="p-5 flex-1 flex flex-col">
                            <div class="mb-4 flex-1">
                                <h3 class="font-extrabold text-gray-800 text-lg leading-tight line-clamp-2 mb-1" title="<?= htmlspecialchars($book['title']) ?>">
                                    <?= htmlspecialchars($book['title']) ?>
                                </h3>
                                <p class="text-sm text-blue-600 font-semibold italic"><?= htmlspecialchars($book['author']) ?></p>
                            </div>
                            
                            <?php if ($book['stock'] > 0): ?>
                                <a href="borrow_process.php?id=<?= $book['id'] ?>" 
                                   onclick="return confirm('Pinjam buku \'<?= addslashes($book['title']) ?>\' sekarang?')"
                                   class="w-full block text-center bg-gray-900 text-white py-3 rounded-xl font-bold hover:bg-blue-600 transition-all shadow-lg active:scale-95 transform">
                                   <i class="fa-solid fa-hand-holding-bookmark mr-2"></i>Pinjam Sekarang
                                </a>
                            <?php else: ?>
                                <button disabled class="w-full bg-gray-100 text-gray-400 py-3 rounded-xl font-bold cursor-not-allowed">
                                   Stok Kosong
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="bg-white p-20 rounded-3xl text-center border-2 border-dashed border-gray-200">
                <i class="fa-solid fa-book-open text-6xl text-gray-200 mb-4"></i>
                <h2 class="text-xl font-bold text-gray-800">Buku tidak ditemukan</h2>
                <p class="text-gray-500 mb-6">Coba cari dengan judul atau penulis yang berbeda.</p>
                <a href="books.php" class="bg-blue-600 text-white px-6 py-2 rounded-xl font-bold hover:bg-blue-700 transition">Muat Ulang Katalog</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>