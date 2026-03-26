<?php include 'includes/header.php'; ?>

<div class="container" style="padding: 2rem 1.5rem; min-height: 70vh;">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; margin-bottom: 2rem;">
        <h1 class="title" style="margin: 0;">Our Collection</h1>
        
        <form method="GET" action="products.php" id="search-form" style="display: flex; gap: 0.5rem; margin-top: 1rem;">
            <div style="position: relative; display: flex; align-items: center;">
                <input type="text" id="search-input" name="search" placeholder="Search products..." class="form-control" style="width: 280px; padding-right: 40px;" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                <button type="button" id="voice-search-btn" style="position: absolute; right: 10px; background: none; border: none; color: var(--text-muted); cursor: pointer; transition: color 0.3s; font-size: 1.1rem;" title="Search by Voice">
                    <i class="fas fa-microphone"></i>
                </button>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
            <?php if(isset($_GET['search']) && !empty($_GET['search'])): ?>
                <a href="products.php" class="btn btn-secondary">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="product-grid">
        <?php
        $search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
        $query = "SELECT * FROM products";
        if (!empty($search)) {
            $query .= " WHERE name LIKE '%$search%' OR description LIKE '%$search%'";
        }
        $result = $conn->query($query);
        
        $offers_res = $conn->query("SELECT * FROM discounts WHERE status = 'active' AND (start_date IS NULL OR start_date <= NOW()) AND (end_date IS NULL OR end_date >= NOW()) AND (usage_limit IS NULL OR used_count < usage_limit)");
        $product_offers = [];
        $category_offers = [];
        $flash_sales = [];
        while($off = $offers_res->fetch_assoc()){
            if($off['target_type'] == 'product') $product_offers[] = $off;
            if($off['target_type'] == 'category') $category_offers[] = $off;
            if($off['is_flash_sale']) $flash_sales[] = $off;
        }
        
        if($result && $result->num_rows > 0):
            while($row = $result->fetch_assoc()):
                $original_price = $row['price'];
                $best_discount = 0;
                $is_flash = false;
                
                foreach($product_offers as $po) {
                    if($po['target_id'] == $row['id']) {
                        $d = $po['type'] == 'percentage' ? ($original_price * ($po['value']/100)) : $po['value'];
                        if($d > $best_discount) {
                            $best_discount = $d;
                            if($po['is_flash_sale']) $is_flash = true;
                        }
                    }
                }
                foreach($category_offers as $co) {
                    if(isset($row['category']) && $co['target_id'] == $row['category']) {
                        $d = $co['type'] == 'percentage' ? ($original_price * ($co['value']/100)) : $co['value'];
                        if($d > $best_discount) {
                            $best_discount = $d;
                            if($co['is_flash_sale']) $is_flash = true;
                        }
                    }
                }
                
                $final_price = max(0, $original_price - $best_discount);
        ?>
        <div class="product-card animate-fade-in" style="position: relative;">
            <?php if($is_flash): ?>
                <div style="position: absolute; top: 10px; right: 10px; background: var(--error); color: white; padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.8rem; font-weight: bold; z-index: 5; box-shadow: 0 4px 10px rgba(239,68,68,0.4); animation: pulseMicrophone 2s infinite;">
                    <i class="fas fa-bolt"></i> FLASH SALE
                </div>
            <?php elseif($best_discount > 0): ?>
                <div style="position: absolute; top: 10px; right: 10px; background: var(--success); color: white; padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.8rem; font-weight: bold; z-index: 5;">
                    Save $<?php echo number_format($best_discount, 2); ?>
                </div>
            <?php endif; ?>
            
            <a href="product.php?id=<?php echo $row['id']; ?>" style="display: block; overflow: hidden;">
                <img src="<?php echo htmlspecialchars($row['image_url']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" class="product-image" style="transition: var(--transition);">
            </a>
            <div class="product-info">
                <a href="product.php?id=<?php echo $row['id']; ?>">
                    <h3 class="product-title"><?php echo htmlspecialchars($row['name']); ?></h3>
                </a>
                
                <div class="product-price">
                    <?php if($best_discount > 0): ?>
                        <span style="text-decoration: line-through; color: var(--text-muted); font-size: 1rem; margin-right: 0.5rem;">$<?php echo number_format($original_price, 2); ?></span>
                        <span style="color: var(--error);">$<?php echo number_format($final_price, 2); ?></span>
                    <?php else: ?>
                        $<?php echo number_format($original_price, 2); ?>
                    <?php endif; ?>
                </div>
                
                <form action="cart.php" method="POST" style="margin-top: auto;">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="btn btn-primary" style="width: 100%;"><i class="fas fa-cart-plus"></i> Add to Cart</button>
                </form>
            </div>
        </div>
        <?php 
            endwhile;
        else:
            echo "<div style='grid-column: 1/-1; text-align: center; padding: 4rem 0;'>
                    <i class='fas fa-box-open' style='font-size: 4rem; color: var(--border); margin-bottom: 1rem;'></i>
                    <p style='color: var(--text-muted); font-size: 1.25rem;'>No products found.</p>
                  </div>";
        endif;
        ?>
    </div>
</div>

<style>
.product-card:hover .product-image {
    transform: scale(1.05);
}
</style>

<?php include 'includes/footer.php'; ?>
