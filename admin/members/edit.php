<?php
session_start();
require_once '../../config/database.php';

$member_id = $_GET['id'] ?? null;
if (!$member_id) { header("Location: index.php"); exit; }

// Ambil data gabungan untuk ditampilkan di form
$stmt = $pdo->prepare("SELECT u.id AS user_id, u.full_name, u.email, m.* 
                       FROM members m JOIN users u ON m.user_id = u.id WHERE m.id = ?");
$stmt->execute([$member_id]);
$m = $stmt->fetch();

if (isset($_POST['submit'])) {
    $full_name = $_POST['full_name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $is_active = $_POST['is_active'];

    try {
        $pdo->beginTransaction();
        
        // 1. Update tabel users
        $stmt1 = $pdo->prepare("UPDATE users SET full_name = ? WHERE id = ?");
        $stmt1->execute([$full_name, $m['user_id']]);

        // 2. Update tabel members
        $stmt2 = $pdo->prepare("UPDATE members SET phone = ?, address = ?, is_active = ? WHERE id = ?");
        $stmt2->execute([$phone, $address, $is_active, $member_id]);

        $pdo->commit();
        header("Location: index.php");
    } catch (Exception $e) {
        $pdo->rollBack();
        die("Update Gagal: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Edit Member</title>
</head>
<body class="bg-gray-50 flex">
   <?php include dirname(__DIR__, 2) . '/layout/sidebar.php'; ?>
    <div class="flex-1 p-10">
        <div class="max-w-xl mx-auto bg-white p-8 rounded-2xl shadow-sm border border-gray-200">
            <h2 class="text-2xl font-bold mb-6">Edit Profil Anggota</h2>
            <form method="POST" class="space-y-4">
                <div>
                    <label class="block text-sm font-bold text-gray-600">Nama Lengkap</label>
                    <input type="text" name="full_name" value="<?= htmlspecialchars($m['full_name']) ?>" class="w-full p-2 border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-600">Nomor Telepon</label>
                    <input type="text" name="phone" value="<?= htmlspecialchars($m['phone'] ?? '') ?>" class="w-full p-2 border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-600">Alamat</label>
                    <textarea name="address" class="w-full p-2 border rounded-lg"><?= htmlspecialchars($m['address'] ?? '') ?></textarea>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-600">Status</label>
                    <select name="is_active" class="w-full p-2 border rounded-lg">
                        <option value="1" <?= $m['is_active'] ? 'selected' : '' ?>>Aktif</option>
                        <option value="0" <?= !$m['is_active'] ? 'selected' : '' ?>>Nonaktif</option>
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" name="submit" class="flex-1 bg-emerald-600 text-white py-2 rounded-lg font-bold">Simpan</button>
                    <a href="index.php" class="flex-1 bg-gray-100 text-center py-2 rounded-lg">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>