<?php
function setMessage($type, $message)
{
    $_SESSION['message'] = [
        "type" => $type,
        "message" => $message,
    ];
}
;

function showMessage()
{
    if (isset($_SESSION['message'])) {
        $type = $_SESSION['message']['type'];
        $message = $_SESSION['message']['message'];
        echo "<div class='alert alert-$type'>$message</div>";
        unset($_SESSION["message"]);
    }

}

function registerUser($name, $email, $phone, $password)
{
    $conn = $GLOBALS['conn'];
    $hashPassword = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO users(`name`,`email`,`phone`,`password`) VALUES('$name','$email','$phone','$hashPassword')";
    $res = mysqli_query($conn, $sql);
    if ($res) {
        $_SESSION['user'] = [
            "name" => $name,
            "email" => $email,
            
        ];
        return true;
    } else {
        return false;
    }
}



function loginUser($email, $password)
{
    $conn = $GLOBALS['conn'];
    $sql="SELECT * FROM users WHERE email = '$email'";
    $res = mysqli_query($conn, $sql);
    if(mysqli_num_rows($res) ===0){
        return false ;
    }
    $user = mysqli_fetch_assoc($res);
    if(!password_verify($password,$user['password'])){
        return false;

    }
    $_SESSION['user'] = [
            "name" => $user['name'],
            "email" => $email,];
    return true;
}
function contactUser($name, $email, $message)
{
    $contactJsonFile = realpath(__DIR__ . "/../data/contact.json");

    $contacts = file_exists($contactJsonFile) ? json_decode(file_get_contents($contactJsonFile), true) : [];


    $newContact = [
        "name" => $name,
        "email" => $email,
        "message" => $message,
    ];

    $contacts[] = $newContact;

    file_put_contents($contactJsonFile, json_encode($contacts, JSON_PRETTY_PRINT));
    $_SESSION['contacts'] = [
        "name" => $name,
        "email" => $email,
        "message" => $message
    ];
    return true;
}

function addProduct($name, $price, $imageUrl)
{
    $productsFile = __DIR__ . '/../data/products.json';

    $products = file_exists($productsFile)
        ? json_decode(file_get_contents($productsFile), true)
        : [];



    if (empty($products)) {
        $newId = 1;
    } else {
        $newId = max(array_column($products, 'id')) + 1;
    }


    $newProduct = [
        'id' => $newId,
        'name' => $name,
        'price' => $price,
        'image' => $imageUrl,
        'created_at' => date('c'),
    ];

    $products[] = $newProduct;

    file_put_contents($productsFile, json_encode($products, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    return true;
}

function processCheckout($name, $email, $address, $phone, $notes)
{
    $ordersJsonFile = realpath(__DIR__ . "/../data/orders.json");

    $orders = file_exists($ordersJsonFile) ? json_decode(file_get_contents($ordersJsonFile), true) : [];

    $cart = $_SESSION['cart'] ?? [];
    $totalPrice = 0.0;
    foreach ($cart as $item) {
        $price = (float) ($item['price'] ?? 0);
        $quantity = max(1, (int) ($item['quantity'] ?? 1));
        $totalPrice += $price * $quantity;
    }
    $newOrder = [
        "name" => $name,
        "email" => $email,
        "address" => $address,
        "phone" => $phone,
        "notes" => $notes,
        "tatal_price" => $totalPrice,
    ];

    $orders[] = $newOrder;

    file_put_contents($ordersJsonFile, json_encode($orders, JSON_PRETTY_PRINT));
    $_SESSION['orders'] = [
        "name" => $name,
        "email" => $email,
        "address" => $address,
        "phone" => $phone,
        "notes" => $notes,
        "tatal_price" => $totalPrice
    ];
    return true;
}


function ensureDataFile($file)
{
    $path = __DIR__ . '/../data/' . $file;
    $dir = dirname($path);
    if (!is_dir($dir))
        mkdir($dir, 0755, true);
    if (!file_exists($path))
        file_put_contents($path, json_encode([], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    return $path;
}

function getProducts()
{
    $productsFile = __DIR__ . '/../data/products.json';
    if (!file_exists($productsFile)) {
        return [];
    }

    $products = json_decode(file_get_contents($productsFile), true);
    if (!is_array($products)) {
        return [];
    }

    return $products;
}
function addToCart($id, $name, $price, $image, $quantity)
{
    session_start();


    $_SESSION['cart'] = $_SESSION['cart'] ?? [];

    $cartFile = ensureDataFile('cart.json');
    $cart = file_exists($cartFile)
        ? json_decode(file_get_contents($cartFile), true)
        : [];

    if (empty($id)) {
        if (empty($cart)) {
            $id = 1;
        } else {
            $id = max(array_column($cart, 'id')) + 1;
        }
    }

    foreach ($_SESSION['cart'] as &$item) {
        if (($item['id'] ?? '') == $id) {
            $item['quantity'] = ($item['quantity'] ?? 1) + $quantity;
            $item['price'] = (float) $price;
            $item['name'] = $name;
            $item['image'] = $image;

            unset($item);
            file_put_contents($cartFile, json_encode($_SESSION['cart'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            return true;
        }
    }
    unset($item);

    $newItem = [
        'id' => $id,
        'name' => $name,
        'price' => (float) $price,
        'image' => $image,
        'quantity' => max(1, (int) $quantity),
    ];

    $_SESSION['cart'][] = $newItem;
    $cart[] = $newItem;

    file_put_contents($cartFile, json_encode($cart, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

    return true;
}






function removeFromCart($id)
{
    session_start();

    if (!isset($_SESSION['cart'])) {
        return false;
    }

    foreach ($_SESSION['cart'] as $index => $item) {
        if (($item['id'] ?? '') == $id) {
            unset($_SESSION['cart'][$index]);
            $_SESSION['cart'] = array_values($_SESSION['cart']);
            $cartFile = ensureDataFile('cart.json');
            file_put_contents($cartFile, json_encode($_SESSION['cart'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            return true;
        }
    }

    return false;
}







