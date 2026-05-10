<?php
session_start();
require_once '../../config/database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: /Auth/login.php");
    exit;
}

$query = "
    SELECT 
        l.id as loan_id, 
        u.full_name, 
        b.title, 
        b.rental_price,
        COALESCE(p.total_penalty, 0) as total_penalty, 
        p.id as penalty_id,
        p.status as penalty_status
    FROM loans l
    JOIN members m ON l.member_id = m.id
    JOIN users u ON m.user_id = u.id
    JOIN books b ON l.book_id = b.id
    LEFT JOIN penalties p ON l.id = p.loan_id
    WHERE (l.fine_paid = false) -- Tampilkan yang denda/sewanya belum lunas
    ORDER BY l.created_at DESC
";

$unpaid_loans = $pdo->query($query)->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Pembayaran | Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 flex">
    <?php include '../../layout/sidebar.php'; ?>

    <div class="flex-1 p-10">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Pembayaran & Denda</h1>
            <p class="text-gray-500">Kelola tagihan sewa buku dan denda keterlambatan.</p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b">
                    <tr class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">
                        <th class="p-6">Peminjam</th>
                        <th class="p-6">Judul Buku</th>
                        <th class="p-6 text-right">Harga Sewa</th>
                        <th class="p-6 text-right">Denda</th>
                        <th class="p-6 text-right">Total Tagihan</th>
                        <th class="p-6 text-center">Aksi</th>
                    </tr>
                </thead>
            <tbody class="divide-y divide-gray-100">
    <?php foreach ($unpaid_loans as $l): 
        // Sekarang kita pakai total_penalty dari tabel denda
        $total_tagihan = $l['rental_price'] + $l['total_penalty'];
    ?>
    <tr class="hover:bg-gray-50/50 transition">
        <td class="p-6">
            <p class="font-bold text-gray-800"><?= htmlspecialchars($l['full_name']) ?></p>
        </td>
        <td class="p-6 text-gray-600"><?= htmlspecialchars($l['title']) ?></td>
        <td class="p-6 text-right font-medium text-gray-400">Rp <?= number_format($l['rental_price'], 0, ',', '.') ?></td>
        <td class="p-6 text-right font-medium text-red-500">Rp <?= number_format($l['total_penalty'], 0, ',', '.') ?></td>
        <td class="p-6 text-right font-black text-blue-600 text-lg">
            Rp <?= number_format($total_tagihan, 0, ',', '.') ?>
        </td>
        <td class="p-6 text-center">
            <a href="pay_process.php?id=<?= $l['loan_id'] ?>" 
               onclick="return confirm('Konfirmasi pembayaran lunas?')"
               class="bg-emerald-500 text-white px-4 py-2 rounded-lg text-xs font-bold hover:bg-emerald-600 transition shadow-md shadow-emerald-100">
                <i class="fa-solid fa-check-double mr-1"></i> Tandai Lunas
            </a>
        </td>
    </tr>
    <?php endforeach; ?>
</tbody>
        </div>
    </div>
</body>
</html>