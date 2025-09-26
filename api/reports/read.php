<?php
// /api/reports/read.php

include_once '../config.php';

// PERBAIKAN 1: Mengambil user_id dari parameter URL.
// Jika tidak ada user_id, skrip akan berhenti.
$user_id = isset($_GET['user_id']) ? $_GET['user_id'] : null;

if (is_null($user_id)) {
    http_response_code(400); // Bad Request
    echo json_encode(["message" => "Parameter user_id tidak ditemukan."]);
    exit();
}

try {
    // PERBAIKAN 2: Klausa "WHERE" di dalam query SQL.
    // Ini adalah 'penjaga' utama yang memastikan hanya data milik user_id tersebut yang diambil.
    $query = "SELECT r.id, r.title, r.description, r.alamat, r.photo_url, r.latitude, r.longitude, r.status, r.created_at, u.username 
              FROM reports r
              JOIN users u ON r.user_id = u.id
              WHERE r.user_id = :user_id
              ORDER BY r.created_at DESC";

    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->execute();

    $reports = $stmt->fetchAll(PDO::FETCH_ASSOC);

    http_response_code(200);
    echo json_encode($reports);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["message" => "Gagal mengambil data: " . $e->getMessage()]);
}
?>