# Full-Stack E-commerce Project

A complete e-commerce website built from scratch with HTML, CSS, JavaScript, and PHP utilizing a MySQL database. This project focuses on demonstrating functional backend cart operations and a highly polished, responsive, and vibrant frontend aesthetic without relying on external frontend frameworks.

## Features

### Frontend
- **Responsive Design**: Flawlessly adapts to mobile, tablet, and seamless desktop layouts.
- **Micro-Animations**: Extensive hover transformations, pop-ins, blurs, and glassmorphism elements built natively using pure CSS.
- **Form Validation**: Real-time JavaScript validation for seamless checkout workflows.
- **Advanced Features (Creativity & Innovation)**: 
  - **Intelligent Dark Mode**: A sleek, fully interactive dark theme implementation saved to `localStorage` and synchronized with the user's OS preference, scaling dynamically across all custom UI elements.
  - **AI Voice Search Integration**: Next-generation product discovery utilizing the Web Speech API, allowing hands-free product dictation directly into the live catalog search query.
  - **Comprehensive Discount & Flash Sale Engine**: Fully integrated coupon parsing, granular product/category flash sales with visual badge injections ("Saved $X"), scalable backend logic supporting custom limiters, dates, targets, and a dedicated **Admin Management Dashboard**.

### Backend
- **PHP Backend**: Secure server-side processing for complex orders, cart logic, and contact form submissions.
- **MySQL Database**: Robust relational architecture to manage live products, incoming orders, specific cart items, visitor queries, user accounts, and discount structures.
- **Authentication & Security**: Implementation of a comprehensive user login/registration system with secure `password_hash` algorithms, robust data sanitization, and session-based role management (Admin/User).
- **Session Management**: Persistent shopping cart mechanisms and strictly isolated authentication logic securely utilizing PHP `$_SESSION`.

## Pages

1. **Home Page** (`index.php`)
   - Expansive hero section with dynamic roaming background.
   - Featured top-products showcase.

2. **Products Page** (`products.php`)
   - Product catalog generated dynamically from the active database.
   - Live search querying functionality.
   - Instant "Add to Cart" hooks.

3. **Product Details** (`product.php`)
   - Dynamic individual item showcase rendering targeted images and contextual descriptions.
   - Accurate database-derived pricing and quantity adjustments.

4. **Shopping Cart** (`cart.php`)
   - Centralized checkout queue updating quantities dynamically via seamless PHP triggers.
   - Granular item subtotal, combined total processing, and live discount code evaluation.

5. **Checkout** (`checkout.php`)
   - Shipping and billing detail collection handling structured client-based and server-based fail-safes.
   - Fake payment simulation committing valid orders and order-items into the relational DB.

6. **About Us** (`about.php`)
   - Beautifully stylized narrative detailing company values and mission parameters.

7. **Contact** (`contact.php`)
   - Comprehensive contact form bound cleanly to the `messages` DB table to receive user queries dynamically.

8. **User Authentication** (`register.php`, `login.php`, `logout.php`)
   - Secure portals enabling user account creation, login state retention, and clean session termination.

9. **Admin Dashboard** (`admin_dashboard.php`)
   - Fully interactive, multi-tabbed control panel restricted to administrator accounts.
   - **Discounts Management**: Manage active discount codes, monitor usage counts, and instantiate category-wide flash sales.
   - **Products Management**: Full CRUD capability to instantaneously add, edit, or remove catalog items.
   - **Messages Portal**: Direct pipeline to review and toggle Contact Us queries securely.
   - **Real-Time Filtering**: Zero-latency JavaScript indexing to sort and filter massive data sets instantaneously without page-reloads.

## Installation & Setup

### Prerequisites
- XAMPP, WAMP, or any functional local PHP/MySQL server.

### Setup Instructions

