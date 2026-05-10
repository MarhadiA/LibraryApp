<?php
session_start();
require_once '../../config/database.php';

// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: /Auth/login.php");
    exit;
}

// Ambil data kategori untuk dropdown
$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();

$message = "";
$status = "";

// Proses Simpan Data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title        = $_POST['title'];
    $author       = $_POST['author'];
    $publisher    = $_POST['publisher'];
    $year         = $_POST['year'] ?: null;
    $category_id  = $_POST['category_id'] ?: null;
    $stock        = $_POST['stock'] ?: 0;
    $location     = $_POST['location'];
    $image_url    = $_POST['image_url'];
    $rental_price = $_POST['rental_price'] ?: 0;

    try {
        $query = "INSERT INTO books (title, author, publisher, year, category_id, stock, location, image_url, rental_price) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($query);
        $stmt->execute([$title, $author, $publisher, $year, $category_id, $stock, $location, $image_url, $rental_price]);
        
        // Simpan pesan ke session dan lempar ke index.php
        $_SESSION['success_message'] = "Buku '" . $title . "' berhasil ditambahkan!";
        header("Location: index.php");
        exit;

    } catch (Exception $e) {
        $message = "Gagal menambah buku: " . $e->getMessage();
        $status = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Buku | Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 flex min-h-screen">

    <?php include '../../layout/sidebar.php'; ?>

    <div class="flex-1 p-10">
        <div class="max-w-4xl mx-auto">
            <div class="flex items-center gap-4 mb-8">
                <a href="index.php" class="w-10 h-10 bg-white border border-gray-200 rounded-xl flex items-center justify-center text-gray-400 hover:text-blue-600 transition shadow-sm">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">Tambah Buku Baru</h1>
                    <p class="text-gray-500 text-sm">Input data katalog perpustakaan secara lengkap.</p>
                </div>
            </div>

            <?php if ($message): ?>
                <div class="mb-6 p-4 rounded-2xl bg-red-100 text-red-700 font-bold shadow-sm flex items-center gap-3">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <?= $message ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm space-y-6">
                
                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Judul Buku</label>
                    <input type="text" name="title" required placeholder="Masukkan judul buku..." 
                           class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none transition">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Penulis (Author)</label>
                        <input type="text" name="author" placeholder="Nama penulis..." 
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none transition">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Penerbit (Publisher)</label>
                        <input type="text" name="publisher" placeholder="Nama penerbit..." 
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none transition">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Tahun Terbit</label>
                        <input type="number" name="year" placeholder="Contoh: 2023" 
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none transition">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Kategori</label>
                        <select name="category_id" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none transition appearance-none">
                            <option value="">Pilih Kategori</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">URL Gambar Sampul (Image URL)</label>
                    <input type="text" name="image_url" placeholder="https://example.com/image.jpg" 
                           class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none transition">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Lokasi Rak</label>
                        <input type="text" name="location" placeholder="Contoh: RAK-01" 
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none transition">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Jumlah Stok</label>
                        <input type="number" name="stock" value="1" min="0"
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none transition">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-emerald-600 uppercase tracking-widest mb-2">Harga Sewa (Rp)</label>
                        <input type="number" name="rental_price" value="0" min="0"
                               class="w-full px-4 py-3 bg-emerald-50 border border-emerald-100 text-emerald-700 font-bold rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none transition">
                    </div>
                </div>

                <div class="pt-6">
                    <button type="submit" class="w-full bg-blue-600 text-white py-4 rounded-2xl font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-100 active:scale-95">
                        Simpan ke Katalog Buku
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>