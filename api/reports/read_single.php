<?php
// /api/reports/read_single.php

include_once '../config.php';

// Dapatkan ID dari query string URL (?id=...)
$id = isset($_GET['id']) ? $_GET['id'] : die();

try {
    $query = "SELECT r.id, r.title, r.description, r.photo_url, r.latitude, r.longitude, r.status, r.created_at, u.username 
              FROM reports r
              JOIN users u ON r.user_id = u.id
              WHERE r.id = ?
              LIMIT 1";

    $stmt = $pdo->prepare($query);
    $stmt->execute([$id]);

    if ($stmt->rowCount() > 0) {
        $report = $stmt->fetch(PDO::FETCH_ASSOC);
        http_response_code(200);
        echo json_encode($report);
    } else {
        http_response_code(404);
        echo json_encode(["message" => "Laporan tidak ditemukan."]);
    }

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["message" => "Gagal mengambil data: " . $e->getMessage()]);
}
?>