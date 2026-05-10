<?php
session_start();
require_once '../../config/database.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

try {
    // 1. Mulai transaksi 
    $pdo->beginTransaction();

    // 2. Hapus dulu histori di tabel loans yang berhubungan dengan buku ini
    $stmt1 = $pdo->prepare("DELETE FROM loans WHERE book_id = ?");
    $stmt1->execute([$id]);

    // 3. Baru hapus buku dari tabel books
    $stmt2 = $pdo->prepare("DELETE FROM books WHERE id = ?");
    $stmt2->execute([$id]);

    // Commit perubahan
    $pdo->commit();
    
    header("Location: index.php?msg=deleted");
} catch (Exception $e) {
    // Jika gagal, batalkan semua proses
    $pdo->rollBack();
    echo "Gagal menghapus: " . $e->getMessage();
}
exit;