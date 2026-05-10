<?php
session_start();
require_once '../../config/database.php';

// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: /auth/login.php");
    exit;
}

// Proses Update Pengaturan
if (isset($_POST['update_settings'])) {
    $fine_amount = $_POST['fine_per_day'];
    
    try {
        // Cek apakah key sudah ada, jika ada update, jika tidak insert (Upsert)
        $stmt = $pdo->prepare("
            INSERT INTO settings (setting_key, setting_value) 
            VALUES ('fine_per_day', ?) 
            ON CONFLICT (setting_key) 
            DO UPDATE SET setting_value = EXCLUDED.setting_value
        ");
        $stmt->execute([$fine_amount]);
        $success_msg = "Pengaturan berhasil diperbarui!";
    } catch (PDOException $e) {
        $error_msg = "Gagal memperbarui pengaturan: " . $e->getMessage();
    }
}

// Ambil tarif denda saat ini
$stmt = $pdo->query("SELECT setting_value FROM settings WHERE setting_key = 'fine_per_day'");
$config = $stmt->fetch();
$current_fine = $config['setting_value'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Pengaturan Sistem</title>
</head>
<body class="bg-gray-50 flex">
    <?php include dirname(__DIR__, 2) . '/layout/sidebar.php'; ?>

    <div class="flex-1 p-10">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Pengaturan</h1>
            <p class="text-gray-500">Konfigurasi tarif denda dan parameter sistem lainnya.</p>
        </div>

        <div class="max-w-2xl">
            <?php if (isset($success_msg)): ?>
                <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 font-medium rounded-r-lg shadow-sm">
                    <i class="fa-solid fa-circle-check mr-2"></i> <?= $success_msg ?>
                </div>
            <?php endif; ?>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                    <h2 class="font-bold text-gray-700 text-lg">Kebijakan Denda</h2>
                </div>
                
                <form action="" method="POST" class="p-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                        <div>
                            <label class="block text-sm font-bold text-gray-600 mb-2">Denda Per Hari (Rp)</label>
                            <p class="text-xs text-gray-400 mb-4">Masukkan jumlah nominal denda yang dikenakan kepada member untuk setiap hari keterlambatan.</p>
                        </div>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 font-bold">Rp</span>
                            <input type="number" 
                                   name="fine_per_day" 
                                   value="<?= htmlspecialchars($current_fine) ?>" 
                                   required 
                                   min="0"
                                   class="w-full pl-12 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-blue-500 font-mono text-lg font-bold text-gray-700 transition">
                        </div>
                    </div>

                    <div class="mt-10 pt-6 border-t border-gray-100 flex justify-end">
                        <button type="submit" 
                                name="update_settings" 
                                class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-xl font-bold shadow-lg shadow-blue-100 transition flex items-center gap-2">
                            <i class="fa-solid fa-save"></i>
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>