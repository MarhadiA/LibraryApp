<?php
session_start();
require_once '../../config/database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: /auth/login.php");
    exit;
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
$stmt->execute([$id]);
$category = $stmt->fetch();

// Jika data tidak ditemukan
if (!$category) {
    header("Location: index.php");
    exit;
}

// Proses Update
if (isset($_POST['update_category'])) {
    $name = trim($_POST['name']);
    if (!empty($name)) {
        $update = $pdo->prepare("UPDATE categories SET name = ? WHERE id = ?");
        $update->execute([$name, $id]);
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Edit Kategori</title>
</head>
<body class="bg-gray-100 flex">
    <?php include dirname(__DIR__, 2) . '/layout/sidebar.php'; ?>

    <div class="flex-1 p-10">
        <div class="max-w-md bg-white p-8 rounded-2xl shadow-lg border">
            <h1 class="text-2xl font-bold mb-6">Edit Kategori</h1>

            <form method="POST">
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Nama Kategori</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($category['name']) ?>" 
                           class="w-full p-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none" required>
                </div>
                <div class="flex gap-3">
                    <button type="submit" name="update_category" class="flex-1 bg-blue-600 text-white py-2.5 rounded-lg font-bold hover:bg-blue-700">Update</button>
                    <a href="index.php" class="flex-1 bg-gray-100 text-center py-2.5 rounded-lg font-bold text-gray-600 hover:bg-gray-200">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>