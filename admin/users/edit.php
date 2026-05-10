<?php
session_start();
require_once '../../config/database.php';

// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: /auth/login.php");
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: index.php");
    exit;
}

// Ambil data user lama
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();

if (!$user) {
    die("User tidak ditemukan.");
}

if (isset($_POST['update'])) {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $role = $_POST['role'];
    $password = $_POST['password']; // Opsional: isi jika ingin ganti password

    try {
        $pdo->beginTransaction();

        // 1. Update Tabel Users
        if (!empty($password)) {
            // Jika password diisi, update dengan password baru
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $sql = "UPDATE users SET username = ?, password = ?, full_name = ?, email = ?, role = ? WHERE id = ?";
            $params = [$username, $hashed_password, $full_name, $email, $role, $id];
        } else {
            // Jika password kosong, jangan ubah password lama
            $sql = "UPDATE users SET username = ?, full_name = ?, email = ?, role = ? WHERE id = ?";
            $params = [$username, $full_name, $email, $role, $id];
        }
        
        $pdo->prepare($sql)->execute($params);

        // 2. Logika Sinkronisasi Tabel Members
        // Jika role diubah dari Admin ke Member, buatkan data di tabel members
        if ($role === 'member') {
            $stmtCheck = $pdo->prepare("SELECT id FROM members WHERE user_id = ?");
            $stmtCheck->execute([$id]);
            if (!$stmtCheck->fetch()) {
                $member_code = "MBR-" . date('Ymd') . "-" . str_pad($id, 3, '0', STR_PAD_LEFT);
                $pdo->prepare("INSERT INTO members (user_id, member_code, registered_date, is_active) VALUES (?, ?, CURRENT_DATE, true)")
                    ->execute([$id, $member_code]);
            }
        } 
        // Jika role diubah dari Member ke Admin, profil member bisa dihapus (opsional)
        // Namun biasanya dibiarkan saja agar histori peminjaman lama tidak hilang.

        $pdo->commit();
        header("Location: index.php?msg=updated");
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "Gagal update: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Edit User</title>
</head>
<body class="bg-gray-50 flex">
   <?php include dirname(__DIR__, 2) . '/layout/sidebar.php'; ?>

    <div class="flex-1 p-10">
        <div class="max-w-2xl mx-auto bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
            <div class="flex items-center gap-4 mb-8">
                <a href="index.php" class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-100 text-gray-600 hover:bg-gray-200">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <h2 class="text-2xl font-bold text-gray-800">Edit Akun User</h2>
            </div>

            <?php if(isset($error)): ?>
                <div class="bg-red-50 text-red-600 p-4 rounded-xl mb-6 border border-red-100 text-sm">
                    <?= $error ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-6">
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Username</label>
                        <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required 
                               class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Password Baru (Kosongkan jika tidak diganti)</label>
                        <input type="password" name="password" placeholder="••••••••"
                               class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Nama Lengkap</label>
                    <input type="text" name="full_name" value="<?= htmlspecialchars($user['full_name']) ?>" required
                           class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Email</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required
                           class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Hak Akses (Role)</label>
                    <select name="role" class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="member" <?= $user['role'] === 'member' ? 'selected' : '' ?>>Member (Anggota)</option>
                        <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin (Pengelola)</option>
                    </select>
                    <p class="text-[10px] text-gray-400 mt-2 px-1 italic">
                        *Jika role diubah ke Member, sistem akan otomatis membuat profil di tabel members jika belum ada.
                    </p>
                </div>

                <div class="pt-4">
                    <button type="submit" name="update" class="w-full bg-blue-600 text-white py-4 rounded-2xl font-bold hover:bg-blue-700 shadow-lg shadow-blue-100 transition duration-300">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>