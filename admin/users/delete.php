<?php
session_start();
require_once '../../config/database.php';

$id = $_GET['id'] ?? null;

if ($id) {
    // Jangan hapus diri sendiri
    if ($id == $_SESSION['user_id']) {
        die("<script>alert('Anda tidak bisa menghapus akun sendiri!'); window.location.href='index.php';</script>");
    }

    try {
        $pdo->beginTransaction();
        
        // Hapus di tabel members dulu jika ada (karena foreign key)
        $stmtMember = $pdo->prepare("DELETE FROM members WHERE user_id = ?");
        $stmtMember->execute([$id]);

        // Hapus di tabel users
        $stmtUser = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmtUser->execute([$id]);

        $pdo->commit();
        header("Location: index.php");
    } catch (Exception $e) {
        $pdo->rollBack();
        die("Gagal hapus: User mungkin masih memiliki keterkaitan data lainnya.");
    }
}