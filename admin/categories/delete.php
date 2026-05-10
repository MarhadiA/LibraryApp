<?php
session_start();
require_once '../../config/database.php';

if (isset($_GET['id']) && $_SESSION['role'] === 'admin') {
    $id = $_GET['id'];
    // Hapus data kategori
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: index.php");
exit;