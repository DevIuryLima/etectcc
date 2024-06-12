<?php
    session_start();
    unset($_SESSION['champions_id']);

    header("Location: login.php");
    die();

