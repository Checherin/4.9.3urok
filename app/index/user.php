<?php
    require_once '../../app/db/conn.php';
    require_once '../../app/form/form_yavka.php';
    require_once '../../app/logic/user/yavka_create.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>БиблиоПоиск: Формирование заявки</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="../../css/page/user.css">
    <link rel="stylesheet" href="https://unpkg.com/animate.css">
</head>
<body>
    <header>
        <img src="../../img/logo.jpg" alt="логотип" loading="lazy">
        <h1>БиблиоПоиск: Формирование заявки</h1>
    </header>

    <nav>
        <a href="#" class="button_now">Формирование заявки</a>
        <a href="./user_yavka.php">Мои заявки</a>
        <a href="../../logout.php">Выход</a>
    </nav>
    <main>
        <!-- Форма создания заявки-->
        <div class="user_block">
            <div class="user_block_form">
                <h2>Форма формирования заявки</h2>
                <?php
                    form_yavka();
                    // echo $accept_yavka;
                ?>
            </div>
            <!-- Слайдер -->
            <div class="user_block_form">
                <div id="S" class="slider">
                    <img src="../../img/1.jpg" alt="slide1">
                    <img src="../../img/2.jpg" alt="slide2" hidden>
                    <img src="../../img/3.jpg" alt="slide3" hidden>
                    <br>
                    <button onclick="g(-1)">Назад</button>
                    <button onclick="g(+1)">Вперед</button>
                </div>
                <script>
                    let i = 0;
                    let g = n =>{
                        let a = S.querySelectorAll('img');
                        a[i].hidden = 1;
                        i = (i + n + 3) % 3;
                        a[i].hidden = 0;
                    }
                    setInterval(g, 3000, 1);
                </script>
            </div>
        </div>
    </main>
    <footer>
        <p>copy; БиблиоПоиск 2026</p>
    </footer>
</body>
</html>