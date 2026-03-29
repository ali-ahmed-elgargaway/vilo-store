<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'db.php';

// Wishlist count
$wishlist_count = 0;
if (isset($_SESSION['user_id'])) {
    $stmt = $conn->prepare("SELECT COUNT(*) FROM favorites WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $wishlist_count = $stmt->fetchColumn();
} else {
    $wishlist_count = isset($_SESSION['wishlist']) ? count($_SESSION['wishlist']) : 0;
}

// Cart count from DB
$cart_count = 0;
try {
    $cart_stmt = $conn->query("SELECT SUM(quantity) FROM cart");
    $cart_count = (int)$cart_stmt->fetchColumn();
} catch (Exception $e) {
    $cart_count = 0;
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>King Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css?v=<?php echo time(); ?>" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        const savedTheme = localStorage.getItem('theme') || 'dark';
        document.documentElement.setAttribute('data-theme', savedTheme);
    </script>
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Preloader -->
    <div id="preloader">
        <div class="orbital-container">
            <div class="orbital-ring"></div>
            <div class="orbital-inner"></div>
        </div>
        <div class="loader-text" style="color:var(--primary); font-weight:800; margin-top:20px; letter-spacing:3px;">KING</div>
    </div>

    <script>
        window.addEventListener('load', function() {
            const preloader = document.getElementById('preloader');
            setTimeout(() => {
                preloader.style.opacity = '0';
                preloader.style.transition = 'opacity 0.8s ease';
                setTimeout(() => { preloader.style.display = 'none'; }, 800);
            }, 800);
        });
    </script>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fa-solid fa-crown me-2" style="color: var(--primary);"></i><span>KING</span>STORE
            </a>
            
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="products.php">Products</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                    <li class="nav-item"><a class="nav-link" href="track_order.php">Track</a></li>
                </ul>

                <div class="d-flex align-items-center gap-3">
                    <!-- Sleek Search -->
                    <form action="products.php" method="GET" class="nav-search-container d-none d-lg-flex">
                        <i class="fa-solid fa-search"></i>
                        <input type="text" name="search" placeholder="Search..." autocomplete="off">
                    </form>

                    <!-- Wishlist Icon -->
                    <a href="wishlist.php" class="theme-text position-relative px-2" title="Wishlist">
                        <i class="fa-solid fa-heart fa-lg text-secondary"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-secondary" style="font-size: 0.6rem;">
                            <?php echo $wishlist_count; ?>
                        </span>
                    </a>

                    <!-- Cart Icon -->
                    <a href="cart.php" class="theme-text position-relative px-2" title="View Cart">
                        <i class="fa-solid fa-basket-shopping fa-lg text-primary"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary" style="font-size: 0.6rem;">
                            <?php echo $cart_count; ?>
                        </span>
                    </a>

                    <button id="themeToggle" class="btn btn-link theme-text p-0" title="Toggle Theme">
                        <i class="fa-solid fa-moon"></i>
                        <i class="fa-solid fa-sun" style="display:none;"></i>
                    </button>

                    <?php if (isset($_SESSION['user_id'])): ?>
                        <div class="d-flex align-items-center gap-3">
                            <!-- User name -->
                            <span class="theme-text fw-bold small d-none d-lg-inline">
                                <i class="fa-solid fa-crown me-1" style="color:var(--primary);"></i>
                                <?php echo htmlspecialchars(explode(' ', $_SESSION['user_name'])[0]); ?>
                            </span>
                            <!-- Direct Logout Button -->
                            <a href="auth.php?logout=1" class="btn btn-sm rounded-pill px-3 fw-bold" style="background:rgba(255,94,125,0.12);border:1px solid rgba(255,94,125,0.3);color:#ff5e7d;font-size:0.8rem;text-transform:uppercase;letter-spacing:1px;">
                                <i class="fa-solid fa-right-from-bracket me-1"></i>Logout
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="d-flex align-items-center gap-3">
                            <a href="login.php" class="theme-text text-decoration-none fw-800 small text-uppercase" style="letter-spacing:1px; opacity:0.8;">Login</a>
                            <a href="register.php" class="btn btn-ghost-luxe btn-sm px-4 rounded-pill d-none d-lg-block">Register</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <div class="neon-wave"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const themeToggle = document.getElementById('themeToggle');
        function updateThemeIcon(theme) {
            const moon = themeToggle.querySelector('.fa-moon');
            const sun = themeToggle.querySelector('.fa-sun');
            if (theme === 'dark') { moon.style.display = 'none'; sun.style.display = 'inline-block'; }
            else { moon.style.display = 'inline-block'; sun.style.display = 'none'; }
        }
        updateThemeIcon(document.documentElement.getAttribute('data-theme') || 'dark');

        themeToggle.addEventListener('click', () => {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeIcon(newTheme);
        });

        // Wishlist AJAX Helper
        function toggleWishlist(productId, btn) {
            fetch('add_to_wishlist.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'product_id=' + productId
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    const icon = btn.querySelector('i');
                    if (data.action === 'added') {
                        icon.classList.remove('fa-regular');
                        icon.classList.add('fa-solid');
                    } else {
                        icon.classList.remove('fa-solid');
                        icon.classList.add('fa-regular');
                    }
                    location.reload(); // Quick refresh to update badge
                } else if (data.status === 'error') {
                   // alert(data.message);
                }
            });
        }
    </script>

    <main class="flex-grow-1">
