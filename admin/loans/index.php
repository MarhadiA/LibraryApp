<?php
session_start();
require_once '../../config/database.php';

// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: /auth/login.php");
    exit;
}

// Query untuk mengambil data peminjaman lengkap
$query = "SELECT 
            l.id AS loan_id, 
            l.loan_date, 
            l.due_date, 
            l.return_date, 
            l.status,
            u.full_name, 
            b.title AS book_title,
            m.member_code
          FROM loans l
          JOIN members m ON l.member_id = m.id
          JOIN users u ON m.user_id = u.id
          JOIN books b ON l.book_id = b.id
          ORDER BY l.loan_date ASC";

$loans = $pdo->query($query)->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Daftar Peminjaman</title>
</head>
<body class="bg-gray-50 flex">
        <?php include '../../layout/sidebar.php'; ?>

    <div class="flex-1 p-10">
        <div class="mb-8 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Transaksi Peminjaman</h1>
                <p class="text-gray-500">Pantau buku yang sedang dipinjam dan konfirmasi pengembalian.</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-100 border-b border-gray-200 text-gray-600 uppercase text-[10px] font-bold tracking-wider">
                    <tr>
                        <th class="p-4">Peminjam</th>
                        <th class="p-4">Buku</th>
                        <th class="p-4">Tgl Pinjam</th>
                        <th class="p-4">Tenggat</th>
                        <th class="p-4">Tgl Kembali</th>
                        <th class="p-4 text-center">Status</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    <?php foreach ($loans as $l): ?>
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="p-4">
                            <div class="font-bold text-gray-800"><?= htmlspecialchars($l['full_name']) ?></div>
                            <div class="text-[10px] text-blue-500 font-mono"><?= $l['member_code'] ?></div>
                        </td>
                        <td class="p-4">
                            <div class="text-gray-700 font-medium"><?= htmlspecialchars($l['book_title']) ?></div>
                        </td>
                        <td class="p-4 text-gray-500"><?= date('d/m/Y', strtotime($l['loan_date'])) ?></td>
                        <td class="p-4 text-gray-500"><?= date('d/m/Y', strtotime($l['due_date'])) ?></td>
                        <td class="p-4">
                            <?= $l['return_date'] ? date('d/m/Y', strtotime($l['return_date'])) : '<span class="text-gray-300">-</span>' ?>
                        </td>
                        <td class="p-4 text-center">
                            <?php 
                            $status_class = [
                                'dipinjam' => 'bg-orange-100 text-orange-600 border-orange-200',
                                'kembali' => 'bg-green-100 text-green-600 border-green-200',
                                'terlambat' => 'bg-red-100 text-red-600 border-red-200'
                            ];
                            $current_status = $l['status'];
                            // Cek otomatis terlambat jika belum kembali dan lewat due_date
                            if (!$l['return_date'] && strtotime(date('Y-m-d')) > strtotime($l['due_date'])) {
                                $current_status = 'terlambat';
                            }
                            ?>
                            <span class="px-3 py-1 rounded-full text-[10px] font-bold border <?= $status_class[$current_status] ?? 'bg-gray-100' ?>">
                                <?= strtoupper($current_status) ?>
                            </span>
                        </td>
                        <td class="p-4 text-center">
                            <?php if (!$l['return_date']): ?>
                            <a href="return_book.php?id=<?= $l['loan_id'] ?>" 
                               class="bg-emerald-500 text-white px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-emerald-600 transition"
                               onclick="return confirm('Konfirmasi pengembalian buku ini?')">
                                Konfirmasi Kembali
                            </a>
                            <?php else: ?>
                            <span class="text-gray-400 text-xs"><i class="fa-solid fa-circle-check"></i> Selesai</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>