# VILO SHOP - Technical Documentation

---

## 1. Project Overview

**Project Name:** VILO SHOP  
**Author:** Ali Ahmed El-Gargaway  
**Type:** E-Commerce Web Application  
**Version:** 1.0.0  
**Status:** Production Ready

### Purpose
VILO SHOP is a modern, responsive e-commerce platform designed to provide users with a premium online shopping experience. The platform features a sophisticated dark/light theme system, real-time wishlist functionality via AJAX, session-based cart management, and a comprehensive admin panel for product management. Built with native PHP and modern frontend technologies, VILO SHOP emphasizes performance, security, and user experience.

---

## 2. Key Features

### Core Functionality
| Feature | Description | Technology |
|---------|-------------|------------|
| **User Authentication** | Secure registration and login system with password hashing | PHP Sessions + bcrypt |
| **Product Catalog** | Dynamic product display with filtering and search capabilities | PHP + MySQL + Bootstrap |
| **Shopping Cart** | Session-based cart system with quantity management | PHP Sessions |
| **Wishlist System** | Real-time wishlist toggle without page refresh using AJAX | JavaScript + Fetch API |
| **Order Tracking** | Track order status using Order ID and email verification | PHP + MySQL |
| **Admin CRUD** | Complete Create, Read, Update, Delete operations for products | PHP + MySQL |
| **Theme Toggle** | Seamless Dark/Light mode switching with persistent preferences | CSS Variables + LocalStorage |
| **Responsive Design** | Mobile-first design ensuring compatibility across all devices | Bootstrap 5 + Custom CSS |

### Advanced Features
- **AJAX-powered Wishlist**: Instant add/remove functionality with visual feedback
- **Real-time Theme Switching**: No page reload required for theme changes
- **Session Persistence**: Cart and wishlist data maintained across sessions
- **Form Validation**: Client-side and server-side validation for security
- **Toast Notifications**: User-friendly success/error messages

---

## 3. Technology Stack

### Backend Technologies
| Technology | Version | Purpose |
|------------|---------|---------|
| **PHP** | 7.4+ | Server-side scripting and business logic |
| **MySQL** | 5.7+ | Relational database management |
| **PDO** | Native | Secure database access with prepared statements |
| **Apache** | 2.4+ | Web server (XAMPP environment) |

### Frontend Technologies
| Technology | Version | Purpose |
|------------|---------|---------|
| **Bootstrap** | 5.3.3 | Responsive UI framework |
| **Font Awesome** | 6.4.0 | Icon library |
| **Google Fonts** | Plus Jakarta Sans | Typography |
| **Custom CSS** | — | Theme system and animations |

### Development Tools
| Tool | Purpose |
|------|---------|
| **XAMPP** | Local development environment |
| **phpMyAdmin** | Database management interface |
| **Git** | Version control |

---

## 4. Folder Structure

```
E-commerce/
├── admin/                  # Administration panel
│   └── crud.php           # Product management interface
├── assets/                 # Static resources
│   ├── css/
│   │   └── style.css      # Custom styles and theme variables
│   ├── js/                # (Reserved for future use)
│   └── images/            # Product and UI images
├── includes/              # Reusable PHP components
│   ├── db.php            # Database connection handler
│   ├── header.php        # Navigation and head elements
│   ├── footer.php        # Footer and script includes
│   ├── auth.php          # Authentication logic
│   ├── add_to_cart.php   # Cart addition handler
│   ├── add_to_wishlist.php # Wishlist toggle handler
│   └── functions.php     # Helper functions
├── pages/                 # Public-facing pages
│   ├── index.php         # Homepage with featured products
│   ├── products.php      # Product listing page
│   ├── product.php       # Single product detail
│   ├── cart.php          # Shopping cart page
│   ├── wishlist.php      # User wishlist page
│   ├── login.php         # User login form
│   ├── register.php      # User registration form
│   ├── contact.php       # Contact form with AJAX
│   ├── about.php         # About us page
│   ├── track_order.php   # Order tracking interface
│   └── checkout.php      # Checkout process
├── index.php             # Entry point (redirects to pages/)
├── king-store-db.sql     # Database schema and seed data
└── .git/                 # Version control
```

### Directory Purposes

| Directory | Purpose | Security Level |
|-----------|---------|----------------|
| `admin/` | Administrative functions | High (requires authentication) |
| `assets/` | Static resources (CSS, JS, images) | Public |
| `includes/` | PHP logic and reusable components | Protected (no direct access) |
| `pages/` | User-facing application pages | Public/Authenticated |
| Root (`index.php`) | Application entry point | Public |

---

## 5. Database Design

### Entity Relationship Overview
```
users ||--o{ orders : places
users ||--o{ wishlist : has
users ||--o{ cart : owns
orders ||--|{ order_items : contains
products ||--o{ order_items : included_in
products ||--o{ wishlist : added_to
products ||--o{ cart : added_to
```

