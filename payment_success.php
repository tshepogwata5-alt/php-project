<?php
$order = $_GET['order'];
$total = $_GET['total'];
$type  = $_GET['type'];
?>
<!DOCTYPE html>
<html>
<head>
<title>Payment Successful</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container text-center mt-5">
    <h2>🎉 Payment Successful!</h2>

    <p>Your order number is <strong>#<?php echo $order; ?></strong></p>
    <p>Amount Paid: <strong>R<?php echo number_format($total,2); ?></strong></p>

    <?php if($type === "eft"): ?>
        <p>Your payment will reflect in 1–2 days.</p>
    <?php endif; ?>

    <a href="index.php" class="btn btn-primary mt-4">Return to Store</a>
</div>

</body>
</html>
