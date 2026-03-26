<?php 
require_once 'includes/db.php';

$message = '';
$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    if(isset($_POST['action'])) {
        $action = $_POST['action'];
        $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
        
        if($action === 'add' && $product_id > 0) {
            $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
            if(isset($_SESSION['cart'][$product_id])) {
                $_SESSION['cart'][$product_id] += $quantity;
            } else {
                $_SESSION['cart'][$product_id] = $quantity;
            }
            $message = "Product added to your cart successfully.";
        }
        elseif($action === 'update' && isset($_POST['quantities'])) {
            foreach($_POST['quantities'] as $id => $qty) {
                if((int)$qty > 0) {
                    $_SESSION['cart'][$id] = (int)$qty;
                }
            }
            $message = "Cart quantities updated.";
        }
        elseif($action === 'remove' && $product_id > 0) {
            if(isset($_SESSION['cart'][$product_id])) {
                unset($_SESSION['cart'][$product_id]);
                $message = "Item successfully removed from cart.";
            }
        }
    }
    
    if(isset($_POST['apply_promo'])) {
        $code = $conn->real_escape_string(trim($_POST['promo_code']));
        $code_check = $conn->query("SELECT * FROM discounts WHERE code = '$code' AND status = 'active' AND target_type = 'cart' AND (start_date IS NULL OR start_date <= NOW()) AND (end_date IS NULL OR end_date >= NOW()) AND (usage_limit IS NULL OR used_count < usage_limit)");
        if($code_check->num_rows > 0) {
            $_SESSION['promo_code'] = $code;
            $message = "Promo code applied successfully!";
        } else {
            $error = "Invalid or expired promo code.";
        }
    }
    
    if(isset($_POST['remove_promo'])){
        unset($_SESSION['promo_code']);
        $message = "Promo code removed.";
    }
}
include 'includes/header.php'; 

$offers_res = $conn->query("SELECT * FROM discounts WHERE status = 'active' AND (start_date IS NULL OR start_date <= NOW()) AND (end_date IS NULL OR end_date >= NOW()) AND (usage_limit IS NULL OR used_count < usage_limit)");
$all_offers = [];
while($off = $offers_res->fetch_assoc()){
    $all_offers[] = $off;
}

$product_offers = array_filter($all_offers, fn($o) => $o['target_type'] == 'product');
$category_offers = array_filter($all_offers, fn($o) => $o['target_type'] == 'category');
$cart_offers = array_filter($all_offers, fn($o) => $o['target_type'] == 'cart' && empty($o['code'])); 

if(isset($_SESSION['promo_code'])){
    $code_str = $_SESSION['promo_code'];
    $promo_search = array_filter($all_offers, fn($o) => $o['code'] === $code_str);
    if(!empty($promo_search)){
        $cart_offers[] = reset($promo_search);
    } else {
        unset($_SESSION['promo_code']); 
    }
}
?>