### Table Schemas

#### 1. Users Table
```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_verified TINYINT(1) DEFAULT 1
);
```
**Purpose:** Stores registered user information with hashed passwords.

#### 2. Products Table
```sql
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```
**Purpose:** Catalog of all sellable products with pricing and images.

#### 3. Orders Table
```sql
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    email VARCHAR(100) NOT NULL,
    address TEXT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    status VARCHAR(50) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
```
**Purpose:** Records customer orders with status tracking.

#### 4. Order Items Table
```sql
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
);
```
**Purpose:** Links products to specific orders with quantities.

#### 5. Wishlist Table
```sql
CREATE TABLE wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_wishlist (user_id, product_id)
);
```
**Purpose:** Stores user favorite products with duplicate prevention.

#### 6. Cart Table
```sql
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cart (user_id, product_id)
);
```
**Purpose:** Persistent cart storage for logged-in users.

---

## 6. User Flows

### 6.1 Guest User Flow
```
1. Landing (index.php)
   ↓
2. Browse Products (products.php)
   ↓
3. View Product Details (product.php)
   ↓
4. Add to Cart (Session-based)
   ↓
5. View Cart (cart.php)
   ↓
6. [Optional] Register/Login (register.php/login.php)
   ↓
7. Checkout (checkout.php)
```

### 6.2 Registered User Flow
```
1. Login (login.php)
   ↓
2. Browse & Add to Wishlist (AJAX - no reload)
   ↓
3. Add to Cart (Session + Database)
   ↓
4. Manage Wishlist (wishlist.php)
   ↓
5. Checkout with saved details (checkout.php)
   ↓
6. Track Order (track_order.php)
   ↓
7. Logout (auth.php?logout=1)
```

### 6.3 Admin Flow
```
1. Access Admin Panel (admin/crud.php)
   ↓
2. View All Products
   ↓
3. [CRUD Operations]
   ├── Create: Add new products
   ├── Read: View product details
   ├── Update: Edit existing products
   └── Delete: Remove products
   ↓
4. Return to Store (pages/index.php)
```

---

## 7. Special Logic Explanation

### 7.1 Dark/Light Mode System

#### CSS Variables Architecture
```css
:root {
    /* Dark Mode (Default) */
    --bg-body: #1a0033;
    --bg-navbar: #2d1b69;
    --bg-card: #2e2d44;
    --text-main: #ffffff;
    --text-muted: #c084fc;
    --primary: #8b5cf6;
    --secondary: #ec4899;
    --neon-gradient: linear-gradient(135deg, #8b5cf6 0%, #ec4899 100%);
}

[data-theme="light"] {
    /* Light Mode Overrides */
    --bg-body: #faf5ff;
    --bg-navbar: #ffffff;
    --bg-card: #ffffff;
    --text-main: #2d1b69;
    --text-muted: #6b7280;
}
```

#### JavaScript Implementation
```javascript
// Theme persistence using LocalStorage
const savedTheme = localStorage.getItem('theme') || 'dark';
document.documentElement.setAttribute('data-theme', savedTheme);

// Theme toggle handler
themeToggle.addEventListener('click', () => {
    const currentTheme = document.documentElement.getAttribute('data-theme');
    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
    document.documentElement.setAttribute('data-theme', newTheme);
    localStorage.setItem('theme', newTheme);
});
```

**Key Features:**
- Instant theme switching without page reload
- Persistent preference across sessions
- CSS variable-based for performance
- Gradient text effects using `-webkit-background-clip`

### 7.2 Wishlist AJAX System

#### Implementation Flow
```javascript
function toggleWishlist(productId, btn) {
    fetch('../includes/add_to_wishlist.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'product_id=' + productId
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            // Update icon without page reload
            const icon = btn.querySelector('i');
            if (data.action === 'added') {
                icon.classList.remove('fa-regular');
                icon.classList.add('fa-solid');
            } else {
                icon.classList.remove('fa-solid');
                icon.classList.add('fa-regular');
            }
            // Refresh badge count
            location.reload();
        }
    });
}
```

#### Backend Handler (add_to_wishlist.php)
```php
// Toggle logic: Add if not exists, remove if exists
$check = $conn->prepare("SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?");
$check->execute([$user_id, $product_id]);

if ($check->fetch()) {
    // Remove from wishlist
    $stmt = $conn->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$user_id, $product_id]);
    echo json_encode(['status' => 'success', 'action' => 'removed']);
} else {
    // Add to wishlist
    $stmt = $conn->prepare("INSERT INTO wishlist (user_id, product_id) VALUES (?, ?)");
    $stmt->execute([$user_id, $product_id]);
    echo json_encode(['status' => 'success', 'action' => 'added']);
}
```

### 7.3 Cart System Logic

