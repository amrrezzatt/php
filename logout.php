<?php
include 'nav.php';
session_start();
session_unset();
if (isset($_SESSION['img'])) {
    unset($_SESSION['img']);
}
session_destroy();
header('Location: login.php');