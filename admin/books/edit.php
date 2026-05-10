<?php
session_start();
require_once '../../config/database.php';

// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: /auth/login.php");
    exit;
}

// Cek ID Buku
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// Ambil data buku berdasarkan ID
$stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
$stmt->execute([$id]);
$book = $stmt->fetch();

// Jika buku tidak ditemukan
if (!$book) {
    header("Location: index.php");
    exit;
}

// Ambil semua kategori untuk dropdown
$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();

// Proses Update Data
if (isset($_POST['update_book'])) {
    $title       = $_POST['title'];
    $author      = $_POST['author'];
    $publisher   = $_POST['publisher'];
    $year        = $_POST['year'];
    $category_id = $_POST['category_id'];
    $stock       = $_POST['stock'];
    $location    = $_POST['location'];
    $image_url   = $_POST['image_url'];

    $sql = "UPDATE books SET 
            title = ?, 
            author = ?, 
            publisher = ?, 
            year = ?, 
            category_id = ?, 
            stock = ?, 
            location = ?, 
            image_url = ? 
            WHERE id = ?";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$title, $author, $publisher, $year, $category_id, $stock, $location, $image_url, $id]);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Edit Buku - Admin</title>
</head>
<body class="bg-gray-100 flex">
     <?php include dirname(__DIR__, 2) . '/layout/sidebar.php'; ?>

    <div class="flex-1 p-10">
        <div class="max-w-4xl mx-auto bg-white p-8 rounded-2xl shadow-sm border border-gray-200">
            <div class="flex items-center justify-between mb-8 border-b pb-4">
                <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-3">
                    <i class="fa-solid fa-pen-to-square text-amber-500"></i> Edit Informasi Buku
                </h2>
                <a href="index.php" class="text-gray-400 hover:text-gray-600 transition">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </a>
            </div>

            <form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                
                <!-- Judul Buku -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-gray-600 mb-2">Judul Buku</label>
                    <input type="text" name="title" 
                           value="<?= htmlspecialchars($book['title']) ?>" 
                           class="w-full p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 outline-none transition" required>
                </div>

                <!-- Preview & URL Gambar -->
                <div class="md:col-span-2 flex flex-col md:flex-row gap-6 bg-gray-50 p-4 rounded-xl border border-dashed border-gray-300">
                    <div class="w-24 h-32 bg-gray-200 rounded-lg overflow-hidden border flex-shrink-0">
                        <?php if ($book['image_url']): ?>
                            <img src="<?= htmlspecialchars($book['image_url']) ?>" class="w-full h-full object-cover">
                        <?php else: ?>
                            <div class="w-full h-full flex items-center justify-center text-gray-400 text-xs text-center p-2">No Cover</div>
                        <?php endif; ?>
                    </div>
                    <div class="flex-1">
                        <label class="block text-sm font-bold text-amber-600 mb-2">URL Gambar Cover (Update)</label>
                        <input type="url" name="image_url" 
                               value="<?= htmlspecialchars($book['image_url']) ?>" 
                               placeholder="https://link-gambar-baru.jpg"
                               class="w-full p-3 border border-amber-200 rounded-xl focus:ring-2 focus:ring-amber-500 outline-none transition">
                        <p class="text-[10px] text-gray-400 mt-2 italic">*Kosongkan jika tidak ingin ada gambar, atau masukkan URL baru untuk mengganti.</p>
                    </div>
                </div>

                <!-- Penulis -->
                <div>
                    <label class="block text-sm font-bold text-gray-600 mb-2">Nama Penulis</label>
                    <input type="text" name="author" 
                           value="<?= htmlspecialchars($book['author']) ?>" 
                           class="w-full p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none shadow-sm">
                </div>

                <!-- Penerbit -->
                <div>
                    <label class="block text-sm font-bold text-gray-600 mb-2">Penerbit</label>
                    <input type="text" name="publisher" 
                           value="<?= htmlspecialchars($book['publisher']) ?>" 
                           class="w-full p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none shadow-sm">
                </div>

                <!-- Kategori -->
                <div>
                    <label class="block text-sm font-bold text-gray-600 mb-2">Kategori</label>
                    <select name="category_id" class="w-full p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none bg-white shadow-sm" required>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= $c['id'] == $book['category_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Tahun -->
                <div>
                    <label class="block text-sm font-bold text-gray-600 mb-2">Tahun Terbit</label>
                    <input type="number" name="year" 
                           value="<?= $book['year'] ?>" 
                           class="w-full p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none shadow-sm">
                </div>

                <!-- Stok -->
                <div>
                    <label class="block text-sm font-bold text-gray-600 mb-2 text-red-600">Jumlah Stok</label>
                    <input type="number" name="stock" 
                           value="<?= $book['stock'] ?>" 
                           class="w-full p-3 border border-red-200 rounded-xl focus:ring-2 focus:ring-red-500 outline-none shadow-sm font-bold text-red-600" min="0">
                </div>

                <!-- Lokasi -->
                <div>
                    <label class="block text-sm font-bold text-gray-600 mb-2 text-blue-600">Lokasi Rak</label>
                    <input type="text" name="location" 
                           value="<?= htmlspecialchars($book['location']) ?>" 
                           class="w-full p-3 border border-blue-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none shadow-sm">
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-2">Stok Tersedia</label>
                    <input type="number" name="stock" value="<?= $b['stock'] ?? 0 ?>" required 
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-2">Harga Sewa (Rp)</label>
                    <input type="number" name="rental_price" value="<?= $b['rental_price'] ?? 0 ?>" required 
                        class="w-full px-4 py-3 border border-emerald-200 bg-emerald-50 rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none font-bold text-emerald-700">
                </div>
            </div>
                
                <!-- Action Buttons -->
                <div class="md:col-span-2 flex gap-4 mt-6 border-t pt-8">
                    <button type="submit" name="update_book" class="flex-[2] bg-amber-500 hover:bg-amber-600 text-white py-4 rounded-xl font-bold shadow-lg transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-check-double"></i> Update Data Buku
                    </button>
                    <a href="index.php" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-600 py-4 rounded-xl font-bold text-center flex items-center justify-center gap-2 transition border border-gray-200">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>