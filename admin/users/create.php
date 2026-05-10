<?php
session_start();
require_once '../../config/database.php';

if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $role = $_POST['role'];

    try {
        $pdo->beginTransaction();

        // 1. Simpan ke tabel users
        $stmt = $pdo->prepare("INSERT INTO users (username, password, full_name, email, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$username, $password, $full_name, $email, $role]);
        $user_id = $pdo->lastInsertId();

        // 2. Jika role Member, buat entri otomatis di tabel members
        if ($role === 'member') {
            $member_code = "MBR-" . date('Ymd') . "-" . str_pad($user_id, 3, '0', STR_PAD_LEFT);
            $stmtMember = $pdo->prepare("INSERT INTO members (user_id, member_code, registered_date, is_active) VALUES (?, ?, CURRENT_DATE, true)");
            $stmtMember->execute([$user_id, $member_code]);
        }

        $pdo->commit();
        header("Location: index.php");
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "Gagal menambah user: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Tambah User Baru</title>
</head>
<body class="bg-gray-50 flex">
    <?php include dirname(__DIR__, 2) . '/layout/sidebar.php'; ?>
    <div class="flex-1 p-10">
        <div class="max-w-xl mx-auto bg-white p-8 rounded-2xl shadow-sm border border-gray-200">
            <h2 class="text-2xl font-bold mb-6">Tambah User Baru</h2>
            <form method="POST" class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-600 mb-1">Username</label>
                        <input type="text" name="username" required class="w-full p-2 border rounded-lg outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-600 mb-1">Password</label>
                        <input type="password" name="password" required class="w-full p-2 border rounded-lg outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-600 mb-1">Nama Lengkap</label>
                    <input type="text" name="full_name" required class="w-full p-2 border rounded-lg outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-600 mb-1">Email</label>
                    <input type="email" name="email" required class="w-full p-2 border rounded-lg outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-600 mb-1">Role Akses</label>
                    <select name="role" class="w-full p-2 border rounded-lg outline-none">
                        <option value="member">Member (Anggota Perpustakaan)</option>
                        <option value="admin">Admin (Pengelola)</option>
                    </select>
                </div>
                <button type="submit" name="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg font-bold hover:bg-blue-700 transition">Simpan User</button>
            </form>
        </div>
    </div>
</body>
</html>