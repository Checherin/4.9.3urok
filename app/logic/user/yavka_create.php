<?php
if(isset($_POST['login']) && isset($_POST['password']) && isset($_POST['email'])){
    $dbh = $conn->prepare('SELECT * FROM users WHERE login = :login');
    $dbh->execute(['login'=>$_POST['login']]);
    if($dbh->rowCount()>0){
        $error_reg = '<p style="color:red;margin: 0px 20px;padding:0px 0px 10px 0px;font-size: 24px">Пользователь с таким логином уже существует!</p>';
    } else{
        $dbh = $conn->prepare('INSERT INTO users (login, password, fio, phone, email)
                                VALUES (:login, :password, :fio, :phone, :email)');
        $dbh->execute([
            'login'    => $_POST['login'],
            'password' => $_POST['password'],
            'fio'      => $_POST['fio'],
            'phone'    => $_POST['phone'],
            'email'    => $_POST['email'],
        ]);
        header('Location: ./page_auth.php');
    }
} else{
    $error_reg = '';
}