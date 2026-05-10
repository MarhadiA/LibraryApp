<?php
session_start();
require_once '../config/database.php';

// 1. Proteksi Member
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'member') {
    header("Location: /Auth/login.php");
    exit;
}

$book_id = $_GET['id'] ?? null;
$user_id = $_SESSION['user_id']; // ID dari tabel 'users'

if (!$book_id) {
    header("Location: books.php?status=error&message=Buku tidak ditemukan");
    exit;
}

try {
    $pdo->beginTransaction();

    //  AMBIL MEMBER_ID 
    // tabel loans  merujuk ke tabel members
    $stmtMember = $pdo->prepare("SELECT id FROM members WHERE user_id = :uid LIMIT 1");
    $stmtMember->execute(['uid' => $user_id]);
    $member = $stmtMember->fetch();

    if (!$member) {
        throw new Exception("Profil member tidak ditemukan di tabel members.");
    }
    $member_id = $member['id'];

    // CEK STOK BUKU
    $stmtBook = $pdo->prepare("SELECT title, stock FROM books WHERE id = :id FOR UPDATE");
    $stmtBook->execute(['id' => $book_id]);
    $book = $stmtBook->fetch();

    if (!$book || $book['stock'] <= 0) {
        throw new Exception("Maaf, stok buku sudah habis.");
    }

    //  KURANGI STOK
    $updateStock = $pdo->prepare("UPDATE books SET stock = stock - 1 WHERE id = :id");
    $updateStock->execute(['id' => $book_id]);

    // 5. INSERT KE LOANS 
    // Kolom: book_id, member_id, loan_date, due_date, status
    $loan_date = date('Y-m-d');
    $due_date = date('Y-m-d', strtotime('+7 days'));

    $insertLoan = $pdo->prepare("
        INSERT INTO loans (book_id, member_id, loan_date, due_date, status) 
        VALUES (:bid, :mid, :ldate, :ddate, 'dipinjam')
    ");
    
    $insertLoan->execute([
        'bid'   => $book_id,
        'mid'   => $member_id,
        'ldate' => $loan_date,
        'ddate' => $due_date
    ]);

    $pdo->commit();
    header("Location: books.php?status=success&message=Berhasil meminjam buku " . urlencode($book['title']));

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    header("Location: books.php?status=error&message=" . urlencode($e->getMessage()));
}