<?php
// /api/auth/register.php

include_once '../config.php';

// Mendapatkan data JSON yang dikirim
$data = json_decode(file_get_contents("php://input"));

// Validasi data input
if (
    !isset($data->username) ||
    !isset($data->email) ||
    !isset($data->password) ||
    empty(trim($data->username)) ||
    empty(trim($data->email)) ||
    empty(trim($data->password))
) {
    http_response_code(400); // Bad Request
    echo json_encode(["message" => "Data tidak lengkap. Mohon isi semua field."]);
    exit();
}

$username = trim($data->username);
$email = trim($data->email);
$password = trim($data->password);

// Hash password untuk keamanan
$hashed_password = password_hash($password, PASSWORD_BCRYPT);

try {
    $query = "INSERT INTO users (username, email, password) VALUES (:username, :email, :password)";
    $stmt = $pdo->prepare($query);

    // Bind parameters
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':password', $hashed_password);

    if ($stmt->execute()) {
        http_response_code(201); // Created
        echo json_encode(["message" => "Registrasi berhasil."]);
    } else {
        http_response_code(500); // Internal Server Error
        echo json_encode(["message" => "Gagal melakukan registrasi."]);
    }
} catch (PDOException $e) {
    http_response_code(500);
    // Cek jika error karena duplikat entry
    if ($e->errorInfo[1] == 1062) {
        echo json_encode(["message" => "Username atau Email sudah terdaftar."]);
    } else {
        echo json_encode(["message" => "Terjadi kesalahan: " . $e->getMessage()]);
    }
}
?>