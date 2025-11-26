<?php
session_start();
include('data/products.php');

// Handle Add to Cart
if(isset($_POST['add_to_cart'])){
    $product_name = $_POST['product_name'];
    $size = $_POST['size'];
    $color = $_POST['color'];
    $price = $_POST['price'];

    $item = [
        "name" => $product_name,
        "size" => $size,
        "color" => $color,
        "price" => $price,
        "quantity" => 1
    ];

    // Initialize cart if not set
    if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

    // Check if item already exists with same size & color
    $found = false;
    foreach($_SESSION['cart'] as &$cart_item){
        if($cart_item['name']==$product_name && $cart_item['size']==$size && $cart_item['color']==$color){
            $cart_item['quantity'] += 1;
            $found = true;
            break;
        }
    }
    if(!$found) $_SESSION['cart'][] = $item;

    header("Location: ".$_SERVER['HTTP_REFERER']);
    exit;
}

// Handle Remove from Cart
if(isset($_GET['remove'])){
    $index = $_GET['remove'];
    if(isset($_SESSION['cart'][$index])){
        unset($_SESSION['cart'][$index]);
        $_SESSION['cart'] = array_values($_SESSION['cart']); // Reindex
    }
    header("Location: cart.php");
    exit;
}

$total = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Shopping Cart</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
    <h2>Your Cart</h2>
    <?php if(!empty($_SESSION['cart'])): ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Product</th>
                <th>Size</th>
                <th>Color</th>
                <th>Price (R)</th>
                <th>Quantity</th>
                <th>Total (R)</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($_SESSION['cart'] as $index => $item): 
                $item_total = $item['price'] * $item['quantity'];
                $total += $item_total;
            ?>
            <tr>
                <td><?php echo $item['name']; ?></td>
                <td><?php echo $item['size']; ?></td>
                <td><?php echo $item['color']; ?></td>
                <td><?php echo number_format($item['price'],2); ?></td>
                <td><?php echo $item['quantity']; ?></td>
                <td><?php echo number_format($item_total,2); ?></td>
                <td><a href="cart.php?remove=<?php echo $index; ?>" class="btn btn-danger btn-sm">Remove</a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- TOTAL + CHECKOUT BUTTON ADDED HERE -->
    <div class="d-flex justify-content-between align-items-center mt-4">
        <h4>Total: R<?php echo number_format($total,2); ?></h4>

        <!-- PROCEED TO CHECKOUT BUTTON -->
        <a href="checkout.php" class="btn btn-success btn-lg">
            Proceed to Checkout
        </a>
    </div>

    <a href="index.php" class="btn btn-primary mt-3">Continue Shopping</a>

    <?php else: ?>
        
        <p>Your cart is empty.</p>
        <a href="index.php" class="btn btn-primary">Shop Now</a>

    <?php endif; ?>
</div>
</body>
</html>
