<?php
session_start();
require_once '../../config/database.php';

$loan_id = $_GET['id'] ?? null;

if ($loan_id) {
    try {
        $pdo->beginTransaction();

        // 1. Update tabel PENALTIES 
        
        $stmt1 = $pdo->prepare("UPDATE penalties SET status = 'Paid' WHERE loan_id = ?");
        $stmt1->execute([$loan_id]);

        // 2. Tandai di tabel LOANS agar admin tahu denda sudah beres
        $stmt2 = $pdo->prepare("UPDATE loans SET fine_paid = true WHERE id = ?");
        $stmt2->execute([$loan_id]);

        $pdo->commit();
        header("Location: index.php?pay=success");
    } catch (Exception $e) {
        $pdo->rollBack();
        die("Gagal bayar: " . $e->getMessage());
    }
}