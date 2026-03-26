<?php include 'includes/header.php'; ?>
<?php
if(isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if($result->num_rows > 0) {
        $product = $result->fetch_assoc();
    } else {
        echo "<div class='container' style='padding: 4rem 1.5rem; text-align:center;'><h2>Product not found</h2></div>";
        include 'includes/footer.php';
        exit;
    }
} else {
    header("Location: products.php");
    exit;
}
?>

<div class="container" style="padding: 2rem 1.5rem; min-height: 70vh;">
    <a href="products.php" class="btn btn-secondary" style="margin-bottom: 2rem;"><i class="fas fa-arrow-left"></i> Back to Products</a>
    
    <div class="product-details animate-fade-in">
        <div class="product-details-image">
            <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
        </div>
        <div class="product-details-info">
            <h1 class="product-details-title"><?php echo htmlspecialchars($product['name']); ?></h1>
            <div class="product-details-price">$<?php echo number_format($product['price'], 2); ?></div>
            <p class="product-details-description">
                <?php echo nl2br(htmlspecialchars($product['description'])); ?>
            </p>
            
            <form action="cart.php" method="POST">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                
                <div class="quantity-control">
                    <label for="quantity" style="font-weight: 500;">Quantity:</label>
                    <input type="number" id="quantity" name="quantity" value="1" min="1" class="quantity-input">
                </div>
                
                <button type="submit" class="btn btn-primary btn-lg" style="width: 100%; padding: 1rem;"><i class="fas fa-cart-plus"></i> Add to Cart</button>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
