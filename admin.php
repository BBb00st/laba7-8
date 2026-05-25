<?php
// admin.php
require_once 'auth.php';
require_once 'subscription_functions.php';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Панель адміністратора</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f9; padding: 40px; color: #333; }
        .container { max-width: 800px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .header-panel { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 2px solid #ff5722; padding-bottom: 10px; }
        h2 { color: #ff5722; margin: 0; }
        .btn-logout { background: #e64a19; color: #fff; padding: 8px 16px; text-decoration: none; border-radius: 4px; font-weight: bold; }
        .btn-logout:hover { background: #b71c1c; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f2f2f2; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .error-box { background: #ffebee; border: 1px solid #ffcdd2; color: #c62828; padding: 20px; border-radius: 4px; text-align: center; }
        .error-box a { color: #c62828; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <?php if (isAdmin()): ?>
        <div class="header-panel">
            <h2>Панель адміністратора</h2>
            <a href="logout.php" class="btn-logout">Вихід (Log Out)</a>
        </div>
        
        <h3>Список підписників</h3>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Email підписника</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $emails = getSubscriptions(); 
                if (!empty($emails)): 
                    foreach ($emails as $index => $email): 
                ?>
                    <tr>
                        <td><?php echo $index + 1; ?></td>
                        <td><?php echo htmlspecialchars($email); ?></td>
                    </tr>
                <?php 
                    endforeach; 
                else: 
                ?>
                    <tr>
                        <td colspan="2" style="text-align: center;">Список підписок порожній.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="error-box">
            <h2>Доступ обмежено!</h2>
            <p>У вас немає прав для перегляду цієї сторінки. Будь ласка, <a href="login.php">авторизуйтесь</a>.</p>
        </div>
    <?php endif; ?>
</div>

</body>
</html>