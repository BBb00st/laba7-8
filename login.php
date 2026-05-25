<?php
// login.php
require_once 'auth.php';
if (isAdmin()) {
    header('Location: admin.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Авторизація</title>
    <style>
        body { font-family: Arial, sans-serif; background: #e9ecef; display: flex; height: 100vh; align-items: center; justify-content: center; margin: 0; }
        .login-card { background: #fff; padding: 40px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        h2 { text-align: center; margin-bottom: 25px; color: #333; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #ff5722; border: none; color: white; font-size: 16px; border-radius: 4px; cursor: pointer; font-weight: bold; }
        button:disabled { background: #ffab91; cursor: not-allowed; }
        #message { margin-top: 15px; text-align: center; font-weight: bold; color: #d32f2f; }
    </style>
</head>
<body>

<div class="login-card">
    <h2>Вхід в систему</h2>
    <form id="login-form">
        <div class="form-group">
            <label for="username">Логін</label>
            <input type="text" id="username" required>
        </div>
        <div class="form-group">
            <label for="password">Пароль</label>
            <input type="password" id="password" required>
        </div>
        <button type="submit" id="submit-btn">Увійти</button>
    </form>
    <div id="message"></div>
</div>

<script src="login.js"></script>
</body>
</html>