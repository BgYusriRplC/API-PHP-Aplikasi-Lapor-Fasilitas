<?php
// /api/reports/update.php

include_once '../config.php';

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->id) || !isset($data->title) || !isset($data->description) || !isset($data->alamat)) {
    http_response_code(400);
    echo json_encode(["message" => "Data untuk update tidak lengkap."]);
    exit();
}

try {
    $query = "UPDATE reports SET title = :title, description = :description, alamat = :alamat WHERE id = :id";
    $stmt = $pdo->prepare($query);

    $stmt->bindParam(':title', $data->title);
    $stmt->bindParam(':description', $data->description);
    $stmt->bindParam(':alamat', $data->alamat);
    $stmt->bindParam(':id', $data->id);

    if ($stmt->execute()) {
        if ($stmt->rowCount() > 0) {
            http_response_code(200);
            echo json_encode(["message" => "Laporan berhasil diupdate."]);
        } else {
            http_response_code(200);
            echo json_encode(["message" => "Tidak ada data yang berubah."]);
        }
    } else {
        http_response_code(500);
        echo json_encode(["message" => "Gagal mengupdate laporan."]);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["message" => "Database error: " . $e->getMessage()]);
}
?>