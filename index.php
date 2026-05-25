<?php
// index.php (Початок файлу з перевіркою сесії)
require_once 'auth.php';

if (isAdmin()) {
    $authLink = 'logout.php';
    $authText = 'Log Out';
} else {
    $authLink = 'login.php';
    $authText = 'Log In';
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Головна сторінка</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f4f9; color: #333; }
        
        /* Стилі меню */
        nav { background: #333; padding: 15px; text-align: center; }
        nav a { color: white; margin: 0 15px; text-decoration: none; font-weight: bold; }
        nav a:hover { color: #ff5722; }

        /* Стилі слайдера */
        .slider-section { max-width: 1200px; margin: 30px auto; padding: 0 15px; }
        .swiper { width: 100%; height: auto; border-radius: 8px; overflow: hidden; }
        .swiper-slide img { width: 100%; height: auto; display: block; object-fit: cover; }
        .swiper-pagination-bullet-active { background: #ff5722 !important; }

        /* Стилі форми */
        .subscription-section { padding: 60px 20px; text-align: center; background-color: #fff; }
        .subscription-section h2 { margin-bottom: 20px; font-size: 24px; }
        .subscription-form { display: flex; justify-content: center; align-items: center; gap: 10px; max-width: 500px; margin: 0 auto; }
        .subscription-form input[type="email"] { flex: 1; padding: 12px 15px; border: 1px solid #ccc; border-radius: 4px; font-size: 16px; outline: none; }
        .subscription-form button { padding: 12px 25px; background-color: #ff5722; color: #fff; border: none; border-radius: 4px; font-size: 16px; cursor: pointer; transition: background-color 0.3s; }
        .subscription-form button:hover { background-color: #e64a19; }
        
        /* Стилі футера */
        footer { background-color: #1a1a1a; color: #fff; padding: 40px 20px; margin-top: 50px; border-radius: 8px 8px 0 0; }
        .footer-container { max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; }
        .footer-col h3 { font-size: 18px; margin-bottom: 15px; color: #ff5722; }
        .footer-col ul { list-style: none; }
        .footer-col ul li { margin-bottom: 10px; }
        .footer-col ul li a { color: #ccc; text-decoration: none; transition: color 0.3s; }
        .footer-col ul li a:hover { color: #fff; }
        .footer-bottom { text-align: center; padding-top: 30px; margin-top: 30px; border-top: 1px solid #333; color: #777; font-size: 14px; }
        
        @media (max-width: 600px) {
            .subscription-form { flex-direction: column; width: 100%; }
            .subscription-form input[type="email"], .subscription-form button { width: 100%; }
        }
    </style>
</head>
<body>

    <nav class="desktop-menu">
        <a href="index.php">Головна</a>
        <a href="admin.php">Адмінка</a>
        <a href="<?php echo $authLink; ?>"><?php echo $authText; ?></a>
    </nav>

    <section class="slider-section">
        <div class="swiper mySwiper">
            <div class="swiper-wrapper">
                <div class="swiper-slide"><img src="https://picsum.photos/1200/400?random=1" alt="Слайд 1"></div>
                <div class="swiper-slide"><img src="https://picsum.photos/1200/400?random=2" alt="Слайд 2"></div>
                <div class="swiper-slide"><img src="https://picsum.photos/1200/400?random=3" alt="Слайд 3"></div>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </section>

    <section class="subscription-section">
        <h2>Підпишіться на наші оновлення</h2>
        <form id="subscription-form" class="subscription-form">
            <input type="email" name="email" placeholder="Введіть ваш e-mail" required>
            <button type="submit">Підписатися</button>
        </form>
    </section>

    <footer>
        <div class="footer-container">
            <div class="footer-col">
                <h3>Про нас</h3>
                <p>Короткий опис компанії або вашого проєкту.</p>
            </div>
            <div class="footer-col">
                <h3>Посилання</h3>
                <ul>
                    <li><a href="#">Головна</a></li>
                    <li><a href="admin.php">Панель адміна</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Соцмережі</h3>
                <ul>
                    <li><a href="#">Telegram</a></li>
                    <li><a href="#">GitHub</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> Усі права захищені.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>