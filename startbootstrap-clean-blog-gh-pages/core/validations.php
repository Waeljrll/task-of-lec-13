<?php

function validateRequire($input, $value)
{
    if (empty($value)) {
        return "$input is required";
    }
    return null;
}
function validateMinString($string)
{
    if (strlen($string) < 3) {
        return "$string must be a leat 3 character";
    }
    return null;
}

function validateEmail($email)
{
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "invalid email";
    }
    return null;
}

function validatePassword($password)
{
    if (strlen($password) < 6) {
        return "password must be a leat 6 character";
    }
    if (!preg_match("/[A-Z]/", $password)) {
        return "Password must be have uppercase ";

    }
    if (!preg_match("/[a-z]/", $password)) {
        return "Password must be have lowercase ";

    }

    if (!preg_match("/[0-9]/", $password)) {
        return "Password must be have numbers ";

    }
    return null;

}
function validateMessage($message)
{
    $message = trim($message);
    if (strlen($message) < 6) {
        return "Message must be at least 6 characters";
    }
    $message = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
    return null;

}

function validatePasswordMatch($password, $confirm_password)
{
    return $password === $confirm_password ? null : "password and confirm password don't match";
}

function validationRegister($name, $email, $password,$phone)
{
    $inputs = [
        "name" => trim($name),
        "email" => trim($email),
        "password" => $password,
        "phone" => $phone,
        

    ];

    foreach ($inputs as $input => $value) {
        if ($error = validateRequire($input, $value)) {
            return $error;
        }
    }
    
    if ($error = validateMinString($name)) {
        return $error;
    }
    if ($error = validateEmail($email)) {
        return $error;
    }
    if ($error = validatePassword($password)) {
        return $error;
    }
    if ($error = validatePhone($phone)) {
        return $error;
    }
    
    
    return null;
}
function validationLogin($email, $password)
{
    $inputs = [
        "email" => trim($email),
        "password" => $password,
    ];

    foreach ($inputs as $input => $value) {
        if ($error = validateRequire($input, $value)) {
            return $error;
        }
    }


    if ($error = validateEmail($email)) {
        return $error;
    }

    return null;
}

function validationcontact($name, $email, $message)
{
    $inputs = [
        "name" => trim($name),
        "email" => trim($email),
        "Message" => $message,
    ];
    foreach ($inputs as $input => $value) {
        if ($error = validateRequire($input, $value)) {
            return $error;
        }
        if ($error = validateMinString($name)) {
            return $error;
        }
        if ($error = validateEmail($email)) {
            return $error;
        }
        if ($error = validateMessage($message)) {
            return $error;
        }


    }
    return null;







}

function validatePrice($price)
{
    if (!is_numeric($price)) {
        return "Price must be a number";
    }
    $value = (float) $price;
    if ($value <= 0) {
        return "Price must be greater than zero";
    }
    if (!preg_match('/^\d+(\.\d{1,2})?$/', $price)) {
        return "Price must have at most 2 decimal places";
    }
    return null;
}

function validateImage($image)
{
    if ($image['error'] != 0) {
        return "there is an error in image";
    }
    if ($image['size'] <= 0) {
        return "the image not found";
    }
    $allowed_ex = ['png', 'jpg', 'webp', 'jpeg'];
    $ext = pathinfo($image['name'], PATHINFO_EXTENSION);

    if (!in_array($ext, $allowed_ex)) {
        return "errror extension not allowed";
    }

    $allowed_size = 2 * 1024 * 1024;

    if ($image['size'] > $allowed_size) {
        return "allowed image size less than or equal 2 Mb";
    }

}



function validationCreate($name, $price, $image)
{
    $inputs = [
        "name" => trim($name),
        "price" => $price,
        "image" => $image,
    ];

    foreach ($inputs as $input => $value) {
        if ($error = validateRequire($input, $value)) {
            return $error;
        }
    }


    if ($error = validateMinString($name)) {
        return $error;
    }
    if ($error = validatePrice($price)) {
        return $error;
    }
    if ($error = validateImage($image)) {
        return $error;
    }


    return null;

}

function validatePhone($phone)
{
    
    $len = strlen($phone);
    if ($len < 7 || $len > 15) {
        return "Phone must have between 7 and 15 digits after +";
    }
    return null;
}


function validationCheckout($name, $email, $address, $phone, $notes)
{
    $inputs = [
        "name" => trim($name),
        "email" => trim($email),
        "address" => trim($address),
        "phone" => $phone,
        "notes" => trim($notes),
    ];

    foreach ($inputs as $input => $value) {
        if ($error = validateRequire($input, $value)) {
            return $error;
        }
    }


    if ($error = validateMinString($name)) {
        return $error;
    }
    if ($error = validateEmail($email)) {
        return $error;
    }

    if ($error = validateMessage($address)) {
        return $error;
    }
    if ($error = validatePhone($phone)) {
        return $error;
    }
    if ($error = validateMessage($notes)) {
        return $error;
    }



    return null;

}

function validationAddToCart($name, $price, $image)
{
    $inputs = [
        "name" => trim($name),
        "price" => $price,
        "image" => $image,
    ];

    foreach ($inputs as $input => $value) {
        if ($error = validateRequire($input, $value)) {
            return $error;
        }
    }
    return null;
}



