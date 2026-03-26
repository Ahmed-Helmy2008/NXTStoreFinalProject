<?php 
require_once 'includes/db.php';

if(empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

$success = false;
$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) ? trim($conn->real_escape_string($_POST['name'])) : '';
    $email = isset($_POST['email']) ? trim($conn->real_escape_string($_POST['email'])) : '';
    $phone = isset($_POST['phone']) ? trim($conn->real_escape_string($_POST['phone'])) : '';
    $address = isset($_POST['address']) ? trim($conn->real_escape_string($_POST['address'])) : '';
    
    if(empty($name) || empty($email) || empty($address)) {
        $error = "Please fill in all required fields.";
    } else {
        $total = 0;
        $ids = implode(',', array_keys($_SESSION['cart']));
        $result = $conn->query("SELECT id, price FROM products WHERE id IN ($ids)");
        $prices = [];
        while($row = $result->fetch_assoc()) {
            $prices[$row['id']] = $row['price'];
            $total += $row['price'] * $_SESSION['cart'][$row['id']];
        }
        
        if(isset($_SESSION['final_total']) && $_SESSION['final_total'] > 0) {
            $total = $_SESSION['final_total'];
        }
        
        $stmt = $conn->prepare("INSERT INTO orders (name, email, phone, address, total_amount) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssd", $name, $email, $phone, $address, $total);
        if($stmt->execute()) {
            $order_id = $stmt->insert_id;
            
            $stmt_item = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            foreach($_SESSION['cart'] as $id => $qty) {
                $price = $prices[$id];
                $stmt_item->bind_param("iiid", $order_id, $id, $qty, $price);
                $stmt_item->execute();
            }
            
            unset($_SESSION['cart']);
            $success = true;
        } else {
            $error = "Payment processing failed. Please try again.";
        }
    }
}
include 'includes/header.php'; 
?>

<div class="container" style="padding: 2rem 1.5rem; min-height: 70vh;">
    <?php if($success): ?>
        <div class="animate-fade-in" style="text-align: center; padding: 5rem 0; background: var(--surface); border-radius: var(--radius); box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
            <div style="width: 100px; height: 100px; background: #d1fae5; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 2rem auto;">
                <i class="fas fa-check" style="font-size: 3rem; color: var(--success);"></i>
            </div>
            <h2 style="font-size: 2.5rem; color: var(--secondary); margin-bottom: 1rem;">Order Placed Successfully!</h2>
            <p style="color: var(--text-muted); font-size: 1.125rem; max-width: 600px; margin: 0 auto 2rem auto;">
                Thank you for choosing NXT Store. Your order has been securely processed. You will receive an email confirmation containing your receipt and tracking details shortly.
            </p>
            <a href="index.php" class="btn btn-primary btn-lg" style="padding: 1rem 2.5rem;"><i class="fas fa-home"></i> Return to Homepage</a>
        </div>
    <?php else: ?>
        <h1 class="title" style="text-align: left; margin-bottom: 2rem;"><i class="fas fa-lock" style="color: var(--text-muted);"></i> Secure Checkout</h1>
        
        <?php if($error): ?>
            <div class="alert alert-error animate-fade-in"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
        <?php endif; ?>

        <div class="checkout-container animate-fade-in">
            <div class="checkout-form">
                <h3 style="margin-bottom: 2rem; border-bottom: 1px solid var(--border); padding-bottom: 1rem; color: var(--secondary);">Shipping & Billing Details</h3>
                <form action="checkout.php" method="POST" id="checkout-form">
                    <div class="form-group">
                        <label for="name">Full Name <span style="color: var(--error);">*</span></label>
                        <input type="text" id="name" name="name" class="form-control" autocomplete="name" required placeholder="Helmy">
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                        <div class="form-group">
                            <label for="email">Email Address <span style="color: var(--error);">*</span></label>
                            <input type="email" id="email" name="email" class="form-control" autocomplete="email" required placeholder="helmy@example.com">
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" class="form-control" autocomplete="tel" placeholder="+1 (234) 567-8900">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="address">Complete Shipping Address <span style="color: var(--error);">*</span></label>
                        <textarea id="address" name="address" class="form-control" required placeholder="123 Modern Avenue, Appt 4B&#10;New York, NY 10001"></textarea>
                    </div>
                    
                    <div class="form-group" style="margin-top: 2rem;">
                        <button type="submit" class="btn btn-primary btn-lg" style="width: 100%; padding: 1.25rem; font-size: 1.125rem;">
                            <i class="fas fa-credit-card"></i> Proceed Payment
                        </button>
                    </div>
                </form>
            </div>
            
            <div>
                <div class="order-summary" style="margin-bottom: 2rem;">
                    <h3 style="margin-bottom: 1.5rem; color: var(--secondary);">Your Order</h3>
                    <div style="max-height: 300px; overflow-y: auto; padding-right: 1rem; margin-bottom: 1rem;">
                        <?php 
                        $total = 0;
                        $ids = implode(',', array_keys($_SESSION['cart']));
                        $result = $conn->query("SELECT * FROM products WHERE id IN ($ids)");
                        while($row = $result->fetch_assoc()):
                            $qty = $_SESSION['cart'][$row['id']];
                            $subtotal = $row['price'] * $qty;
                            $total += $subtotal;
                        ?>
                        <div class="summary-item" style="display: flex; align-items: center; gap: 1rem;">
                            <img src="<?php echo htmlspecialchars($row['image_url']); ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: var(--radius);">
                            <div style="flex: 1;">
                                <strong style="display: block; font-size: 0.875rem;"><?php echo htmlspecialchars($row['name']); ?></strong>
                                <span style="color: var(--text-muted); font-size: 0.75rem;">Qty: <?php echo $qty; ?></span>
                            </div>
                            <strong style="font-size: 0.875rem;">$<?php echo number_format($subtotal, 2); ?></strong>
                        </div>
                        <?php endwhile; ?>
                    </div>
                    
                    <div class="summary-item" style="border: none; padding-bottom: 0; padding-top: 1.5rem; border-top: 2px solid var(--border);">
                        <strong style="font-size: 1.25rem;">Total Payment</strong>
                        <strong style="font-size: 1.5rem; color: var(--primary);">$<?php echo number_format($total, 2); ?></strong>
                    </div>
                </div>

                <div style="background: rgba(79, 70, 229, 0.05); border: 1px solid rgba(79, 70, 229, 0.2); padding: 1.5rem; border-radius: var(--radius); display:flex; align-items:flex-start; gap: 1rem;">
                    <i class="fas fa-shield-alt" style="color: var(--primary); font-size: 1.5rem; margin-top: 0.125rem;"></i>
                    <p style="font-size: 0.875rem; color: var(--text-muted); margin: 0; line-height: 1.5;">This acts as a demonstration checkout phase. Form submissions will be handled and saved to the database. Real payment gateways are not integrated.</p>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
