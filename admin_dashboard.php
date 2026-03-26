<?php 
require_once 'includes/db.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
        
        if ($action === 'add' || $action === 'add_discount') {
            $code = !empty($_POST['code']) ? $conn->real_escape_string($_POST['code']) : 'NULL';
            $code_val = $code !== 'NULL' ? "'$code'" : "NULL";
            
            $title = $conn->real_escape_string($_POST['title']);
            $type = $conn->real_escape_string($_POST['type']);
            $value = (float)$_POST['value'];
            $target_type = $conn->real_escape_string($_POST['target_type']);
            $target_id = !empty($_POST['target_id']) ? "'" . $conn->real_escape_string($_POST['target_id']) . "'" : "NULL";
            $min_order_value = (float)$_POST['min_order_value'];
            
            $start_date = !empty($_POST['start_date']) ? "'" . $conn->real_escape_string($_POST['start_date']) . "'" : "NULL";
            $end_date = !empty($_POST['end_date']) ? "'" . $conn->real_escape_string($_POST['end_date']) . "'" : "NULL";
            $usage_limit = !empty($_POST['usage_limit']) ? (int)$_POST['usage_limit'] : "NULL";
            $is_flash_sale = isset($_POST['is_flash_sale']) ? 1 : 0;
            
            $sql = "INSERT INTO discounts (code, title, type, value, target_type, target_id, min_order_value, start_date, end_date, usage_limit, is_flash_sale) 
                    VALUES ($code_val, '$title', '$type', $value, '$target_type', $target_id, $min_order_value, $start_date, $end_date, $usage_limit, $is_flash_sale)";
            $conn->query($sql);
        } elseif ($action === 'delete' || $action === 'delete_discount') {
            $id = (int)$_POST['id'];
            $conn->query("DELETE FROM discounts WHERE id = $id");
        } elseif ($action === 'toggle' || $action === 'toggle_discount') {
            $id = (int)$_POST['id'];
            $conn->query("UPDATE discounts SET status = IF(status='active', 'inactive', 'active') WHERE id = $id");
        }
        
        elseif ($action === 'add_product') {
            $name = $conn->real_escape_string($_POST['name']);
            $desc = $conn->real_escape_string($_POST['description']);
            $price = (float)$_POST['price'];
            $img = $conn->real_escape_string($_POST['image_url']);
            $cat = $conn->real_escape_string($_POST['category']);
            $conn->query("INSERT INTO products (name, description, price, image_url, category) VALUES ('$name', '$desc', $price, '$img', '$cat')");
        } elseif ($action === 'edit_product') {
            $id = (int)$_POST['id'];
            $name = $conn->real_escape_string($_POST['name']);
            $desc = $conn->real_escape_string($_POST['description']);
            $price = (float)$_POST['price'];
            $img = $conn->real_escape_string($_POST['image_url']);
            $cat = $conn->real_escape_string($_POST['category']);
            $conn->query("UPDATE products SET name='$name', description='$desc', price=$price, image_url='$img', category='$cat' WHERE id=$id");
        } elseif ($action === 'delete_product') {
            $id = (int)$_POST['id'];
            $conn->query("DELETE FROM products WHERE id = $id");
        }

        elseif ($action === 'toggle_message') {
            $id = (int)$_POST['id'];
            $conn->query("UPDATE messages SET is_read = IF(is_read=1, 0, 1) WHERE id = $id");
        } elseif ($action === 'delete_message') {
            $id = (int)$_POST['id'];
            $conn->query("DELETE FROM messages WHERE id = $id");
        }
        
        header("Location: admin_dashboard.php");
        exit;
    }
}

$discounts = $conn->query("SELECT * FROM discounts ORDER BY id DESC");
$products = $conn->query("SELECT * FROM products ORDER BY id DESC");
$messages = $conn->query("SELECT * FROM messages ORDER BY created_at DESC");

