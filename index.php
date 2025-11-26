<?php include('includes/header.php'); ?>
<?php include('data/products.php'); ?>

<!-- Hero Slider -->
<div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
        <div class="carousel-item active"><img src="hero.jpg" class="d-block w-100" alt="Hero 1"></div>
        <div class="carousel-item"><img src="hero 2.jpg" class="d-block w-100" alt="Hero 2"></div>
    </div>
</div>

<!-- Latest Arrivals -->
<section class="container my-5">
    <h2 class="text-center mb-4">Latest Arrivals</h2>
    <div class="row">
        <?php foreach($products as $category => $items): ?>
            <!-- Category Section -->
            <h2 id="<?php echo strtolower($category); ?>" class="mb-4"><?php echo $category; ?></h2>
            <div class="row">
                <?php foreach($items as $product): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card product-card">
                            <img src="<?php echo $product['image']; ?>" class="card-img-top" alt="<?php echo $product['name']; ?>">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $product['name']; ?></h5>
                                <p class="card-text">R<?php echo number_format($product['price'],2); ?></p>

                                <!-- Add to Cart Form -->
                                <form method="POST" action="cart.php">
                                    <input type="hidden" name="product_name" value="<?php echo $product['name']; ?>">
                                    <input type="hidden" name="price" value="<?php echo $product['price']; ?>">

                                    <!-- Size selector -->
                                    <select name="size" class="form-select form-select-sm w-50 mb-2">
                                        <?php foreach($product['sizes'] as $size) echo "<option>$size</option>"; ?>
                                    </select>

                                    <!-- Color selector -->
                                    <select name="color" class="form-select form-select-sm w-50 mb-2">
                                        <?php foreach($product['colors'] as $color) echo "<option>$color</option>"; ?>
                                    </select>

                                    <button type="submit" name="add_to_cart" class="btn btn-primary w-100">Add to Cart</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Video Ad -->
<section class="container my-5 text-center">
    <video controls width="80%">
        <source src="add.mp4" type="video/mp4">
        Your browser does not support the video tag.
    </video>
</section>

<?php include('includes/footer.php'); ?>
