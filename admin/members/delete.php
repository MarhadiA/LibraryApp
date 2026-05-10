<?php
session_start();
require_once '../../config/database.php';

// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: /auth/login.php");
    exit;
}

$id = $_GET['id'] ?? null;

if ($id) {
    try {
        // Mulai transaksi
        $pdo->beginTransaction();

        // Cek apakah member ada
        $stmtCheck = $pdo->prepare("SELECT user_id FROM members WHERE id = ?");
        $stmtCheck->execute([$id]);
        $member = $stmtCheck->fetch();

        if ($member) {
            // Hapus data di tabel members (profil)
         
            // query  melempar Exception (Error) secara otomatis.
            $stmtDelete = $pdo->prepare("DELETE FROM members WHERE id = ?");
            $stmtDelete->execute([$id]);

            $pdo->commit();
            header("Location: index.php?msg=deleted");
        } else {
            header("Location: index.php?msg=notfound");
        }

    } catch (PDOException $e) {
        $pdo->rollBack();
        // Cek jika error disebabkan oleh relasi 
        if ($e->getCode() == '23000' || $e->getCode() == '23503') {
            die("<script>
                alert('Gagal Hapus: Member ini sudah memiliki riwayat peminjaman buku. Silakan gunakan fitur Nonaktifkan saja agar data tetap konsisten.');
                window.location.href='index.php';
            </script>");
        } else {
            die("Terjadi kesalahan sistem: " . $e->getMessage());
        }
    }
} else {
    header("Location: index.php");
}
exit;