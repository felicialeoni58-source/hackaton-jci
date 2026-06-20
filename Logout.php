<?php
    include 'connection.php';
    unset($_SESSION['login']);
    header('location: home.php');
?>