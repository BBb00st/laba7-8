<?php
// subscription_functions.php
// Окремий модуль для роботи з підписками (Рефакторинг)

function getSubscriptions() {
    $serFile = __DIR__ . '/storage/subscriptions.ser';
    if (file_exists($serFile)) {
        $fileData = file_get_contents($serFile);
        if (!empty($fileData)) {
            $unserialized = unserialize($fileData);
            return is_array($unserialized) ? $unserialized : [];
        }
    }
    return [];
}

function addSubscription($email) {
    $storageDir = __DIR__ . '/storage';
    $serFile = $storageDir . '/subscriptions.ser';
    $logFile = $storageDir . '/log.txt';

    if (!is_dir($storageDir)) {
        mkdir($storageDir, 0777, true);
    }

    $subscriptions = getSubscriptions();

    if (in_array($email, $subscriptions)) {
        return ['success' => false, 'message' => 'Цей email вже підписаний!'];
    }

    $subscriptions[] = $email;

    if (file_put_contents($serFile, serialize($subscriptions)) !== false) {
        $logMessage = "[" . date('Y-m-d H:i:s') . "] Нова підписка додана для email: " . $email . PHP_EOL;
        file_put_contents($logFile, $logMessage, FILE_APPEND);
        return ['success' => true, 'message' => 'Ваш email успішно додано до списку підписок!'];
    }

    return ['success' => false, 'message' => 'Помилка запису даних на serveri.'];
}