<?php
session_start();
include("data/products.php");


// ---------------------------------------------------
// HANDLE ADD TO CART (EVEN IF USER IS ON CHECKOUT PAGE)
// ---------------------------------------------------
if(isset($_POST['add_to_cart'])){

    $name  = $_POST['product_name'];
    $price = $_POST['price'];
    $size  = $_POST['size'];
    $color = $_POST['color'];

    if(!isset($_SESSION['cart'])){
        $_SESSION['cart'] = [];
    }

    $_SESSION['cart'][] = [
        'name'  => $name,
        'price' => $price,
        'size'  => $size,
        'color' => $color,
        'quantity' => 1
    ];

    header("Location: checkout.php");
    exit;
}


// ---------------------------------------------------
// REDIRECT IF CART EMPTY
// ---------------------------------------------------
if(empty($_SESSION['cart'])){
    header("Location: index.php");
    exit;
}


// ---------------------------------------------------
// CALCULATE TOTAL
// ---------------------------------------------------
$total = 0;
foreach($_SESSION['cart'] as $item){
    $qty = isset($item['quantity']) ? $item['quantity'] : 1;
    $total += $item['price'] * $qty;
}


// ---------------------------------------------------
// HANDLE ORDER SUBMISSION
// ---------------------------------------------------
if (isset($_POST['place_order'])) {

    $name    = $_POST['name'];
    $email   = $_POST['email'];
    $address = $_POST['address'];
    $payment = $_POST['payment'];

    $order_no = rand(100000, 999999);

    // Save order data
    $orderData = [
        "order_no" => $order_no,
        "name"     => $name,
        "email"    => $email,
        "address"  => $address,
        "payment"  => $payment,
        "cart"     => $_SESSION['cart'],
        "total"    => $total
    ];

    if(!is_dir("orders")) mkdir("orders");
    file_put_contents("orders/$order_no.json", json_encode($orderData, JSON_PRETTY_PRINT));

    // Cash on Delivery
    if($payment === "cod"){
        unset($_SESSION['cart']);
        header("Location: success.php?order=$order_no&total=$total");
        exit;
    }

    // EFT
    if($payment === "eft"){
        unset($_SESSION['cart']);
        header("Location: payment_success.php?order=$order_no&total=$total&type=eft");
        exit;
    }

    // Online Payment
    if($payment === "online"){
        header("Location: payment.php?order=$order_no&total=$total");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2>Checkout</h2>
    <p class="text-muted">Review your order and complete your purchase.</p>

    <div class="row mt-4">

        <!-- LEFT SIDE - CUSTOMER FORM -->
        <div class="col-md-7">

            <form method="POST">

                <h4 class="mb-3">Customer Information</h4>

                <div class="mb-3">
                    <label><strong>Full Name</strong></label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label><strong>Email</strong></label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label><strong>Delivery Address</strong></label>
                    <textarea name="address" class="form-control" required></textarea>
                </div>

                <hr>

                <h4 class="mb-3">Payment Method</h4>

                <div class="mb-3">
                    <select name="payment" id="paymentMethod" class="form-select" required>
                        <option value="cod">Cash on Delivery</option>
                        <option value="eft">EFT / Bank Transfer</option>
                        <option value="online">Pay Online (Card Payment)</option>
                    </select>
                </div>

                <!-- EFT DETAILS -->
                <div id="eftBox" class="p-3 border bg-light rounded mb-3" style="display:none;">
                    <h5><strong>Banking Details</strong></h5>
                    <p><strong>Bank:</strong> FNB</p>
                    <p><strong>Account Number:</strong> 12345678901</p>
                    <p><strong>Account Type:</strong> Cheque</p>
                    <p><strong>Reference:</strong> Your Order Number</p>
                </div>

                <button type="submit" name="place_order" class="btn btn-success btn-lg w-100">
                    Place Order
                </button>

            </form>

        </div>


        <!-- RIGHT SIDE - ORDER SUMMARY -->
        <div class="col-md-5">

            <div class="card p-3">
                <h4>Order Summary</h4>
                <hr>

                <?php foreach($_SESSION['cart'] as $item): ?>
                    <div class="d-flex justify-content-between mb-2">
                        <div>
                            <strong><?php echo $item['name']; ?></strong><br>
                            Size: <?php echo $item['size']; ?> |
                            Color: <?php echo $item['color']; ?> |
                            Qty: <?php echo $item['quantity']; ?>
                        </div>
                        <div>
                            R<?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                        </div>
                    </div>
                <?php endforeach; ?>

                <hr>
                <h4>Total: <strong>R<?php echo number_format($total,2); ?></strong></h4>
            </div>

        </div>

    </div>

</div>

<script>
document.getElementById("paymentMethod").addEventListener("change", function(){
    if(this.value === "eft"){
        document.getElementById("eftBox").style.display = "block";
    } else {
        document.getElementById("eftBox").style.display = "none";
    }
});
</script>

</body>
</html>