<div class="container animate-fade-in" style="padding: 2rem 1.5rem; min-height: 70vh;">
    <h1 class="title" style="text-align: left; margin-bottom: 2rem;"><i class="fas fa-shopping-cart"></i> Your Shopping Cart</h1>
    
    <?php if($message): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $message; ?></div>
    <?php endif; ?>
    <?php if($error): ?>
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
    <?php endif; ?>

    <?php if(empty($_SESSION['cart'])): ?>
        <div style="text-align: center; padding: 5rem 0; background: var(--surface); border-radius: var(--radius); box-shadow: var(--shadow-md);">
            <i class="fas fa-shopping-basket" style="font-size: 5rem; color: var(--border); margin-bottom: 1.5rem;"></i>
            <h2 style="font-size: 2rem; color: var(--secondary);">Your cart is empty</h2>
            <p style="color: var(--text-muted); margin-top: 1rem; font-size: 1.125rem;">Looks like you haven't added any elegant pieces yet.</p>
            <a href="products.php" class="btn btn-primary" style="margin-top: 2rem; padding: 1rem 2rem; font-size: 1.125rem;">Start Shopping</a>
        </div>
    <?php else: ?>
        <form action="cart.php" method="POST" id="cart-form">
            <input type="hidden" name="action" value="update">
            <div class="cart-table-wrapper">
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Product Details</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                            <th>Remove</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $subtotal = 0;
                        $total_savings = 0;
                        $ids = implode(',', array_keys($_SESSION['cart']));
                        $result = $conn->query("SELECT * FROM products WHERE id IN ($ids)");
                        while($row = $result->fetch_assoc()):
                            $qty = $_SESSION['cart'][$row['id']];
                            $original_price = $row['price'];
                            $final_price = $original_price;
                            $savings = 0;
                            $best_discount = 0;
                            foreach($product_offers as $po) {
                                if($po['target_id'] == $row['id']) {
                                    $d = $po['type'] == 'percentage' ? ($original_price * ($po['value']/100)) : $po['value'];
                                    if($d > $best_discount) $best_discount = $d;
                                }
                            }
                            foreach($category_offers as $co) {
                                if(isset($row['category']) && $co['target_id'] == $row['category']) {
                                    $d = $co['type'] == 'percentage' ? ($original_price * ($co['value']/100)) : $co['value'];
                                    if($d > $best_discount) $best_discount = $d;
                                }
                            }
                            
                            if($best_discount > 0) {
                                $final_price = max(0, $original_price - $best_discount);
                                $savings = $best_discount;
                            }
                            
                            $item_total = $final_price * $qty;
                            $subtotal += $item_total;
                            $total_savings += ($savings * $qty);
                        ?>
                        <tr>
                            <td>
                                <div class="cart-item-info">
                                    <img src="<?php echo htmlspecialchars($row['image_url']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" class="cart-item-img">
                                    <div>
                                        <a href="product.php?id=<?php echo $row['id']; ?>" style="font-weight: 600; font-size: 1.125rem; display:block;"><?php echo htmlspecialchars($row['name']); ?></a>
                                        <?php if($savings > 0): ?>
                                            <span style="color:var(--success); font-size:0.85rem; font-weight:bold;"><i class="fas fa-tag"></i> Item Discount Applied!</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td style="font-size: 1.125rem;">
                                <?php if($savings > 0): ?>
                                    <span style="text-decoration: line-through; color: var(--text-muted); font-size: 0.9rem;">$<?php echo number_format($original_price, 2); ?></span><br>
                                    <strong style="color: var(--error);">$<?php echo number_format($final_price, 2); ?></strong>
                                <?php else: ?>
                                    $<?php echo number_format($original_price, 2); ?>
                                <?php endif; ?>
                            </td>
                            <td>
                                <input type="number" name="quantities[<?php echo $row['id']; ?>]" value="<?php echo $qty; ?>" min="1" class="form-control cart-qty-input" style="width: 80px;" onchange="this.form.submit()">
                            </td>
                            <td style="font-size: 1.125rem;"><strong>$<?php echo number_format($item_total, 2); ?></strong></td>
                            <td>
                                <button type="button" class="btn btn-danger" onclick="document.getElementById('remove-form-<?php echo $row['id']; ?>').submit();" title="Remove Item"><i class="fas fa-trash-alt"></i></button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 3rem;">
                <a href="products.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Continue Shopping</a>
            </div>
        </form>

        <?php 
        $result->data_seek(0);
        while($row = $result->fetch_assoc()):
        ?>
        <form id="remove-form-<?php echo $row['id']; ?>" action="cart.php" method="POST" style="display: none;">
            <input type="hidden" name="action" value="remove">
            <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
        </form>
        <?php endwhile; ?>
        
        <div style="display:flex; gap: 2rem; flex-wrap:wrap;">
            <div style="flex: 1; min-width: 300px;">
                <div class="cart-total-section" style="text-align: left; padding: 2rem;">
                    <h3 style="margin-bottom: 1rem;"><i class="fas fa-ticket-alt"></i> Apply Promo Code</h3>
                    <form method="POST" style="display:flex; gap:0.5rem;">
                        <input type="text" name="promo_code" class="form-control" placeholder="Enter code" value="<?php echo isset($_SESSION['promo_code']) ? htmlspecialchars($_SESSION['promo_code']) : ''; ?>" <?php echo isset($_SESSION['promo_code']) ? 'readonly' : ''; ?>>
                        <?php if(isset($_SESSION['promo_code'])): ?>
                            <button type="submit" name="remove_promo" class="btn btn-danger">Remove</button>
                        <?php else: ?>
                            <button type="submit" name="apply_promo" class="btn btn-primary">Apply</button>
                        <?php endif; ?>
                    </form>
                </div>
            </div>

            <?php 
            $best_cart_discount = 0;
            $applied_cart_offer = null;
            foreach($cart_offers as $co) {
                if($subtotal >= $co['min_order_value']) {
                    $d = $co['type'] == 'percentage' ? ($subtotal * ($co['value']/100)) : $co['value'];
                    if($d > $best_cart_discount) {
                        $best_cart_discount = $d;
                        $applied_cart_offer = $co;
                    }
                }
            }
            
            $final_total = max(0, $subtotal - $best_cart_discount);
            $_SESSION['final_total'] = $final_total;
            $total_savings += $best_cart_discount;
            ?>

            <div class="cart-total-section" style="flex: 2; min-width: 350px;">
                <h3 style="margin-bottom: 1.5rem; text-align: right; color: var(--secondary);">Order Summary</h3>
                <div style="display:flex; justify-content: space-between; margin-bottom: 1rem; font-size: 1.1rem;">
                    <span>Subtotal:</span>
                    <span>$<?php echo number_format($subtotal, 2); ?></span>
                </div>
                
                <?php if($best_cart_discount > 0): ?>
                <div style="display:flex; justify-content: space-between; margin-bottom: 1rem; font-size: 1.1rem; color: var(--success); font-weight: bold;">
                    <span><?php echo htmlspecialchars($applied_cart_offer['title']); ?>:</span>
                    <span>-$<?php echo number_format($best_cart_discount, 2); ?></span>
                </div>
                <?php endif; ?>
                
                <hr style="border-color: var(--border); margin: 1.5rem 0;">
                
                <div class="cart-total-price">
                    <span>Total:</span>
                    <span>$<?php echo number_format($final_total, 2); ?></span>
                </div>
                
                <?php if($total_savings > 0): ?>
                    <p style="color: var(--success); font-weight: bold; font-size: 1.1rem; margin-bottom: 1rem;">
                        <i class="fas fa-gift"></i> You saved $<?php echo number_format($total_savings, 2); ?> on this order!
                    </p>
                <?php endif; ?>
                
                <div style="display: flex; justify-content: flex-end; margin-top:2rem;">
                    <a href="checkout.php" class="btn btn-primary btn-lg" style="width: 100%; max-width: 400px; padding: 1rem; font-size: 1.125rem;"><i class="fas fa-lock"></i> Secure Checkout</a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