#### Session-Based Cart (Guest Users)
```php
// Initialize cart session
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add to cart
$_SESSION['cart'][$product_id] = [
    'quantity' => $quantity,
    'added_at' => time()
];

// Calculate totals
$total = 0;
foreach ($_SESSION['cart'] as $product_id => $item) {
    $product = getProductById($product_id);
    $total += $product['price'] * $item['quantity'];
}
```

#### Database Cart (Logged-in Users)
```php
// ON DUPLICATE KEY UPDATE for quantity management
$stmt = $conn->prepare("
    INSERT INTO cart (user_id, product_id, quantity) 
    VALUES (?, ?, 1)
    ON DUPLICATE KEY UPDATE quantity = quantity + 1
");
$stmt->execute([$user_id, $product_id]);
```

---

## 8. Security Measures

### 8.1 SQL Injection Prevention
```php
// Using PDO Prepared Statements
$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();
```
**Benefits:** Parameter binding prevents SQL injection attacks.

### 8.2 Password Hashing
```php
// Registration
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Login
if (password_verify($input_password, $stored_hash)) {
    // Authentication successful
}
```
**Algorithm:** bcrypt (industry standard)

### 8.3 XSS Prevention
```php
// Output escaping
echo htmlspecialchars($user_input, ENT_QUOTES, 'UTF-8');

// URL encoding
header("Location: contact.php?msg=" . urlencode($message));
```

### 8.4 CSRF Protection Considerations
```php
// Session validation
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Form method enforcement
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    http_response_code(405);
    exit("Method Not Allowed");
}
```

### 8.5 Input Validation
```php
// Email validation
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = "Invalid email format";
}

// Required fields
if (empty($name) || empty($email) || empty($message)) {
    $error = "All fields are required";
}
```

---

## 9. Deployment Guide

### 9.1 Prerequisites
- XAMPP (Apache + MySQL + PHP)
- Web browser (Chrome/Firefox/Edge)
- Text editor (VS Code recommended)

### 9.2 Installation Steps

#### Step 1: Environment Setup
```bash
1. Download and install XAMPP from https://www.apachefriends.org
2. Start Apache and MySQL services from XAMPP Control Panel
3. Verify installation: http://localhost
```

#### Step 2: Project Deployment
```bash
1. Extract project files to: C:\xampp\htdocs\E-commerce\
2. Directory structure should match the Folder Structure section
```

#### Step 3: Database Configuration
```bash
1. Open phpMyAdmin: http://localhost/phpmyadmin
2. Create database: `king_store`
3. Import SQL file: `king-store-db.sql`
```

#### Step 4: Database Connection
Edit `includes/db.php`:
```php
$host = 'localhost';
$dbname = 'king_store';
$username = 'root';      // Default XAMPP user
$password = '';          // Default XAMPP password (empty)

$conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
```

#### Step 5: Access Application
```
User Frontend: http://localhost/E-commerce/pages/index.php
Admin Panel:   http://localhost/E-commerce/admin/crud.php
```

### 9.3 Default Credentials
| Role | Username | Password |
|------|----------|----------|
| Admin | admin@example.com | (Set during first registration) |

---

## 10. Performance Optimization

### 10.1 Caching Strategies
- **CSS Caching:** Version query strings (`style.css?v=<?php echo time(); ?>`)
- **Session Storage:** Cart and wishlist persistence
- **LocalStorage:** Theme preferences

### 10.2 Database Optimization
- Indexed foreign keys for faster joins
- Unique constraints preventing duplicates
- PDO prepared statements for query caching

### 10.3 Frontend Optimization
- Bootstrap CDN for faster loading
- Font Awesome icon library (cached)
- Google Fonts optimization
- CSS animations using `transform` and `opacity` (GPU accelerated)

---

## 11. Future Enhancements

### Planned Features
1. **Payment Gateway Integration** (Stripe/PayPal)
2. **Email Notifications** (PHPMailer)
3. **Product Reviews & Ratings**
4. **Advanced Search & Filtering**
5. **Multi-language Support**
6. **API Endpoints** for mobile apps
7. **Analytics Dashboard**
8. **Inventory Management**

### Technical Debt
- Implement CSRF tokens
- Add rate limiting for login attempts
- Image upload optimization
- Database backup automation

---

## 12. Conclusion

VILO SHOP represents a modern, secure, and user-friendly e-commerce solution built with native PHP and contemporary web technologies. The modular architecture allows for easy maintenance and scalability, while the comprehensive feature set provides everything needed for a functional online store.

### Key Achievements
- ✅ Zero external framework dependencies (except Bootstrap)
- ✅ Real-time AJAX functionality
- ✅ Responsive design across all devices
- ✅ Robust security implementation
- ✅ Clean, maintainable code structure

### Contact & Support
For technical inquiries or contributions, please contact the development team through the project's contact form or GitHub repository.

---

**Document Version:** 1.0  
**Last Updated:** March 30, 2026  
**Author:** Ali Ahmed El-Gargaway
