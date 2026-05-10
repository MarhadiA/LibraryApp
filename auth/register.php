
<?php

require_once '../config/database.php'; 

// Cek apakah variabel $pdo sudah ada
if (!isset($pdo)) {
    die("Error: Koneksi database tidak ditemukan. Periksa file config/database.php");
}

if (isset($_POST['register'])) {
    $hashed_pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    try {
        $pdo->beginTransaction();
        
    //    Insert ke users
        $stmt = $pdo->prepare("INSERT INTO users (username, password, full_name, email, role) VALUES (?, ?, ?, ?, 'member') RETURNING id");
        $stmt->execute([$_POST['username'], $hashed_pass, $_POST['full_name'], $_POST['email']]);
        $user_id = $stmt->fetch()['id'];
        
        // Insert ke members (member_code otomatis sederhana)
        $member_code = "MBR-" . time();
        $stmtMember = $pdo->prepare("INSERT INTO members (user_id, member_code) VALUES (?, ?)");
        $stmtMember->execute([$user_id, $member_code]);
        
        $pdo->commit();
        echo "<script>alert('Registrasi Berhasil! Silakan Login'); window.location='login.php';</script>";
    } catch (Exception $e) {
        $pdo->rollBack();
        echo "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Link Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Manajemen Perpustakaan</title>
</head>
<body class="bg-gray-100">
  
<div class="max-w-md mx-auto mt-10 bg-white p-8 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold mb-6 text-center">Daftar Member Baru</h2>
    <form action="" method="POST">
        <input type="text" name="full_name" placeholder="Nama Lengkap" class="w-full p-2 mb-4 border rounded" required>
        <input type="text" name="username" placeholder="Username" class="w-full p-2 mb-4 border rounded" required>
        <input type="email" name="email" placeholder="Email" class="w-full p-2 mb-4 border rounded">
        <input type="password" name="password" placeholder="Password" class="w-full p-2 mb-4 border rounded" required>
        <button type="submit" name="register" class="w-full bg-blue-600 text-white p-2 rounded hover:bg-blue-700">Daftar</button>
    </form>
</div>

</body>
</html>