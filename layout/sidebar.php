<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$role = $_SESSION['role'] ?? 'member';
$current_page = $_SERVER['REQUEST_URI'];
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.tailwindcss.com"></script>

<div class="w-64 min-h-screen bg-gray-900 text-white flex flex-col shadow-xl sticky top-0">
    <div class="p-6 border-b border-gray-800">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 bg-blue-500 rounded-lg flex items-center justify-center">
                <i class="fa-solid fa-book-open text-white"></i>
            </div>
            <span class="text-xl font-bold tracking-wider text-blue-400">LIB-TECH</span>
        </div>
    </div>

    <nav class="flex-1 p-4 space-y-1 mt-4 overflow-y-auto">
        <p class="px-4 text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2">Utama</p>
        
        <a href="/<?= $role ?>/dashboard.php" 
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition <?= strpos($current_page, 'dashboard.php') !== false ? 'bg-blue-600 text-white' : 'hover:bg-gray-800 text-gray-400 hover:text-white' ?>">
            <i class="fa-solid fa-chart-pie w-5 text-center"></i>
            <span class="text-sm font-medium">Dashboard</span>
        </a>

        <?php if ($role === 'admin'): ?>
            <p class="px-4 text-[10px] font-bold text-gray-500 uppercase tracking-widest mt-6 mb-2">Katalog</p>
            <a href="/admin/books/index.php" class="flex items-center gap-3 px-4 py-2 rounded-xl transition <?= strpos($current_page, '/books/') !== false ? 'bg-blue-600/20 text-blue-400' : 'hover:bg-gray-800 text-gray-400 hover:text-white' ?>">
                <i class="fa-solid fa-book w-5 text-center"></i>
                <span class="text-sm">Manajemen Buku</span>
            </a>
            <a href="/admin/categories/index.php" class="flex items-center gap-3 px-4 py-2 rounded-xl transition <?= strpos($current_page, '/categories/') !== false ? 'bg-blue-600/20 text-blue-400' : 'hover:bg-gray-800 text-gray-400 hover:text-white' ?>">
                <i class="fa-solid fa-tags w-5 text-center"></i>
                <span class="text-sm">Manajemen Kategori</span>
            </a>

            <p class="px-4 text-[10px] font-bold text-gray-500 uppercase tracking-widest mt-6 mb-2">Transaksi</p>
            <a href="/admin/loans/index.php" class="flex items-center gap-3 px-4 py-2 rounded-xl transition <?= strpos($current_page, '/loans/') !== false ? 'bg-blue-600/20 text-blue-400' : 'hover:bg-gray-800 text-gray-400 hover:text-white' ?>">
                <i class="fa-solid fa-hand-holding-heart w-5 text-center"></i>
                <span class="text-sm">Peminjaman</span>
            </a>
            <a href="/admin/fines/index.php" class="flex items-center gap-3 px-4 py-2 rounded-xl transition <?= strpos($current_page, '/fines/') !== false ? 'bg-blue-600/20 text-blue-400' : 'hover:bg-gray-800 text-gray-400 hover:text-white' ?>">
                <i class="fa-solid fa-file-invoice-dollar w-5 text-center"></i>
                <span class="text-sm">Denda</span>
            </a>

            <p class="px-4 text-[10px] font-bold text-gray-500 uppercase tracking-widest mt-6 mb-2">Pengguna</p>
            <a href="/admin/members/index.php" class="flex items-center gap-3 px-4 py-2 rounded-xl transition <?= strpos($current_page, '/members/') !== false ? 'bg-blue-600/20 text-blue-400' : 'hover:bg-gray-800 text-gray-400 hover:text-white' ?>">
                <i class="fa-solid fa-address-card w-5 text-center"></i>
                <span class="text-sm">Manajemen Member</span>
            </a>


            <a href="/admin/users/index.php" 
            class="flex items-center gap-3 px-4 py-2 rounded-xl transition <?= strpos($current_page, '/users/') !== false ? 'bg-blue-600/20 text-blue-400' : 'hover:bg-gray-800 text-gray-400 hover:text-white' ?>">
                <i class="fa-solid fa-user-gear w-5 text-center"></i>
                <span class="text-sm font-medium">Manajemen User</span>
            </a>


            <p class="px-4 text-[10px] font-bold text-gray-500 uppercase tracking-widest mt-6 mb-2">Analitik</p>
            <a href="/admin/reports/index.php" 
            class="flex items-center gap-3 px-4 py-2 rounded-xl transition <?= strpos($current_page, '/reports/') !== false ? 'bg-blue-600 text-white' : 'hover:bg-gray-800 text-gray-400 hover:text-white' ?>">
                <i class="fa-solid fa-file-export w-5 text-center"></i>
                <span class="text-sm font-medium">Laporan Cetak</span>
            </a>

            <p class="px-4 text-[10px] font-bold text-gray-500 uppercase tracking-widest mt-6 mb-2">Sistem</p>
            <a href="/admin/settings/index.php" 
            class="flex items-center gap-3 px-4 py-2 rounded-xl transition <?= strpos($current_page, '/settings/') !== false ? 'bg-blue-600 text-white' : 'hover:bg-gray-800 text-gray-400 hover:text-white' ?>">
                <i class="fa-solid fa-gears w-5 text-center"></i>
                <span class="text-sm font-medium">Pengaturan</span>
            </a>


        <?php else: ?>
            <p class="px-4 text-[10px] font-bold text-gray-500 uppercase tracking-widest mt-6 mb-2">Perpustakaan</p>
            
            <a href="/member/books.php" 
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition <?= strpos($current_page, 'books.php') !== false ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/20' : 'hover:bg-gray-800 text-gray-400 hover:text-white' ?>">
                <i class="fa-solid fa-magnifying-glass w-5 text-center"></i>
                <span class="text-sm font-medium">Cari Buku</span>
            </a>

            <a href="/member/my_loans.php" 
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition <?= strpos($current_page, 'my_loans.php') !== false ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/20' : 'hover:bg-gray-800 text-gray-400 hover:text-white' ?>">
                <i class="fa-solid fa-clock-rotate-left w-5 text-center"></i>
                <span class="text-sm font-medium">Pinjaman Saya</span>
            </a>
             <a href="/member/profile.php" class="flex items-center gap-3 px-4 py-3 rounded-xl transition <?= strpos($current_page, 'profile.php') !== false ? 'bg-blue-600 text-white' : 'hover:bg-gray-800 text-gray-400 hover:text-white' ?>">
                <i class="fa-solid fa-user-circle w-5 text-center"></i>
                <span class="text-sm font-medium">Profil Saya</span>
            </a>
        <?php endif; ?>
    </nav>

    <div class="p-4 border-t border-gray-800">
        <a href="/Auth/logout.php" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-red-500/10 text-red-500 hover:bg-red-500 hover:text-white transition group w-full font-bold">
            <i class="fa-solid fa-right-from-bracket"></i>
            <span class="text-sm">Keluar</span>
        </a>
    </div>
</div>