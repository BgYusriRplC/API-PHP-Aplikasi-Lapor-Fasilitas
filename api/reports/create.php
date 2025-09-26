<?php
// /api/reports/create.php

ini_set('display_errors', 1);
error_reporting(E_ALL);

include_once '../config.php';

function send_json_response($status_code, $message)
{
    http_response_code($status_code);
    echo json_encode(["message" => $message]);
    exit();
}

try {
    if (!isset($_POST['user_id']) || !isset($_POST['title']) || !isset($_POST['description']) || !isset($_POST['alamat']) || !isset($_POST['latitude']) || !isset($_POST['longitude']) || !isset($_FILES['photo'])) {
        send_json_response(400, "Data tidak lengkap. Semua field, termasuk foto, wajib diisi.");
    }

    if ($_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
        send_json_response(500, "Error saat upload file: code " . $_FILES['photo']['error']);
    }

    $upload_dir = "../uploads/";

    if (!is_dir($upload_dir) || !is_writable($upload_dir)) {
        send_json_response(500, "Server error: Direktori 'uploads' tidak ada atau tidak bisa ditulis.");
    }

    $file_extension = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
    $unique_filename = uniqid() . '_' . time() . '.' . $file_extension;
    $target_file = $upload_dir . $unique_filename;

    if (move_uploaded_file($_FILES['photo']['tmp_name'], $target_file)) {
        $photo_url = 'uploads/' . $unique_filename;
        $status_default = 'dilaporkan'; // Status diatur secara otomatis di sini

        $query = "INSERT INTO reports (user_id, title, description, alamat, photo_url, latitude, longitude, status) VALUES (:user_id, :title, :description, :alamat, :photo_url, :latitude, :longitude, :status)";
        $stmt = $pdo->prepare($query);

        $stmt->bindParam(':user_id', $_POST['user_id']);
        $stmt->bindParam(':title', $_POST['title']);
        $stmt->bindParam(':description', $_POST['description']);
        $stmt->bindParam(':alamat', $_POST['alamat']);
        $stmt->bindParam(':photo_url', $photo_url);
        $stmt->bindParam(':latitude', $_POST['latitude']);
        $stmt->bindParam(':longitude', $_POST['longitude']);
        $stmt->bindParam(':status', $status_default);

        if ($stmt->execute()) {
            send_json_response(201, "Laporan berhasil dibuat.");
        } else {
            unlink($target_file);
            send_json_response(500, "Gagal menyimpan laporan ke database.");
        }
    } else {
        send_json_response(500, "Maaf, terjadi kesalahan saat memindahkan file yang diupload.");
    }

} catch (Exception $e) {
    send_json_response(500, "General error: " . $e->getMessage());
}
?>