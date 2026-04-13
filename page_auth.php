<?php
    require_once './app/db/conn.php';
    require_once './app/form/form_auth.php';
    require_once './app/logic/auth/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>БиблиоПоиск: Авторизация</title>
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="./css/page/reg_auth.css">
</head>
<body>
    <header>
        <img src="./img/logo.jpg" alt="логотип" loading="lazy">
        <h1>БиблиоПоиск: Авторизация</h1>
    </header>

    <nav>
        <a href="#" class="button_now">Авторизация</a>
        <a href="./page_reg.php">Регистрация</a>
    </nav>
    <main>
        <div class="block_form">
            <h2>Форма авторизации</h2>
            <?php
                form_auth();
                echo $error_auth;
            ?>
        </div>
    </main>
    <footer>
        <p>copy; БиблиоПоиск 2026</p>
    </footer>
</body>
</html>