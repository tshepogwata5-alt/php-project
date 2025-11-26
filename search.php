<?php
include('data/products.php'); // load product data

$query = isset($_GET['q']) ? strtolower($_GET['q']) : '';

$results = [];

if($query != ''){
    foreach($products as $category => $items){
        foreach($items as $product){
            if(strpos(strtolower($product['name']), $query) !== false){
                $results[] = $product;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Search Results</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
    <h2>Search Results for "<?php echo htmlspecialchars($query); ?>"</h2>
    <div class="row">
        <?php if(!empty($results)): ?>
            <?php foreach($results as $product): ?>
                <div class="col-md-4 mb-4">
                    <div class="card product-card">
                        <img src="<?php echo $product['image']; ?>" class="card-img-top" alt="<?php echo $product['name']; ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $product['name']; ?></h5>
                            <p class="card-text">R<?php echo number_format($product['price'],2); ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No products found.</p>
        <?php endif; ?>
    </div>
    <a href="index.php" class="btn btn-primary mt-3">Back to Home</a>
</div>
</body>
</html>
