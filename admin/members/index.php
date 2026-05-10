<?php
session_start();
require_once '../../config/database.php';

// Ambil data gabungan dengan semua kolom dari skema
$query = "SELECT 
            m.id AS member_id, 
            m.member_code, 
            m.phone, 
            m.address, 
            m.registered_date, 
            m.is_active, 
            u.full_name, 
            u.email 
          FROM members m
          JOIN users u ON m.user_id = u.id
          WHERE u.role = 'member'
          ORDER BY m.registered_date DESC";

$members = $pdo->query($query)->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Member Detail - Admin</title>
</head>
<body class="bg-gray-50 flex">
  <?php include dirname(__DIR__, 2) . '/layout/sidebar.php'; ?>

    <div class="flex-1 p-10">
        <div class="flex justify-between items-end mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Data Keanggotaan</h1>
                <p class="text-gray-500">Manajemen lengkap profil dan status aktif member.</p>
            </div>
            <div class="text-sm text-gray-400 font-mono">Total: <?= count($members) ?> Members</div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-100 border-b border-gray-200 text-gray-600 uppercase text-[10px] tracking-wider">
                    <tr>
                        <th class="p-4">ID & Kode</th>
                        <th class="p-4">Nama Lengkap & Email</th>
                        <th class="p-4">Kontak & Alamat</th>
                        <th class="p-4">Tgl Gabung</th>
                        <th class="p-4 text-center">Status</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php foreach ($members as $m): ?>
                    <tr class="hover:bg-gray-50/50 transition text-sm">
                        <td class="p-4">
                            <div class="font-bold text-blue-600 font-mono"><?= $m['member_code'] ?></div>
                            <div class="text-[10px] text-gray-400">ID: <?= $m['member_id'] ?></div>
                        </td>
                        <td class="p-4">
                            <div class="font-bold text-gray-800"><?= htmlspecialchars($m['full_name']) ?></div>
                            <div class="text-xs text-gray-500"><?= htmlspecialchars($m['email']) ?></div>
                        </td>
                        <td class="p-4">
                            <div class="text-gray-700"><i class="fa-solid fa-phone text-[10px] mr-1"></i> <?= htmlspecialchars($m['phone'] ?? '-') ?></div>
                            <div class="text-xs text-gray-400 truncate max-w-[150px]"><?= htmlspecialchars($m['address'] ?? '-') ?></div>
                        </td>
                        <td class="p-4 text-gray-500 text-xs">
                            <?= date('d M Y', strtotime($m['registered_date'])) ?>
                        </td>
                        <td class="p-4 text-center">
                            <span class="px-2 py-1 <?= $m['is_active'] ? 'bg-green-100 text-green-700 border-green-200' : 'bg-red-100 text-red-700 border-red-200' ?> rounded-md text-[10px] font-bold border">
                                <?= $m['is_active'] ? 'AKTIF' : 'NONAKTIF' ?>
                            </span>
                        </td>
                        <td class="p-4 text-center">
                            <div class="flex justify-center gap-2">
                                <a href="toggle_status.php?id=<?= $m['member_id'] ?>" class="w-8 h-8 flex items-center justify-center rounded-lg border hover:bg-gray-100 transition <?= $m['is_active'] ? 'text-orange-500' : 'text-green-600' ?>">
                                    <i class="fa-solid <?= $m['is_active'] ? 'fa-user-slash' : 'fa-user-check' ?>"></i>
                                </a>
                                <a href="edit.php?id=<?= $m['member_id'] ?>" class="w-8 h-8 flex items-center justify-center rounded-lg border hover:bg-gray-100 text-blue-600 transition">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <a href="delete.php?id=<?= $m['member_id'] ?>" 
                                    class="w-8 h-8 flex items-center justify-center rounded-lg border border-red-100 hover:bg-red-50 text-red-500 transition" 
                                    title="Hapus Member" 
                                    onclick="return confirm('Hapus member ini? Data login di tabel users akan tetap ada, tapi profil member akan hilang.')">
                                        <i class="fa-solid fa-trash-can"></i>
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