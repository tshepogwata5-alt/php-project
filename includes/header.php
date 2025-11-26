<?php
session_start(); // Required for accessing $_SESSION['cart']
?>
<?php
// includes/header.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Phanda.Preneur</title>
<link rel="stylesheet" href="css/style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="js/script.js"></script>
</head>
<body>

<!-- Top Slider -->
<div class="top-slider bg-dark text-white text-center py-2">
    <div id="topCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">Free delivery on orders over R1200</div>
            <div class="carousel-item">Visit us @ 2990a, Mandoza Street, Meadowlands Zone 10</div>
        </div>
    </div>
</div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container">
        <!-- Sidebar toggle for small devices -->
        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Logo -->
        <a class="navbar-brand mx-auto" href="index.php">
            <img src="logo.png" alt="" height="50">
        </a>

        <!-- Search & Cart icons for small screens -->
            <div class="d-lg-none position-relative">
    <!-- Mobile search icon -->
    <i class="bi bi-search fs-4 me-3" id="mobileSearchIcon" style="cursor:pointer;"></i><!-- Search form (hidden by default) -->
<form id="mobileSearchForm" class="d-none position-absolute top-100 start-0 w-100 bg-light p-2" method="GET" action="search.php">
    <input type="text" name="q" class="form-control" placeholder="Search products..." required>
</form>


            <?php $cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>
<i class="bi bi-cart fs-4 position-relative" id="mobileCartIcon" onclick="window.location.href='cart.php'" style="cursor:pointer;">
    <?php if($cart_count>0): ?>
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
            <?php echo $cart_count; ?>
        </span>
    <?php endif; ?>
</i>
        </div>
    </div>
</nav>

<!-- Sidebar for small devices -->
<?php
include('data/products.php'); // make sure $products is available
?>
<div class="offcanvas offcanvas-start" tabindex="-1" id="sidebar">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">Menu</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <ul class="list-unstyled">
            <li><a href="#">SHOP NOW</a>
                <ul>
                    <?php foreach($products as $category => $items): ?>
                        <li><a href="#<?php echo strtolower($category); ?>"><?php echo $category; ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </li>
            <li><a href="#">ABOUT PHANDA.PRENEUR</a></li>
            <li><a href="#">SEARCH</a></li>
            <li><a href="#">WHERE TO FIND US</a></li>
        </ul>
    </div>
</div>
                                                                                                                                          
