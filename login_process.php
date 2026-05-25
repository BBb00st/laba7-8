<?php
// login_process.php
header('Content-Type: application/json; charset=utf-8');
require_once 'auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inputData = file_get_contents('php://input');
    $data = json_decode($inputData, true);

    $username = isset($data['username']) ? trim($data['username']) : '';
    $password = isset($data['password']) ? trim($data['password']) : '';

    if (login($username, $password)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Невірний логін або пароль.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Недопустимий метод запиту.']);
}