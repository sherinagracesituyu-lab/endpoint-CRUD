<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

include "db.php";

$method = $_SERVER['REQUEST_METHOD'];
$request = explode('/', trim($_SERVER['PATH_INFO'] ?? '', '/'));
$resource = $request[0] ?? '';
$id = $request[1] ?? null;

$input = json_decode(file_get_contents("php://input"), true);

// Cek resource
if ($resource !== 'users') {
    echo json_encode(["status" => "error", "message" => "Endpoint tidak ditemukan"]);
    exit;
}

switch ($method) {
    // ===== CREATE =====
    case 'POST':
        $username = $input['username'] ?? '';
        $email = $input['email'] ?? '';
        $password = password_hash($input['password'] ?? '', PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";
        if ($conn->query($sql)) {
            echo json_encode(["status" => "success", "message" => "User berhasil ditambahkan"]);
        } else {
            echo json_encode(["status" => "error", "message" => $conn->error]);
        }
        break;

    // ===== READ =====
    case 'GET':
        if ($id) {
            $result = $conn->query("SELECT * FROM users WHERE id=$id");
            echo json_encode($result->fetch_assoc());
        } else {
            $result = $conn->query("SELECT * FROM users");
            $users = [];
            while ($row = $result->fetch_assoc()) {
                $users[] = $row;
            }
            echo json_encode($users);
        }
        break;

    // ===== UPDATE =====
    case 'PUT':
        if (!$id) {
            echo json_encode(["status" => "error", "message" => "ID tidak ditemukan"]);
            break;
        }
        $username = $input['username'] ?? '';
        $email = $input['email'] ?? '';
        $password = password_hash($input['password'] ?? '', PASSWORD_DEFAULT);

        $sql = "UPDATE users SET username='$username', email='$email', password='$password' WHERE id=$id";
        if ($conn->query($sql)) {
            echo json_encode(["status" => "success", "message" => "User berhasil diperbarui"]);
        } else {
            echo json_encode(["status" => "error", "message" => $conn->error]);
        }
        break;

    // ===== DELETE =====
    case 'DELETE':
        if (!$id) {
            echo json_encode(["status" => "error", "message" => "ID tidak ditemukan"]);
            break;
        }
        $sql = "DELETE FROM users WHERE id=$id";
        if ($conn->query($sql)) {
            echo json_encode(["status" => "success", "message" => "User berhasil dihapus"]);
        } else {
            echo json_encode(["status" => "error", "message" => $conn->error]);
        }
        break;

    default:
        echo json_encode(["status" => "error", "message" => "Metode tidak didukung"]);
        break;
}
?>