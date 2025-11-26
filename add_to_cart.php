<?php
session_start();

if(isset($_POST['add_to_cart'])){

    $name = $_POST['product_name'];
    $price = $_POST['price'];
    $size = $_POST['size'];
    $color = $_POST['color'];

    if(!isset($_SESSION['cart'])){
        $_SESSION['cart'] = [];
    }

    $_SESSION['cart'][] = [
        'name' => $name,
        'price' => $price,
        'size' => $size,
        'color' => $color
    ];

    header("Location: cart.php");
    exit;
}
?>
