<?php
session_start();
require_once '../config/database.php';

// Proteksi Member
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'member') {
    header("Location: /Auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil riwayat peminjaman user 
//  JOIN dari loans -> members -> books
$query = "
    SELECT 
        l.*, 
        b.title, 
        b.author, 
        b.image_url 
    FROM loans l
    JOIN members m ON l.member_id = m.id
    JOIN books b ON l.book_id = b.id
    WHERE m.user_id = :uid
    ORDER BY l.created_at DESC
";

$stmt = $pdo->prepare($query);
$stmt->execute(['uid' => $user_id]);
$loans = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Peminjaman | LIB-TECH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 flex min-h-screen">

    <?php include dirname(__DIR__) . '/layout/sidebar.php'; ?>

    <div class="flex-1 p-10">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800 tracking-tight">Riwayat Peminjaman</h1>
            <p class="text-gray-500">Pantau buku yang kamu pinjam dan tanggal pengembaliannya.</p>
        </div>

        <?php if (count($loans) > 0): ?>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase">Buku</th>
                            <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase text-center">Tgl Pinjam</th>
                            <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase text-center">Jatuh Tempo</th>
                            <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase text-center">Status</th>
                            <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase text-right">Denda</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php foreach ($loans as $loan): ?>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-16 bg-gray-200 rounded-md overflow-hidden flex-shrink-0">
                                            <?php 
                                            $img = trim($loan['image_url'] ?? '');
                                            if (strpos($img, 'data:image') === 0) { $src = $img; }
                                            elseif (filter_var($img, FILTER_VALIDATE_URL)) { $src = $img; }
                                            else { $src = "/assets/img/covers/" . ($img ?: 'default.jpg'); }
                                            ?>
                                            <img src="<?= $src ?>" class="w-full h-full object-cover">
                                        </div>
                                        <div>
                                            <p class="font-bold text-gray-800 line-clamp-1"><?= htmlspecialchars($loan['title']) ?></p>
                                            <p class="text-xs text-gray-500"><?= htmlspecialchars($loan['author']) ?></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center text-sm text-gray-600">
                                    <?= date('d M Y', strtotime($loan['loan_date'])) ?>
                                </td>
                                <td class="px-6 py-4 text-center text-sm font-semibold <?= (strtotime($loan['due_date']) < time() && $loan['status'] == 'dipinjam') ? 'text-red-600' : 'text-gray-600' ?>">
                                    <?= date('d M Y', strtotime($loan['due_date'])) ?>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <?php 
                                    $statusStyle = [
                                        'dipinjam' => 'bg-blue-100 text-blue-700',
                                        'kembali'  => 'bg-green-100 text-green-700',
                                        'telat'    => 'bg-red-100 text-red-700'
                                    ];
                                    $currentStatus = $loan['status'];
                                    // Logika sederhana jika melewati due_date tapi belum kembali
                                    if ($currentStatus == 'dipinjam' && strtotime($loan['due_date']) < time()) {
                                        $currentStatus = 'telat';
                                    }
                                    ?>
                                    <span class="px-3 py-1 rounded-full text-xs font-bold uppercase <?= $statusStyle[$currentStatus] ?? 'bg-gray-100' ?>">
                                        <?= $currentStatus ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <?php if ($loan['fine'] > 0): ?>
                                        <span class="text-sm font-bold <?= $loan['fine_paid'] ? 'text-green-600' : 'text-red-600' ?>">
                                            Rp <?= number_format($loan['fine'], 0, ',', '.') ?>
                                            <br><small class="text-[10px] uppercase"><?= $loan['fine_paid'] ? 'Lunas' : 'Belum Bayar' ?></small>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-gray-400 text-sm">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="bg-white p-20 rounded-3xl text-center border-2 border-dashed border-gray-200">
                <i class="fa-solid fa-clock-rotate-left text-6xl text-gray-200 mb-4"></i>
                <h2 class="text-xl font-bold text-gray-800">Belum ada riwayat</h2>
                <p class="text-gray-500 mb-6">Buku yang kamu pinjam akan muncul di sini.</p>
                <a href="books.php" class="bg-blue-600 text-white px-6 py-2 rounded-xl font-bold hover:bg-blue-700 transition">Cari Buku Sekarang</a>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>