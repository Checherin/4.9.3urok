<?php
if(isset($_POST['login']) && isset($_POST['password'])){
    $dbh = $conn->prepare('SELECT * FROM users WHERE login = :login AND password = :password');
    $dbh->execute([
        'login'    =>$_POST['login'],
        'password' =>$_POST['password'],
        ]);
    if($dbh->rowCount()>0){
        $user = $dbh->fetch(PDO::FETCH_ASSOC);
        setcookie('id',      $user['id'],      time() +3600, '/');
        setcookie('login',   $user['login'],   time() +3600, '/');
        setcookie('email',   $user['email'],   time() +3600, '/');
        setcookie('isAdmin', $user['isAdmin'], time() +3600, '/');
        header('Location: ./index.php');
    }else{
        $error_auth = '<p style="color:red;margin: 0px 20px;padding:0px 0px 10px 0px;font-size: 24px">Логин или пароль введены неверно!</p>';
    }
} else{
    $error_auth = '';
}