1. **Start Apache and MySQL** via the XAMPP Control Panel.
2. **Access phpMyAdmin** on your browser (`http://localhost/phpmyadmin/`).
3. **Database Setup**:
   - Go to the **SQL** tab.
   - Open the `setup.sql` file located in the root folder, completely copy its content, and execute it. 
   - *This command guarantees the automated genesis of the `ecommerce_db` container alongside the `products`, `orders`, `order_items`, `messages`, `users`, and `discounts` tables prepopulated with 12 inventory components.*
4. **Access the Application**:
   - Route your browser directly to `http://localhost/Ahmed_Helmy_finalProject/`

## Structural Hierarchy

```
Ahmed_Helmy_finalProject/
├── assets/
│   ├── css/
│   │   └── style.css       # Core animated, high-contrast stylesheet
│   └── js/
│       └── script.js       # Form and DOM interaction logic
├── includes/
│   ├── db.php              # Global connection initialization & auto-table creation
│   ├── header.php          # Consistent navigation infrastructure
│   └── footer.php          # Structural footer 
├── index.php               
├── products.php               
├── product.php                
├── cart.php                   
├── checkout.php               
├── about.php                  
├── contact.php                
├── register.php            # User registration backend/frontend
├── login.php               # User login mechanism
├── logout.php              # Secure session termination
└── admin_dashboard.php     # Admin panel for flash sales & discounts
```

## Relational Database Schema

### `products` Table
- `id` (INT) - Primary marker
- `name` (VARCHAR) - Item designation
- `description` (TEXT) - Extended contextual details
- `price` (DECIMAL) - Decimal-locked pricing
- `image_url` (VARCHAR) - Active CDN imagery endpoints

### `orders` Table
- `id` (INT) - Sequence tracking ID
- `name` (VARCHAR) - Billing identity
- `email` (VARCHAR) - Confirmation route
- `phone` (VARCHAR) - Contact line
- `address` (TEXT) - Physical delivery parameters
- `total_amount` (DECIMAL) - Aggregated subtotal baseline
- `created_at` (TIMESTAMP)

### `order_items` Table
- `id` (INT)
- `order_id` (INT) - Linked relational sequence referencing `orders(id)`
- `product_id` (INT) - Linked relational sequence referencing `products(id)`
- `quantity` (INT) - Purchased volume
- `price` (DECIMAL) - Static item pricing 

### `messages` Table
- `id` (INT) 
- `name` (VARCHAR)
- `email` (VARCHAR)
- `message` (TEXT)
- `created_at` (TIMESTAMP)

### `users` Table
- `id` (INT) - Primary marker
- `username` (VARCHAR) - Unique identity text
- `email` (VARCHAR) - Unique contact path
- `password` (VARCHAR) - Encrypted cipher (`password_hash`)
- `role` (ENUM) - Privilege level (`user`, `admin`)
- `created_at` (TIMESTAMP)

### `discounts` Table
- `id` (INT)
- `code` (VARCHAR) - Coupon string identifier
- `title` (VARCHAR) - Descriptive label
- `type` (ENUM) - `percentage`, `fixed`, etc.
- `value` (DECIMAL) - Numerical discount magnitude
- `status` (ENUM) - Activity toggle state
- Includes bounding parameters like `min_order_value`, `start_date`, `end_date`, `usage_limit`, and `used_count`.

## Technical Architecture

- **Frontend Configuration**: HTML5 semantics mapped against un-frameworked modular CSS3 (animations, transitions, gradients) and raw Vanilla JS (`script.js`). 
- **Backend Configuration**: PHP 8.x executing heavily scoped `mysqli` interactions.
- **Relational Backend**: LocalHost MySQL Instance.
- **Persistent State**: Utilizing deep PHP session superglobals (`$_SESSION['cart']`).
- **Iconography System**: External Font-Awesome (v6.4.0) integration.

---

**Note**: This project functions firmly under developmental and internal production contexts. Monetary gateways operate entirely as simulated validation paths. Real-world payments have deliberately been bypassed during development.
