<?php
function form_yavka(){
    echo '<form method="post">
        <label>Выберите книгу</label>
        <select name="book"">
            <option value="" disabled selected>Книга</option>
            <option value="Мастер и Маргарита">Мастер и Маргарита</option>
            <option value="Толстый и тонкий">Толстый и тонкий</option>
            <option value="Станционный смотритель">Станционный смотритель</option>
        </select>
        <label>Выберите желаемую дату</label>
        <input type="date" name="date">
        <label>Выберите способ оплаты</label>
        <select name="oplata">
            <option value="Переводом по номеру телефона">Переводом по номеру телефона</option>
            <option value="Наличными">Наличными</option>
        </select>
        <button type="submit">Создать заявку</button>
        <p>Уже есть заявки? <a href="./user_yavka.php">Посмотреть</a></p>';

}