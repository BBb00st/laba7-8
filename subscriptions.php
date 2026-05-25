<?php
// subscriptions.php
header('Content-Type: application/json; charset=utf-8');
require_once 'subscription_functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inputData = file_get_contents('php://input');
    $data = json_decode($inputData, true);
    
    $email = isset($data['email']) ? trim($data['email']) : '';
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Некоректний формат email!']);
        exit;
    }
    
    $result = addSubscription($email);
    echo json_encode($result);
} else {
    echo json_encode(['success' => false, 'message' => 'Недопустимий метод запиту.']);
}