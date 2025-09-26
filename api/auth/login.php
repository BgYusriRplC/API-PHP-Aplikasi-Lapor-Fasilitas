<?php
// /api/auth/login.php

include_once '../config.php';

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->email) || !isset($data->password)) {
    http_response_code(400);
    echo json_encode(["message" => "Email dan password diperlukan."]);
    exit();
}

$email = $data->email;
$password = $data->password;

try {
    $query = "SELECT id, username, password FROM users WHERE email = :email LIMIT 1";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':email', $email);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $hashed_password = $row['password'];

        // Verifikasi password
        if (password_verify($password, $hashed_password)) {
            // Login sukses
            http_response_code(200);
            echo json_encode([
                "message" => "Login berhasil.",
                "user" => [
                    "id" => $row['id'],
                    "username" => $row['username']
                ]
            ]);
        } else {
            // Password salah
            http_response_code(401); // Unauthorized
            echo json_encode(["message" => "Email atau password salah."]);
        }
    } else {
        // User tidak ditemukan
        http_response_code(401);
        echo json_encode(["message" => "Email atau password salah."]);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["message" => "Terjadi kesalahan server: " . $e->getMessage()]);
}
?>