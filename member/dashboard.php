<?php
session_start();
require_once '../config/database.php';

// Proteksi:  yang login adalah member
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'member') {
    header("Location: /auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

//  Ambil data profil member
$stmt = $pdo->prepare("SELECT m.id, m.member_code, u.full_name FROM members m JOIN users u ON m.user_id = u.id WHERE u.id = ?");
$stmt->execute([$user_id]);
$member = $stmt->fetch();

//  Hitung statistik pribadi
$stmtActive = $pdo->prepare("SELECT COUNT(*) FROM loans WHERE member_id = ? AND status = 'dipinjam'");
$stmtActive->execute([$member['id']]);
$total_borrowed = $stmtActive->fetchColumn();

$stmtFine = $pdo->prepare("SELECT SUM(fine) FROM loans WHERE member_id = ? AND fine_paid = FALSE");
$stmtFine->execute([$member['id']]);
$unpaid_fine = $stmtFine->fetchColumn() ?? 0;

//  Ambil daftar peminjaman terbaru
$stmtLoans = $pdo->prepare("
    SELECT b.title, l.loan_date, l.due_date, l.status 
    FROM loans l 
    JOIN books b ON l.book_id = b.id 
    WHERE l.member_id = ? 
    ORDER BY l.loan_date DESC LIMIT 5
");
$stmtLoans->execute([$member['id']]);
$recent_loans = $stmtLoans->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Dashboard Member - LibTech</title>
</head>
<body class="bg-gray-50 flex">
     <?php include '../layout/sidebar.php'; ?>

    <div class="flex-1 p-10">
        <div class="mb-10">
            <h1 class="text-3xl font-bold text-gray-800">Selamat Datang, <?= htmlspecialchars($member['full_name']) ?>!</h1>
            <p class="text-gray-500">Berikut adalah ringkasan aktivitas perpustakaan kamu.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <a href="books.php" class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition group">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center text-xl group-hover:scale-110 transition">
                        <i class="fa-solid fa-book"></i>
                    </div>
                    <div>
                        <p class="text-gray-400 text-[10px] font-bold uppercase tracking-wider">Sedang Dipinjam</p>
                        <p class="text-2xl font-bold text-gray-800"><?= $total_borrowed ?> Buku</p>
                    </div>
                </div>
            </a>

            <a href="my_loans.php" class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition group">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-red-100 text-red-600 rounded-xl flex items-center justify-center text-xl group-hover:scale-110 transition">
                        <i class="fa-solid fa-circle-exclamation"></i>
                    </div>
                    <div>
                        <p class="text-gray-400 text-[10px] font-bold uppercase tracking-wider">Total Tagihan Denda</p>
                        <p class="text-2xl font-bold text-gray-800">Rp <?= number_format($unpaid_fine, 0, ',', '.') ?></p>
                    </div>
                </div>
            </a>

            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center text-xl">
                        <i class="fa-solid fa-id-card"></i>
                    </div>
                    <div>
                        <p class="text-gray-400 text-[10px] font-bold uppercase tracking-wider">ID Anggota</p>
                        <p class="text-2xl font-bold text-gray-800 font-mono"><?= $member['member_code'] ?></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="p-6 border-b border-gray-50 flex justify-between items-center">
                <h3 class="font-bold text-gray-800">Riwayat Peminjaman Terakhir</h3>
                <a href="my_loans.php" class="text-xs font-bold text-blue-600 hover:underline">Lihat Semua</a>
            </div>
            <table class="w-full text-left">
                <thead class="bg-gray-50 text-[10px] font-bold text-gray-400 uppercase tracking-widest">
                    <tr>
                        <th class="p-4">Judul Buku</th>
                        <th class="p-4">Tanggal Pinjam</th>
                        <th class="p-4">Jatuh Tempo</th>
                        <th class="p-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    <?php if (empty($recent_loans)): ?>
                        <tr><td colspan="4" class="p-8 text-center text-gray-400 italic">Belum ada riwayat peminjaman.</td></tr>
                    <?php endif; ?>

                    <?php foreach ($recent_loans as $l): ?>
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="p-4 font-bold text-gray-700"><?= htmlspecialchars($l['title']) ?></td>
                        <td class="p-4 text-gray-500"><?= date('d/m/Y', strtotime($l['loan_date'])) ?></td>
                        <td class="p-4 text-gray-500"><?= date('d/m/Y', strtotime($l['due_date'])) ?></td>
                        <td class="p-4 text-center">
                            <?php 
                            $status_color = [
                                'dipinjam' => 'bg-orange-100 text-orange-600 border-orange-200',
                                'kembali' => 'bg-green-100 text-green-600 border-green-200',
                                'terlambat' => 'bg-red-100 text-red-600 border-red-200'
                            ];
                            ?>
                            <span class="px-3 py-1 rounded-full text-[10px] font-bold border <?= $status_color[$l['status']] ?? 'bg-gray-100' ?>">
                                <?= strtoupper($l['status']) ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>