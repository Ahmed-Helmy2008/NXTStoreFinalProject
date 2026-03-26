<?php include 'includes/header.php'; ?>

<section class="hero animate-fade-in">
    <div class="container">
        <h1>Elevate Your Living Space</h1>
        <p>Discover our curated collection of modern, minimalist furniture designed for everyday comfort and exquisite style.</p>
        <div style="display: flex; gap: 1rem; justify-content: center; margin-top: 2rem;">
            <a href="products.php" class="btn btn-primary" style="padding: 1rem 2rem; font-size: 1.125rem;">Shop Collection <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<section class="container" style="padding: 4rem 1.5rem;">
    <h2 class="title animate-fade-in">Featured Highlights</h2>
    <div class="product-grid">
        <?php
        $result = $conn->query("SELECT * FROM products LIMIT 4");
        if($result && $result->num_rows > 0):
            while($row = $result->fetch_assoc()):
        ?>
        <div class="product-card animate-fade-in">
            <a href="product.php?id=<?php echo $row['id']; ?>" style="display: block;">
                <img src="<?php echo htmlspecialchars($row['image_url']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" class="product-image">
            </a>
            <div class="product-info">
                <a href="product.php?id=<?php echo $row['id']; ?>">
                    <h3 class="product-title"><?php echo htmlspecialchars($row['name']); ?></h3>
                </a>
                <div class="product-price">$<?php echo number_format($row['price'], 2); ?></div>
                <div style="display: flex; gap: 0.5rem; margin-top: auto;">
                    <a href="product.php?id=<?php echo $row['id']; ?>" class="btn btn-secondary" style="flex: 1;">Details</a>
                    <form action="cart.php" method="POST" style="flex: 1; display:flex;">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="btn btn-primary" style="width: 100%;height: 100%; border-radius: var(--radius);"><i class="fas fa-plus"></i></button>
                    </form>
                </div>
            </div>
        </div>
        <?php 
            endwhile;
        else:
            echo "<div class='alert alert-error' style='grid-column: 1/-1;'>No products found. Please ensure the database is set up.</div>";
        endif;
        ?>
    </div>
    <div style="text-align: center; margin-top: 2rem;">
        <a href="products.php" class="btn btn-primary">View All Products</a>
    </div>
</section>

<section style="background-color: var(--surface); padding: 5rem 0;">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 3rem; text-align: center;">
            <div class="animate-fade-in">
                <i class="fas fa-truck" style="font-size: 3rem; color: var(--primary); margin-bottom: 1.5rem;"></i>
                <h3>Free Shipping</h3>
                <p style="color: var(--text-muted); margin-top: 0.5rem;">On all orders over $500. Fast and reliable delivery to your door step.</p>
            </div>
            <div class="animate-fade-in" style="animation-delay: 0.2s;">
                <i class="fas fa-shield-alt" style="font-size: 3rem; color: var(--primary); margin-bottom: 1.5rem;"></i>
                <h3>Secure Payment</h3>
                <p style="color: var(--text-muted); margin-top: 0.5rem;">Your payment information is processed securely with latest encryption.</p>
            </div>
            <div class="animate-fade-in" style="animation-delay: 0.4s;">
                <i class="fas fa-undo" style="font-size: 3rem; color: var(--primary); margin-bottom: 1.5rem;"></i>
                <h3>30 Days Return</h3>
                <p style="color: var(--text-muted); margin-top: 0.5rem;">Not satisfied? Return it within 30 days for a full refund guaranteed.</p>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
