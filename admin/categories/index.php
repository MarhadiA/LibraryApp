<?php
session_start();
require_once '../../config/database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: /auth/login.php");
    exit;
}

// Proses Tambah Kategori (CREATE)
if (isset($_POST['add_category'])) {
    $name = trim($_POST['name']);
    if (!empty($name)) {
        $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
        $stmt->execute([$name]);
        header("Location: index.php");
        exit;
    }
}

// Ambil data kategori (READ)
$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Kategori Buku</title>
    <!-- Tambahkan ini di dalam <head> -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 flex">
   <?php include dirname(__DIR__, 2) . '/layout/sidebar.php'; ?>

    <div class="flex-1 p-10">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Manajemen Kategori</h1>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Form Tambah -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border h-fit">
                <h2 class="text-xl font-bold mb-4">Tambah Kategori</h2>
                <form method="POST">
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Nama Kategori</label>
                        <input type="text" name="name" class="w-full p-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none" placeholder="Contoh: Novel" required>
                    </div>
                    <button type="submit" name="add_category" class="w-full bg-blue-600 text-white py-2.5 rounded-lg font-bold hover:bg-blue-700 transition">Simpan</button>
                </form>
            </div>

            <!-- Tabel Daftar Kategori -->
            <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="p-4 w-16 text-center">No</th>
                            <th class="p-4">Nama Kategori</th>
                            <th class="p-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php foreach ($categories as $i => $cat): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="p-4 text-center"><?= $i + 1 ?></td>
                            <td class="p-4 font-medium"><?= htmlspecialchars($cat['name']) ?></td>
                        <td class="p-4 text-center">
                            <div class="flex justify-center gap-2">
                                <!-- Tombol Edit (Kuning/Oren) -->
                                <a href="edit.php?id=<?= $cat['id'] ?>" 
                                class="flex items-center gap-1 bg-amber-100 text-amber-700 px-3 py-1.5 rounded-md hover:bg-amber-200 transition text-sm font-medium">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                </a>
                                
                                <!-- Tombol Hapus (Merah) -->
                                <a href="delete.php?id=<?= $cat['id'] ?>" 
                                class="flex items-center gap-1 bg-red-100 text-red-700 px-3 py-1.5 rounded-md hover:bg-red-200 transition text-sm font-medium"
                                onclick="return confirm('Hapus kategori ini?')">
                                    <i class="fa-solid fa-trash-can"></i> Hapus
                                </a>
                            </div>
                        </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>