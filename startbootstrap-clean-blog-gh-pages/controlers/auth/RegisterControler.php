<?php

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = trim($_POST['password']);
    $error = validationRegister($name, $email, $password, $phone);
    if (!empty($error)) {
        setMessage("danger", $error);
        header("location: index.php?page=register");
        exit;
    }
    $res = registerUser($name, $email, $phone, $password);
    if ($res) {
        setMessage("success", "success register");
        header("location: index.php?page=home");
        exit;

    } else {
        setMessage("danger", $error);
        header("location: index.php?page=register");
        exit;

    }
}