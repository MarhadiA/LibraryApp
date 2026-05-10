<?php
session_start();
require_once '../../config/database.php';

$loan_id = $_GET['id'] ?? null;

if ($loan_id) {
    try {
        $pdo->beginTransaction();

        // 1. Ambil data pinjam & cek deadline
        $stmt = $pdo->prepare("SELECT book_id, due_date FROM loans WHERE id = ?");
        $stmt->execute([$loan_id]);
        $loan = $stmt->fetch();

        if ($loan) {
            // 2. Logika Hitung Denda
            $skrg = date('Y-m-d');
            $deadline = $loan['due_date'];
            $total_denda = 0;

            if ($skrg > $deadline) {
                $selisih = (strtotime($skrg) - strtotime($deadline)) / (60 * 60 * 24);
                $total_denda = floor($selisih) * 5000; // Misal 5rb/hari
            }

            // 3. Simpan ke tabel PENALTIES
            if ($total_denda > 0) {
                $stmtP = $pdo->prepare("INSERT INTO penalties (loan_id, total_penalty, status) VALUES (?, ?, 'Unpaid')");
                $stmtP->execute([$loan_id, $total_denda]);
            }

            // 4. Update status LOANS & Balikin STOK
            $pdo->prepare("UPDATE loans SET status = 'returned', return_date = CURRENT_DATE WHERE id = ?")->execute([$loan_id]);
            $pdo->prepare("UPDATE books SET stock = stock + 1 WHERE id = ?")->execute([$loan['book_id']]);

            $pdo->commit();
            header("Location: index.php?status=success");
        }
    } catch (Exception $e) {
        $pdo->rollBack();
        die("Gagal: " . $e->getMessage());
    }
}