<?php
session_start();
require_once '../../config/database.php';

$id = $_GET['id'] ?? null;

if ($id) {
    try {
        // Balikkan nilai boolean is_active di tabel members
        $stmt = $pdo->prepare("UPDATE members SET is_active = NOT is_active WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: index.php");
    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
}
exit;