$cats_res = $conn->query("SELECT DISTINCT category FROM products WHERE category IS NOT NULL AND category != ''");
$categories = [];
if($cats_res && $cats_res->num_rows > 0) {
    while($c = $cats_res->fetch_assoc()) $categories[] = $c['category'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .admin-container { max-width: 1400px; margin: 2rem auto; padding: 0 1rem; }
        .dashboard-header { display: flex; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 1rem; margin-bottom: 2rem; }
        
        .tabs { display: flex; gap: 0.5rem; margin-bottom: 2rem; overflow-x: auto; padding-bottom: 0.5rem; border-bottom: 1px solid var(--border); }
        .tab-btn { background: none; border: none; padding: 0.75rem 1.5rem; font-size: 1rem; font-weight: 600; color: var(--text-muted); cursor: pointer; border-radius: var(--radius) var(--radius) 0 0; transition: var(--transition); white-space: nowrap; }
        .tab-btn:hover { color: var(--primary); background: rgba(79, 70, 229, 0.05); }
        .tab-btn.active { color: var(--primary); border-bottom: 3px solid var(--primary); background: rgba(79, 70, 229, 0.1); }
        
        .tab-content { display: none; animation: fadeIn 0.3s ease; }
        .tab-content.active { display: block; }

        .admin-card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 1.5rem; box-shadow: var(--shadow-md); margin-bottom: 2rem; }
        .form-grid { display: grid; grid-template-columns: 1fr; gap: 1.5rem; margin-bottom: 1.5rem; }
        
        .status-badge { padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.8rem; font-weight: 700; display: inline-block; }
        .status-active { background: #ecfdf5; color: var(--success); }
        .status-inactive { background: #fef2f2; color: var(--error); }
        .status-read { background: #eff6ff; color: #3b82f6; }
        .status-unread { background: #fffbeb; color: #d97706; }
        
        [data-theme="dark"] .status-active { background: rgba(16, 185, 129, 0.1); }
        [data-theme="dark"] .status-inactive { background: rgba(239, 68, 68, 0.1); }
        [data-theme="dark"] .status-read { background: rgba(59, 130, 246, 0.1); }
        [data-theme="dark"] .status-unread { background: rgba(245, 158, 11, 0.1); color: #fbbf24; }

        .filter-bar { display: flex; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.5rem; padding: 1rem; background: rgba(0,0,0,0.02); border-radius: var(--radius); border: 1px solid var(--border); }
        [data-theme="dark"] .filter-bar { background: rgba(255,255,255,0.02); }
        .filter-bar input, .filter-bar select { min-width: 150px; flex: 1; }
        
        .table-responsive { overflow-x: auto; -webkit-overflow-scrolling: touch; width: 100%; border-radius: var(--radius); border: 1px solid var(--border); }
        .admin-table { width: 100%; border-collapse: collapse; min-width: 800px; }
        .admin-table th { background: rgba(0,0,0,0.02); font-weight: 600; text-align: left; padding: 1rem; border-bottom: 2px solid var(--border); color: var(--text-muted); }
        .admin-table td { padding: 1rem; border-bottom: 1px solid var(--border); vertical-align: middle; }
        .admin-table tr:last-child td { border-bottom: none; }
        .admin-table tr:hover { background: rgba(0,0,0,0.01); }
        [data-theme="dark"] .admin-table th { background: rgba(255,255,255,0.05); }
        [data-theme="dark"] .admin-table tr:hover { background: rgba(255,255,255,0.02); }

        .action-btns { display: flex; gap: 0.5rem; flex-wrap: wrap; }
        
        @keyframes fadeIn { from { opacity: 0; transform: translateY(5px); } to { opacity: 1; transform: translateY(0); } }

        @media(min-width: 576px) {
            .form-grid { grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); }
            .filter-bar { flex-wrap: nowrap; }
        }
        @media(min-width: 768px) {
            .dashboard-header { flex-direction: row; justify-content: space-between; align-items: center; }
            .admin-card { padding: 2rem; }
            .admin-container { padding: 0 1.5rem; margin: 3rem auto; }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container" style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
            <a href="index.php" class="navbar-brand">NXT<span>Store</span> Admin</a>
            <ul class="navbar-nav">
                <li><a href="index.php" class="nav-item">Back to Store</a></li>
            </ul>
        </div>
    </nav>

    <div class="admin-container">
        <div class="dashboard-header">
            <h1 style="color: var(--secondary); margin: 0;">Admin Dashboard</h1>
        </div>

        <div class="tabs">
            <button class="tab-btn active" data-tab="discounts"><i class="fas fa-tags"></i> Discounts</button>
            <button class="tab-btn" data-tab="products"><i class="fas fa-box"></i> Products</button>
            <button class="tab-btn" data-tab="messages"><i class="fas fa-envelope"></i> Messages</button>
        </div>

        <div id="tab-discounts" class="tab-content active">
            <div class="admin-card">
                <h3 style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;"><i class="fas fa-plus-circle text-primary"></i> Create New Offer</h3>
                <form method="POST">
                    <input type="hidden" name="action" value="add_discount">
                    
                    <div class="form-grid">
                        <div class="form-group" style="margin-bottom:0;">
                            <label>Title (e.g. Summer Sale)</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="form-group" style="margin-bottom:0;">
                            <label>Code (Blank = auto)</label>
                            <input type="text" name="code" class="form-control" placeholder="e.g. SAVE20">
                        </div>
                        <div class="form-group" style="margin-bottom:0;">
                            <label>Type</label>
                            <select name="type" class="form-control" required>
                                <option value="percentage">Percentage (%)</option>
                                <option value="fixed">Fixed Amount ($)</option>
                            </select>
                        </div>
                        <div class="form-group" style="margin-bottom:0;">
                            <label>Value</label>
                            <input type="number" name="value" step="0.01" class="form-control" required>
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group" style="margin-bottom:0;">
                            <label>Target</label>
                            <select name="target_type" class="form-control" required>
                                <option value="cart">Entire Cart</option>
                                <option value="product">Specific Product (ID)</option>
                                <option value="category">Specific Category</option>
                            </select>
                        </div>
                        <div class="form-group" style="margin-bottom:0;">
                            <label>Target ID/Cat</label>
                            <input type="text" name="target_id" class="form-control" placeholder="e.g. 5 or Seating">
                        </div>
                        <div class="form-group" style="margin-bottom:0;">
                            <label>Min Order ($)</label>
                            <input type="number" name="min_order_value" step="0.01" class="form-control" value="0.00">
                        </div>
                        <div class="form-group" style="margin-bottom:0;">
                            <label>Usage Limit</label>
                            <input type="number" name="usage_limit" class="form-control" placeholder="Unlimited">
                        </div>
                    </div>
                    
                    <div class="form-grid">
                        <div class="form-group" style="margin-bottom:0;">
                            <label>Start Date</label>
                            <input type="datetime-local" name="start_date" class="form-control">
                        </div>
                        <div class="form-group" style="margin-bottom:0;">
                            <label>End Date</label>
                            <input type="datetime-local" name="end_date" class="form-control">
                        </div>
                        <div class="form-group" style="display:flex; align-items:center;">
                            <label style="cursor:pointer; display:flex; align-items:center; gap:0.5rem; margin-top: 1rem;">
                                <input type="checkbox" name="is_flash_sale" value="1" style="width:18px;height:18px;">
                                <span style="font-weight: 600;">Flash Sale Badge</span>
                            </label>
                        </div>
                        <div class="form-group" style="display:flex; align-items:flex-end;">
                            <button type="submit" class="btn btn-primary" style="width:100%;">Add Offer</button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="admin-card">
                <h3 style="margin-bottom: 1.5rem;">Manage Offers</h3>
                
                <div class="filter-bar">
                    <input type="text" id="filter-disc-search" class="form-control" placeholder="Search title or code..." onkeyup="filterDiscounts()">
                    <select id="filter-disc-status" class="form-control" onchange="filterDiscounts()">
                        <option value="all">All Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                    <select id="filter-disc-date" class="form-control" onchange="filterDiscounts()">
                        <option value="all">All Dates</option>
                        <option value="active_now">Valid Now</option>
                        <option value="expired">Expired/Future</option>
                    </select>
                </div>

                <div class="table-responsive">
                    <table class="admin-table" id="discounts-table">
                        <thead>
                            <tr>
                                <th>Status</th>
                                <th>Title / Code</th>
                                <th>Discount</th>
                                <th>Target</th>
                                <th>Validity</th>
                                <th>Usage</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $now = time();
                            if($discounts && $discounts->num_rows > 0): while($row = $discounts->fetch_assoc()): 
                                $start = $row['start_date'] ? strtotime($row['start_date']) : 0;
                                $end = $row['end_date'] ? strtotime($row['end_date']) : 0;
                                $is_valid_date = (!$start || $start <= $now) && (!$end || $end >= $now);
                                $date_status = $is_valid_date ? 'active_now' : 'expired';
                            ?>
                            <tr data-status="<?php echo $row['status']; ?>" data-date="<?php echo $date_status; ?>">
                                <td>
                                    <span class="status-badge <?php echo $row['status'] == 'active' ? 'status-active' : 'status-inactive'; ?>">
                                        <?php echo ucfirst($row['status']); ?>
                                    </span>
                                    <?php if($row['is_flash_sale']) echo '<br><small style="color:var(--error); font-weight:bold; margin-top:0.3rem; display:block;"><i class="fas fa-bolt"></i> Flash</small>'; ?>
                                </td>
                                <td>
                                    <strong class="disc-title"><?php echo htmlspecialchars($row['title']); ?></strong><br>
                                    <small class="disc-code" style="color:var(--text-muted);"><?php echo $row['code'] ? "Code: <b>" . htmlspecialchars($row['code']) . "</b>" : "Auto-applied"; ?></small>
                                </td>
                                <td>
                                    <strong><?php echo $row['type'] == 'percentage' ? $row['value'] . '%' : '$' . $row['value']; ?></strong>
                                    <?php if($row['min_order_value'] > 0) echo "<br><small>Min: $" . $row['min_order_value'] . "</small>"; ?>
                                </td>
                                <td>
                                    <?php echo ucfirst($row['target_type']); ?>
                                    <?php if($row['target_id']) echo "<br><small><b>ID/Cat:</b> " . htmlspecialchars($row['target_id']) . "</small>"; ?>
                                </td>
                                <td>
                                    <small>
                                        <?php echo $row['start_date'] ? date('M d, y H:i', $start) : 'Anytime'; ?> <br>to<br>
                                        <?php echo $row['end_date'] ? date('M d, y H:i', $end) : 'Forever'; ?>
                                    </small>
                                </td>
                                <td>
                                    <?php echo $row['used_count']; ?> / <?php echo $row['usage_limit'] ? $row['usage_limit'] : '∞'; ?>
                                </td>
                                <td>
                                    <div class="action-btns">
                                        <form method="POST" style="margin:0;">
                                            <input type="hidden" name="action" value="toggle_discount">
                                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                            <button class="btn btn-secondary" style="padding:0.4rem 0.8rem; font-size:0.8rem;" title="Toggle Status"><i class="fas fa-power-off"></i></button>
                                        </form>
                                        <form method="POST" style="margin:0;" onsubmit="return confirm('Delete this offer?');">
                                            <input type="hidden" name="action" value="delete_discount">
                                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                            <button class="btn btn-danger" style="padding:0.4rem 0.8rem; font-size:0.8rem;" title="Delete"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; else: ?>
                            <tr id="no-discounts"><td colspan="7" style="text-align:center;">No offers found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div id="tab-products" class="tab-content">
            <div class="admin-card" id="product-form-card">
                <h3 id="product-form-title" style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;"><i class="fas fa-plus-circle text-primary"></i> Add New Product</h3>
                <form method="POST" id="product-form">
                    <input type="hidden" name="action" id="prod_action" value="add_product">
                    <input type="hidden" name="id" id="prod_id" value="">
                    
                    <div class="form-grid">
                        <div class="form-group" style="margin-bottom:0;">
                            <label>Product Name</label>
                            <input type="text" name="name" id="prod_name" class="form-control" required>
                        </div>
                        <div class="form-group" style="margin-bottom:0;">
                            <label>Category</label>
                            <input type="text" name="category" id="prod_cat" class="form-control" required placeholder="e.g. Seating, Lighting">
                        </div>
                        <div class="form-group" style="margin-bottom:0;">
                            <label>Price ($)</label>
                            <input type="number" name="price" id="prod_price" step="0.01" class="form-control" required>
                        </div>
                        <div class="form-group" style="margin-bottom:0;">
                            <label>Image URL</label>
                            <input type="text" name="image_url" id="prod_img" class="form-control" required placeholder="assets/images/...">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" id="prod_desc" class="form-control" rows="3" required></textarea>
                    </div>
                    <div style="display:flex; justify-content:flex-end; gap:1rem;">
                        <button type="button" class="btn btn-secondary" id="prod_cancel" style="display:none;" onclick="resetProductForm()">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="prod_submit">Add Product</button>
                    </div>
                </form>
            </div>

            <div class="admin-card">
                <h3 style="margin-bottom: 1.5rem;">Manage Products</h3>
                
                <div class="filter-bar">
                    <input type="text" id="filter-prod-search" class="form-control" placeholder="Search products..." onkeyup="filterProducts()">
                    <select id="filter-prod-cat" class="form-control" onchange="filterProducts()">
                        <option value="all">All Categories</option>
                        <?php foreach($categories as $c): ?>
                            <option value="<?php echo htmlspecialchars($c); ?>"><?php echo htmlspecialchars($c); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <select id="filter-prod-price" class="form-control" onchange="filterProducts()">
                        <option value="all">Any Price</option>
                        <option value="0-50">Under $50</option>
                        <option value="50-100">$50 - $100</option>
                        <option value="100-plus">Over $100</option>
                    </select>
                    <select id="filter-prod-sort" class="form-control" onchange="sortProducts()">
                        <option value="newest">Newest First</option>
                        <option value="price_asc">Price: Low to High</option>
                        <option value="price_desc">Price: High to Low</option>
                        <option value="name_asc">Name: A to Z</option>
                    </select>
                </div>

                <div class="table-responsive">
                    <table class="admin-table" id="products-table">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Name & Desc</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="products-tbody">
                            <?php if($products && $products->num_rows > 0): while($row = $products->fetch_assoc()): ?>
                            <tr class="product-row" data-cat="<?php echo htmlspecialchars($row['category']); ?>" data-price="<?php echo $row['price']; ?>" data-name="<?php echo strtolower(htmlspecialchars($row['name'])); ?>" data-id="<?php echo $row['id']; ?>">
                                <td><img src="<?php echo htmlspecialchars($row['image_url']); ?>" alt="img" style="width:50px; height:50px; object-fit:cover; border-radius:var(--radius);"></td>
                                <td>
                                    <strong class="prod-name"><?php echo htmlspecialchars($row['name']); ?></strong><br>
                                    <small style="color:var(--text-muted); display:block; max-width:250px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" class="prod-desc"><?php echo htmlspecialchars($row['description']); ?></small>
                                </td>
                                <td class="prod-category"><?php echo htmlspecialchars($row['category'] ? $row['category'] : 'Uncategorized'); ?></td>
                                <td class="prod-price-val"><strong>$<?php echo number_format($row['price'], 2); ?></strong></td>
                                <td>
                                    <div class="action-btns">
                                        <button type="button" class="btn btn-secondary" style="padding:0.4rem 0.8rem; font-size:0.8rem;" title="Edit" 
                                            onclick="editProduct(<?php echo $row['id']; ?>, '<?php echo addslashes(htmlspecialchars($row['name'])); ?>', '<?php echo addslashes(htmlspecialchars($row['category'])); ?>', <?php echo $row['price']; ?>, '<?php echo addslashes(htmlspecialchars($row['image_url'])); ?>', '<?php echo addslashes(htmlspecialchars($row['description'])); ?>')">
                                            <i class="fas fa-pen"></i>
                                        </button>
                                        <form method="POST" style="margin:0;" onsubmit="return confirm('Delete this product?');">
                                            <input type="hidden" name="action" value="delete_product">
                                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                            <button type="button" class="btn btn-danger" style="padding:0.4rem 0.8rem; font-size:0.8rem;" title="Delete" onclick="if(confirm('Delete product?')) this.form.submit();">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; else: ?>
                            <tr id="no-products"><td colspan="5" style="text-align:center;">No products found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div id="tab-messages" class="tab-content">
            <div class="admin-card">
                <h3 style="margin-bottom: 1.5rem;">Contact Messages</h3>
                
                <div class="filter-bar">
                    <input type="text" id="filter-msg-search" class="form-control" placeholder="Search name, email, or message..." onkeyup="filterMessages()">
                    <select id="filter-msg-status" class="form-control" onchange="filterMessages()">
                        <option value="all">All Messages</option>
                        <option value="0">Unread</option>
                        <option value="1">Read</option>
                    </select>
                </div>

                <div class="table-responsive">
                    <table class="admin-table" id="messages-table">
                        <thead>
                            <tr>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Sender Info</th>
                                <th style="min-width: 300px;">Message Content</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            if($messages && $messages->num_rows > 0): while($row = $messages->fetch_assoc()): 
                                $is_read = isset($row['is_read']) ? $row['is_read'] : 0;
                            ?>
                            <tr data-read="<?php echo $is_read; ?>">
                                <td>
                                    <span class="status-badge <?php echo $is_read ? 'status-read' : 'status-unread'; ?>">
                                        <?php echo $is_read ? 'Read' : 'Unread'; ?>
                                    </span>
                                </td>
                                <td><small><?php echo date('M d, Y <br>H:i A', strtotime($row['created_at'])); ?></small></td>
                                <td>
                                    <strong class="msg-name"><?php echo htmlspecialchars($row['name']); ?></strong><br>
                                    <a href="mailto:<?php echo htmlspecialchars($row['email']); ?>" class="msg-email" style="color:var(--primary); font-size:0.9rem;"><?php echo htmlspecialchars($row['email']); ?></a>
                                </td>
                                <td>
                                    <div class="msg-content" style="font-size:0.95rem; line-height:1.5; color:var(--text);"><?php echo nl2br(htmlspecialchars($row['message'])); ?></div>
                                </td>
                                <td>
                                    <div class="action-btns">
                                        <form method="POST" style="margin:0;">
                                            <input type="hidden" name="action" value="toggle_message">
                                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                            <button class="btn btn-secondary" style="padding:0.4rem 0.8rem; font-size:0.8rem;" title="Mark Read/Unread">
                                                <i class="fas <?php echo $is_read ? 'fa-envelope' : 'fa-envelope-open'; ?>"></i>
                                            </button>
                                        </form>
                                        <form method="POST" style="margin:0;" onsubmit="return confirm('Delete this message?');">
                                            <input type="hidden" name="action" value="delete_message">
                                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                            <button class="btn btn-danger" style="padding:0.4rem 0.8rem; font-size:0.8rem;" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; else: ?>
                            <tr id="no-messages"><td colspan="5" style="text-align:center;">No messages received.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        const savedTheme = localStorage.getItem('theme');
        if (savedTheme === 'dark' || (!savedTheme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.setAttribute('data-theme', 'dark');
        }

        const tabBtns = document.querySelectorAll('.tab-btn');
        const tabContents = document.querySelectorAll('.tab-content');
        
        function switchTab(tabId) {
            tabBtns.forEach(b => b.classList.remove('active'));
            tabContents.forEach(c => c.classList.remove('active'));
            
            const btn = document.querySelector(`.tab-btn[data-tab="${tabId}"]`);
            const content = document.getElementById('tab-' + tabId);
            
            if(btn && content) {
                btn.classList.add('active');
                content.classList.add('active');
                localStorage.setItem('adminTab', tabId);
            }
        }

        tabBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                switchTab(btn.dataset.tab);
            });
        });

        const activeTab = localStorage.getItem('adminTab') || 'discounts';
        switchTab(activeTab);

        function filterDiscounts() {
            const search = document.getElementById('filter-disc-search').value.toLowerCase();
            const status = document.getElementById('filter-disc-status').value;
            const date = document.getElementById('filter-disc-date').value;
            
            const rows = document.querySelectorAll('#discounts-table tbody tr:not(#no-discounts)');
            let visible = 0;
            
            rows.forEach(row => {
                const rStatus = row.dataset.status;
                const rDate = row.dataset.date;
                const text = (row.querySelector('.disc-title').innerText + ' ' + row.querySelector('.disc-code').innerText).toLowerCase();
                
                let match = true;
                if(status !== 'all' && rStatus !== status) match = false;
                if(date !== 'all' && rDate !== date) match = false;
                if(search && !text.includes(search)) match = false;
                
                row.style.display = match ? '' : 'none';
                if(match) visible++;
            });
        }

        function filterProducts() {
            const search = document.getElementById('filter-prod-search').value.toLowerCase();
            const cat = document.getElementById('filter-prod-cat').value;
            const priceVal = document.getElementById('filter-prod-price').value;
            
            const rows = document.querySelectorAll('#products-table tbody tr.product-row');
            
            rows.forEach(row => {
                const rCat = row.dataset.cat;
                const rPrice = parseFloat(row.dataset.price);
                const text = row.querySelector('.prod-name').innerText.toLowerCase();
                
                let match = true;
                if(cat !== 'all' && rCat !== cat) match = false;
                if(search && !text.includes(search)) match = false;
                
                if(priceVal !== 'all') {
                    if(priceVal === '0-50' && rPrice >= 50) match = false;
                    if(priceVal === '50-100' && (rPrice < 50 || rPrice > 100)) match = false;
                    if(priceVal === '100-plus' && rPrice <= 100) match = false;
                }
                
                row.style.display = match ? '' : 'none';
            });
        }

        function sortProducts() {
            const sortVal = document.getElementById('filter-prod-sort').value;
            const tbody = document.getElementById('products-tbody');
            const rows = Array.from(tbody.querySelectorAll('tr.product-row'));
            
            rows.sort((a, b) => {
                if(sortVal === 'newest') return parseInt(b.dataset.id) - parseInt(a.dataset.id);
                if(sortVal === 'price_asc') return parseFloat(a.dataset.price) - parseFloat(b.dataset.price);
                if(sortVal === 'price_desc') return parseFloat(b.dataset.price) - parseFloat(a.dataset.price);
                if(sortVal === 'name_asc') return a.dataset.name.localeCompare(b.dataset.name);
            });
            
            rows.forEach(row => tbody.appendChild(row));
        }

        function filterMessages() {
            const search = document.getElementById('filter-msg-search').value.toLowerCase();
            const status = document.getElementById('filter-msg-status').value;
            
            const rows = document.querySelectorAll('#messages-table tbody tr:not(#no-messages)');
            
            rows.forEach(row => {
                const rRead = row.dataset.read;
                const text = (row.querySelector('.msg-name').innerText + ' ' + row.querySelector('.msg-email').innerText + ' ' + row.querySelector('.msg-content').innerText).toLowerCase();
                
                let match = true;
                if(status !== 'all' && rRead !== status) match = false;
                if(search && !text.includes(search)) match = false;
                
                row.style.display = match ? '' : 'none';
            });
        }

        function editProduct(id, name, cat, price, img, desc) {
            document.getElementById('prod_action').value = 'edit_product';
            document.getElementById('prod_id').value = id;
            document.getElementById('prod_name').value = name;
            document.getElementById('prod_cat').value = cat;
            document.getElementById('prod_price').value = price;
            document.getElementById('prod_img').value = img;
            document.getElementById('prod_desc').value = desc;
            
            document.getElementById('product-form-title').innerHTML = '<i class="fas fa-pen text-primary"></i> Edit Product';
            document.getElementById('prod_submit').innerText = 'Update Product';
            document.getElementById('prod_cancel').style.display = 'inline-block';
            
            window.scrollTo({ top: document.getElementById('product-form-card').offsetTop - 20, behavior: 'smooth' });
        }

        function resetProductForm() {
            document.getElementById('prod_action').value = 'add_product';
            document.getElementById('prod_id').value = '';
            document.getElementById('product-form').reset();
            
            document.getElementById('product-form-title').innerHTML = '<i class="fas fa-plus-circle text-primary"></i> Add New Product';
            document.getElementById('prod_submit').innerText = 'Add Product';
            document.getElementById('prod_cancel').style.display = 'none';
        }
    </script>
</body>
</html>
