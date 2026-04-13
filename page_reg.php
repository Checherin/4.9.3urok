<?php
    require_once './app/db/conn.php';
    require_once './app/form/form_reg.php';
    require_once './app/logic/auth/reg.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>БиблиоПоиск: Регистрация</title>
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="./css/page/reg_auth.css">
</head>
<body>
    <header>
        <img src="./img/logo.jpg" alt="логотип" loading="lazy">
        <h1>БиблиоПоиск: Регистрация</h1>
    </header>
    <nav>
        <a href="./page_auth.php">Авторизация</a>
        <a href="#" class="button_now">Регистрация</a>
    </nav>
    <main>
        <div class="block_form">
            <h2>Форма регистрации</h2>
            <?php
                form_reg();
                echo $error_reg;
            ?>
        </div>
    </main>
    <footer>
        <p>copy; БиблиоПоиск 2026</p>
    </footer>
</body>
</html>