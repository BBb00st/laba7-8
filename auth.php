<?php
// auth.php
// Серверні методи авторизації з використанням PHP-сесій
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('ADMIN_LOGIN', 'admin');
define('ADMIN_PASSWORD', 'admin');

function login($username, $password) {
    if ($username === ADMIN_LOGIN && $password === ADMIN_PASSWORD) {
        $_SESSION['is_admin'] = true;
        $_SESSION['username'] = $username;
        return true;
    }
    return false;
}

function isAdmin() {
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true;
}

function logout() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION = [];
    session_destroy();
}