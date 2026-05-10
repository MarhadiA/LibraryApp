<?php
session_start();
require_once '../config/database.php';

// 1. Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: /Auth/login.php");
    exit;
}

// 2. Ambil Data Statistik
$totalBuku = $pdo->query("SELECT SUM(stock) FROM books")->fetchColumn() ?: 0;
$totalMember = $pdo->query("SELECT COUNT(*) FROM members")->fetchColumn() ?: 0;
$totalPendapatan = $pdo->query("SELECT SUM(COALESCE(total_penalty, 0)) FROM penalties WHERE LOWER(status) = 'paid'")->fetchColumn() ?: 0;
$dendaTerutang = $pdo->query("SELECT SUM(COALESCE(total_penalty, 0)) FROM penalties WHERE LOWER(status) = 'unpaid'")->fetchColumn() ?: 0;

// 3. AMBIL DATA AKTIVITAS TERAKHIR (Tambahkan bagian ini)
// Query menggabungkan tabel loans, members (via users), dan books
$recentActivity = $pdo->query("
    SELECT 
        u.full_name, 
        b.title, 
        l.loan_date, 
        l.status 
    FROM loans l
    JOIN members m ON l.member_id = m.id
    JOIN users u ON m.user_id = u.id
    JOIN books b ON l.book_id = b.id
    ORDER BY l.created_at DESC 
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | LIB-TECH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 flex min-h-screen">
 
    <?php include dirname(__DIR__) . '/layout/sidebar.php'; ?>

    <div class="flex-1 p-10">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Ringkasan Perpustakaan</h1>
                <p class="text-gray-500">Pantau statistik dan aktivitas terbaru sistem.</p>
            </div>
            <div class="text-right">
                <p class="text-gray-400 text-xs uppercase font-bold tracking-widest">Login Sebagai</p>
                <p class="font-bold text-blue-600"><?= htmlspecialchars($_SESSION['full_name'] ?? 'Administrator') ?></p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-xs font-bold uppercase tracking-wider">Total Stok Buku</p>
                    <h2 class="text-3xl font-bold text-gray-800"><?= number_format($totalBuku) ?></h2>
                </div>
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center text-xl">
                    <i class="fa-solid fa-book"></i>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-xs font-bold uppercase tracking-wider">Member Aktif</p>
                    <h2 class="text-3xl font-bold text-gray-800"><?= number_format($totalMember) ?></h2>
                </div>
                <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center text-xl">
                    <i class="fa-solid fa-users"></i>
                </div>
            </div>

            <div class="bg-emerald-600 p-6 rounded-3xl shadow-lg text-white relative overflow-hidden group">
                <div class="relative z-10">
                    <p class="text-emerald-100 text-xs font-bold uppercase tracking-wider">Total Pendapatan</p>
                    <h2 class="text-2xl font-bold">Rp <?= number_format($totalPendapatan, 0, ',', '.') ?></h2>
                    <p class="text-[10px] mt-2 opacity-80">* Denda lunas diterima</p>
                </div>
                <i class="fa-solid fa-money-bill-trend-up absolute -bottom-2 -right-2 text-6xl opacity-10 group-hover:scale-110 transition"></i>
            </div>

            <div class="bg-red-600 p-6 rounded-3xl shadow-lg text-white relative overflow-hidden group">
                <div class="relative z-10">
                    <p class="text-red-100 text-xs font-bold uppercase tracking-wider">Denda Terutang</p>
                    <h2 class="text-2xl font-bold">Rp <?= number_format($dendaTerutang, 0, ',', '.') ?></h2>
                    <p class="text-[10px] mt-2 opacity-80">* Belum ditagih/bayar</p>
                </div>
                <i class="fa-solid fa-hand-holding-dollar absolute -bottom-2 -right-2 text-6xl opacity-10 group-hover:scale-110 transition"></i>
            </div>
        </div>

        <div class="mt-10 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-50 flex justify-between items-center">
                <h3 class="font-bold text-gray-800 flex items-center gap-2">
                    <i class="fa-solid fa-clock-rotate-left text-blue-500"></i> Aktivitas Terakhir
                </h3>
                <a href="/admin/loans/index.php" class="text-xs font-bold text-blue-600 hover:underline">Lihat Semua Transaksi</a>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 text-[10px] font-bold text-gray-400 uppercase tracking-widest">
                        <tr>
                            <th class="p-4">Nama Member</th>
                            <th class="p-4">Buku</th>
                            <th class="p-4">Tanggal</th>
                            <th class="p-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 text-sm text-gray-600">
                        <?php if (empty($recentActivity)): ?>
                            <tr><td colspan="4" class="p-8 text-center italic text-gray-400">Belum ada aktivitas hari ini.</td></tr>
                        <?php else: ?>
                            <?php foreach ($recentActivity as $act): ?>
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="p-4 font-bold text-gray-800"><?= htmlspecialchars($act['full_name']) ?></td>
                                <td class="p-4"><?= htmlspecialchars($act['title']) ?></td>
                                <td class="p-4"><?= date('d M Y', strtotime($act['loan_date'])) ?></td>
                                <td class="p-4">
                                    <span class="px-2 py-1 rounded-md text-[10px] font-black uppercase <?= $act['status'] == 'dipinjam' ? 'bg-orange-100 text-orange-600' : 'bg-green-100 text-green-600' ?>">
                                        <?= $act['status'] ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>