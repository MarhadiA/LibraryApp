<?php
session_start();
require_once '../config/database.php';

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    //  Ambil data user berdasarkan username
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    //  Pastikan $user ditemukan sebelum verifikasi
    if ($user) {
        // Cek password 
        $password_match = password_verify($password, $user['password']) || ($password === $user['password']);

        if ($password_match) {
            
            // Khusus Member: Cek status aktif
            if ($user['role'] == 'member') {
                $stmtMember = $pdo->prepare("SELECT is_active FROM members WHERE user_id = ?");
                $stmtMember->execute([$user['id']]);
                $member = $stmtMember->fetch();
                
                // Cek apakah data member ada dan statusnya false
                if ($member && isset($member['is_active']) && $member['is_active'] == false) {
                    $error = "Akun Anda dinonaktifkan oleh Admin.";
                }
            }

            //  Jika tidak ada error status, jalankan session
            if (!isset($error)) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['full_name'] = $user['full_name'];

                // Redirect sesuai folder role
                if ($user['role'] == 'admin') {
                    header("Location: ../admin/dashboard.php");
                } else {
                    header("Location: ../member/dashboard.php");
                }
                exit;
            }
        } else {
            $error = "Password salah!";
        }
    } else {
        // Jika $user bernilai false
        $error = "Username tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Login - E-Perpus</title>
</head>
<body class="bg-slate-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-2xl shadow-lg w-96">
        <h2 class="text-3xl font-bold text-blue-600 text-center mb-6">Login</h2>
        
        <?php if(isset($error)): ?>
            <div class="bg-red-100 text-red-600 p-3 rounded mb-4 text-sm text-center font-medium">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Username</label>
                <input type="text" name="username" class="w-full p-3 border rounded-lg outline-none focus:ring-2 focus:ring-blue-400" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Password</label>
                <input type="password" name="password" class="w-full p-3 border rounded-lg outline-none focus:ring-2 focus:ring-blue-400" required>
            </div>
            <button type="submit" name="login" class="w-full bg-blue-600 text-white p-3 rounded-lg font-bold hover:bg-blue-700 transition">
                Masuk
            </button>
        </form>
        <p class="text-center mt-6 text-sm text-gray-600">
            Belum punya akun? <a href="register.php" class="text-blue-600 font-bold hover:underline">Daftar Member</a>
        </p>
    </div>
</body>
</html>