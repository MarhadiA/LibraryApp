<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'member') {
    header("Location: /Auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$message = "";
$status = "";

//  AMBIL DATA PROFIL SAAT INI
$stmt = $pdo->prepare("
    SELECT u.full_name, u.email, u.username, m.phone, m.address, m.member_code 
    FROM users u 
    JOIN members m ON u.id = m.user_id 
    WHERE u.id = ?
");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

//  PROSES UPDATE DATA
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $_POST['full_name'];
    $phone     = $_POST['phone'];
    $address   = $_POST['address'];

    try {
        $pdo->beginTransaction();

        // Update Tabel Users
        $updateUser = $pdo->prepare("UPDATE users SET full_name = ? WHERE id = ?");
        $updateUser->execute([$full_name, $user_id]);

        // Update Tabel Members
        $updateMember = $pdo->prepare("UPDATE members SET phone = ?, address = ? WHERE user_id = ?");
        $updateMember->execute([$phone, $address, $user_id]);

        $pdo->commit();
        
        // Update Session jika perlu
        $_SESSION['full_name'] = $full_name;
        
        $message = "Profil berhasil diperbarui!";
        $status = "success";
        
        // Refresh data tampilan
        header("Refresh:1");
    } catch (Exception $e) {
        $pdo->rollBack();
        $message = "Gagal memperbarui profil: " . $e->getMessage();
        $status = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya | LIB-TECH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 flex min-h-screen">

    <?php include '../layout/sidebar.php'; ?>

    <div class="flex-1 p-10">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Pengaturan Profil</h1>
            <p class="text-gray-500 mb-8">Kelola informasi pribadi kamu agar admin mudah menghubungimu.</p>

            <?php if ($message): ?>
                <div class="mb-6 p-4 rounded-xl <?= $status === 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?> flex items-center gap-3 font-bold shadow-sm">
                    <i class="fa-solid <?= $status === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle' ?>"></i>
                    <?= $message ?>
                </div>
            <?php endif; ?>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-1">
                    <div class="bg-gradient-to-br from-gray-900 to-blue-900 p-6 rounded-3xl shadow-xl text-white relative overflow-hidden">
                        <div class="relative z-10">
                            <p class="text-xs font-bold opacity-60 uppercase tracking-widest mb-1">ID Anggota</p>
                            <p class="text-xl font-mono font-bold mb-8"><?= $user['member_code'] ?></p>
                            
                            <p class="text-xs font-bold opacity-60 uppercase tracking-widest mb-1">Nama Member</p>
                            <p class="text-lg font-bold italic"><?= htmlspecialchars($user['full_name']) ?></p>
                        </div>
                        <i class="fa-solid fa-id-card absolute -bottom-4 -right-4 text-8xl opacity-10 rotate-12"></i>
                    </div>
                </div>

                <div class="lg:col-span-2">
                    <form method="POST" class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Username (Read-only)</label>
                                <input type="text" value="<?= htmlspecialchars($user['username']) ?>" disabled class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-400 cursor-not-allowed">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Email</label>
                                <input type="text" value="<?= htmlspecialchars($user['email']) ?>" disabled class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-400 cursor-not-allowed">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-600 uppercase mb-2">Nama Lengkap</label>
                            <input type="text" name="full_name" value="<?= htmlspecialchars($user['full_name']) ?>" required class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-600 uppercase mb-2">Nomor Telepon / WA</label>
                            <input type="text" name="phone" value="<?= htmlspecialchars($user['phone']) ?>" placeholder="Contoh: 08123456789" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-600 uppercase mb-2">Alamat Lengkap</label>
                            <textarea name="address" rows="3" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition"><?= htmlspecialchars($user['address']) ?></textarea>
                        </div>

                        <div class="pt-4">
                            <button type="submit" class="w-full bg-blue-600 text-white py-4 rounded-2xl font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-200 active:scale-95">
                                <i class="fa-solid fa-save mr-2"></i>Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>