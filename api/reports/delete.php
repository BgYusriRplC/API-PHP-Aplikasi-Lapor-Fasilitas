<?php
// /api/reports/delete.php

include_once '../config.php';

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->id)) {
    http_response_code(400);
    echo json_encode(["message" => "ID Laporan tidak ditemukan."]);
    exit();
}

// Di aplikasi nyata, verifikasi user_id pemilik sebelum menghapus.

try {
    // 1. Dapatkan URL foto sebelum menghapus record dari database
    $query_select = "SELECT photo_url FROM reports WHERE id = :id";
    $stmt_select = $pdo->prepare($query_select);
    $stmt_select->bindParam(':id', $data->id);
    $stmt_select->execute();

    if ($row = $stmt_select->fetch(PDO::FETCH_ASSOC)) {
        $photo_path = '../' . $row['photo_url'];

        // 2. Hapus record dari database
        $query_delete = "DELETE FROM reports WHERE id = :id";
        $stmt_delete = $pdo->prepare($query_delete);
        $stmt_delete->bindParam(':id', $data->id);

        if ($stmt_delete->execute()) {
            if ($stmt_delete->rowCount() > 0) {
                // 3. Jika record berhasil dihapus, hapus file fotonya
                if (file_exists($photo_path)) {
                    unlink($photo_path);
                }
                http_response_code(200);
                echo json_encode(["message" => "Laporan berhasil dihapus."]);
            } else {
                http_response_code(404);
                echo json_encode(["message" => "Laporan tidak ditemukan."]);
            }
        } else {
            http_response_code(500);
            echo json_encode(["message" => "Gagal menghapus laporan."]);
        }
    } else {
        http_response_code(404);
        echo json_encode(["message" => "Laporan tidak ditemukan."]);
    }

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["message" => "Database error: " . $e->getMessage()]);
}
?>