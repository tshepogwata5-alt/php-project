<?php
$order = $_GET['order'];
?>
<!DOCTYPE html>
<html>
<head>
<title>Payment Failed</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container text-center mt-5">
    <h2>❌ Payment Failed</h2>
    <p>Your payment for order <strong>#<?php echo $order; ?></strong> was not completed.</p>

    <a href="checkout.php" class="btn btn-warning mt-3">Try Again</a>
    <a href="index.php" class="btn btn-secondary mt-3">Return Home</a>
</div>

</body>
</html>
