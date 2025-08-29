<?php
    session_start();
    session_unset();
    session_destroy();
    header('location: Login.php');
    if (isset($_COOKIE['shopping_cart'])) {
        setcookie('shopping_cart', '', time() - 3600, '/'); // Expire the cookie\
    }
?>