<?php
if(isset($_COOKIE['isAdmin'])){
    if($_COOKIE['isAdmin'] == 1){
        header('Location: ./app/index/admin.php');
    } else if($_COOKIE['isAdmin'] == 0){
        header('Location: ./app/index/user.php');
    }
} else{
    header('Location: ./page_auth.php');
}