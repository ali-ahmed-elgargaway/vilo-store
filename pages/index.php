<?php 
require_once '../includes/db.php'; 
include '../includes/header.php'; 

// Helper to check wishlist
function in_wishlist($conn, $product_id) {
    if (isset($_SESSION['user_id'])) {
        $stmt = $conn->prepare("SELECT COUNT(*) FROM favorites WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$_SESSION['user_id'], $product_id]);
        return $stmt->fetchColumn() > 0;
    }
    return isset($_SESSION['wishlist']) && in_array($product_id, $_SESSION['wishlist']);
}
?>

<section class="hero-section py-5 text-center">
    <div class="container py-5">
        <h1 class="display-3 fw-bold mb-4" style="background: var(--neon-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">VILO SHOP</h1>
        <p class="lead mb-5 theme-muted mx-auto" style="max-width: 600px;">Experience the ultimate shopping journey with our premium collections and exclusive artistic products.</p>
        <div class="d-flex justify-content-center gap-3">
            <a href="products.php" class="btn btn-primary btn-lg px-5 py-3 rounded-pill">Explore Now</a>
            <a href="login.php" class="btn btn-outline-primary btn-lg px-5 py-3 rounded-pill">Join Us</a>
        </div>
    </div>
</section>

<div class="container pb-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <h2 class="fw-bold mb-0 theme-text">Featured Products</h2>
        <a href="products.php" class="text-primary text-decoration-none fw-bold">View All <i class="fa-solid fa-arrow-right ms-2"></i></a>
    </div>

    <div class="row g-4">
        <?php
        $stmt = $conn->query("SELECT * FROM products LIMIT 8");
        while($product = $stmt->fetch()):
            $fav = in_wishlist($conn, $product['id']);
        ?>
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="card product-card position-relative">
                    <button onclick="toggleWishlist(<?php echo $product['id']; ?>, this)" class="btn btn-link position-absolute top-0 end-0 p-3 wishlist-btn theme-text" title="Wishlist">
                        <i class="<?php echo $fav ? 'fa-solid' : 'fa-regular'; ?> fa-heart fa-xl"></i>
                    </button>
                    <a href="product.php?id=<?php echo $product['id']; ?>" class="text-decoration-none theme-text">
                        <img src="<?php echo $product['image']; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>">
                    </a>
                    <div class="card-body d-flex flex-column p-4">
                        <span class="badge bg-primary bg-opacity-10 text-primary mb-2 small fw-bold text-uppercase w-fit"><?php echo htmlspecialchars($product['category']); ?></span>
                        <h5 class="card-title fw-bold mb-2 h6">
                            <a href="product.php?id=<?php echo $product['id']; ?>" class="theme-text text-decoration-none"><?php echo htmlspecialchars($product['name']); ?></a>
                        </h5>
                        
                        <div class="mt-auto d-flex justify-content-between align-items-center pt-3 border-top border-white border-opacity-10">
                            <span class="fw-bold text-primary">$<?php echo $product['price']; ?></span>
                            
                            <form action="../includes/add_to_cart.php" method="POST" class="m-0">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <input type="hidden" name="return_url" value="index.php">
                                <button type="submit" class="btn btn-primary btn-sm p-2 rounded-circle" style="width: 35px; height: 35px; min-width: 0; padding: 0 !important; display: flex; align-items: center; justify-content: center;">
                                    <i class="fa-solid fa-cart-plus small"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
