<?php

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    
    $email = $_POST['email'];
    
    $password = trim($_POST['password']);
    $error = validationLogin( $email, $password);
    if (!empty($error)) {
        setMessage("danger", $error);
        header("location: index.php?page=login");
        exit;
    }
    $res = loginUser($email,  $password);
    if ($res) {
        setMessage("success", "success login");
        header("location: index.php?page=home");
        exit;

    } else {
        setMessage("danger", "invalid email or password");
        header("location: index.php?page=login");
        exit;

    }
}