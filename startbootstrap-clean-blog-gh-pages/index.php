<?php

session_start();

require_once "config/dp.php";

require_once "core/functions.php";
require_once "core/validations.php";





require_once "views/layouts/header.php";





$page = isset($_GET['page']) ? $_GET['page'] : "home";

showMessage();

switch ($page) {
    case "home":
        include "./views/home.php";
        break;
    case "register":
        include "./views/auth/register.php";
        break;
    case "login":
        include "./views/auth/login.php";
        break;
    case "logout":
        include "./views/auth/login.php";
        break;
    case "sign-up":
        include "./controlers/auth/RegisterControler.php";
        break;
    case "auth-login":
        include "./controlers/auth/LoginControler.php";
        break;
    case "about":
        include "./views/about.php";
        break;
    default:
        include "./views/404.php";
}









require_once "views/layouts/footer.php";