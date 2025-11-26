<?php
$order = $_GET['order'];
$total = $_GET['total'];
?>
<!DOCTYPE html>
<html>
<head>
<title>Secure Payment</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container text-center mt-5">
    <h2>Secure Online Payment</h2>
    <p>Order #: <strong><?php echo $order; ?></strong></p>
    <p>Total Amount: <strong>R<?php echo number_format($total,2); ?></strong></p>

    <div class="card p-4 mt-4">
        <h4>Enter Card Details</h4>
        <p>(This is a demo screen. In production, connect PayFast/Yoco/Paystack.)</p>

        <a href="payment_success.php?order=<?php echo $order; ?>&total=<?php echo $total; ?>&type=online"
           class="btn btn-success btn-lg w-100 mt-3">
            Pay Now
        </a>

        <a href="payment_failed.php?order=<?php echo $order; ?>"
           class="btn btn-danger w-100 mt-3">
           Cancel Payment
        </a>
    </div>
</div>

</body>
</html>
