<?php require_once 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NXT Store | Premium Furniture</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="container" style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
            <button class="mobile-menu-btn" aria-label="Menu">
                <i class="fas fa-bars"></i>
            </button>
            <a href="index.php" class="navbar-brand">NXT<span style="color: var(--secondary);">Store</span></a>

            <ul class="navbar-nav">
                <li><a href="index.php" class="nav-item">Home</a></li>
                <li><a href="products.php" class="nav-item">Products</a></li>
                <li><a href="about.php" class="nav-item">About</a></li>
                <li><a href="contact.php" class="nav-item">Contact</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <li><a href="admin_dashboard.php" class="nav-item" style="color: var(--error);">Admin</a></li>
                    <?php endif; ?>
                    <li><a href="logout.php" class="nav-item">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php" class="nav-item">Login</a></li>
                <?php endif; ?>
                <li>
                    <button id="theme-toggle" class="cart-icon" style="background:none; border:none; cursor:pointer;" aria-label="Toggle Dark Mode">
                        <i class="fas fa-moon"></i>
                    </button>
                </li>
                <li>
                    <a href="cart.php" class="cart-icon" aria-label="Cart">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-count">
                            <?php 
                                $count = 0;
                                if(isset($_SESSION['cart'])){
                                    foreach($_SESSION['cart'] as $qty) {
                                        $count += $qty;
                                    }
                                }
                                echo $count;
                            ?>
                        </span>
                    </a>
                </li>
            </ul>
        </div>
    </nav>
    <main>
