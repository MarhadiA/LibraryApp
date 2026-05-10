<?php
session_start();
require_once '../../config/database.php';

// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: /auth/login.php");
    exit;
}

// Ambil semua user
$query = "SELECT * FROM users ORDER BY role ASC, full_name ASC";
$users = $pdo->query($query)->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Manajemen User</title>
</head>
<body class="bg-gray-50 flex">
    <?php include dirname(__DIR__, 2) . '/layout/sidebar.php'; ?>

    <div class="flex-1 p-10">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Manajemen User</h1>
                <p class="text-gray-500">Kelola akun Admin dan Member perpustakaan.</p>
            </div>
            <a href="create.php" class="bg-blue-600 text-white px-5 py-2 rounded-xl font-bold hover:bg-blue-700 transition flex items-center gap-2">
                <i class="fa-solid fa-plus"></i> Tambah User
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-100 border-b border-gray-200 text-gray-600 uppercase text-[10px] font-bold tracking-wider">
                    <tr>
                        <th class="p-4">Username</th>
                        <th class="p-4">Nama Lengkap</th>
                        <th class="p-4">Email</th>
                        <th class="p-4">Role</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php foreach ($users as $u): ?>
                    <tr class="hover:bg-gray-50 transition text-sm">
                        <td class="p-4 font-mono text-blue-600"><?= htmlspecialchars($u['username']) ?></td>
                        <td class="p-4 font-bold text-gray-800"><?= htmlspecialchars($u['full_name']) ?></td>
                        <td class="p-4 text-gray-600"><?= htmlspecialchars($u['email']) ?></td>
                        <td class="p-4">
                            <span class="px-3 py-1 rounded-full text-[10px] font-bold border <?= $u['role'] === 'admin' ? 'bg-purple-100 text-purple-700 border-purple-200' : 'bg-blue-100 text-blue-700 border-blue-200' ?>">
                                <?= strtoupper($u['role']) ?>
                            </span>
                        </td>
                        <td class="p-4 text-center">
                            <div class="flex justify-center gap-2">
                                <a href="edit.php?id=<?= $u['id'] ?>" class="w-8 h-8 flex items-center justify-center rounded-lg border text-blue-600 hover:bg-blue-50 transition">
                                    <i class="fa-solid fa-user-pen"></i>
                                </a>
                                <a href="delete.php?id=<?= $u['id'] ?>" class="w-8 h-8 flex items-center justify-center rounded-lg border text-red-500 hover:bg-red-50 transition" onclick="return confirm('Hapus user ini?')">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>