<?php
session_start();
?>
<?php
$order_number = $_GET['order'] ?? '';
$total_paid = $_GET['total'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Order Success</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5 text-center">
    <h2>Thank you for your order!</h2>
    <p>Order Number: <strong>#<?php echo $order_number; ?></strong></p>
    <p>Total Paid: <strong>R<?php echo number_format($total_paid,2); ?></strong></p>
    <a href="index.php" class="btn btn-primary mt-3">Continue Shopping</a>
</div>
</body>
</html>
