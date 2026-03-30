<?php 
require_once '../includes/db.php'; 
include '../includes/header.php'; 

$wishlist_products = [];
if (isset($_SESSION['user_id'])) {
    $stmt = $conn->prepare("SELECT p.* FROM products p JOIN favorites f ON p.id = f.product_id WHERE f.user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $wishlist_products = $stmt->fetchAll();
} else {
    if (isset($_SESSION['wishlist']) && count($_SESSION['wishlist']) > 0) {
        $ids = implode(',', array_map('intval', $_SESSION['wishlist']));
        $stmt = $conn->query("SELECT * FROM products WHERE id IN ($ids)");
        $wishlist_products = $stmt->fetchAll();
    }
}
?>

<div class="container pb-5">
    <div class="d-flex justify-content-between align-items-center mb-5 border-bottom pb-3">
        <h1 class="display-5 fw-bold theme-text m-0">My Wishlist</h1>
        <p class="theme-muted mb-0"><?php echo count($wishlist_products); ?> items saved</p>
    </div>

    <div class="row g-4">
        <?php if (count($wishlist_products) > 0): ?>
            <?php foreach($wishlist_products as $product): ?>
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="card product-card position-relative">
                        <button onclick="toggleWishlist(<?php echo $product['id']; ?>, this)" class="btn btn-link position-absolute top-0 end-0 p-3 wishlist-btn theme-text" title="Remove from Wishlist">
                            <i class="fa-solid fa-heart fa-xl"></i>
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
                                    <input type="hidden" name="return_url" value="wishlist.php">
                                    <button type="submit" class="btn btn-primary btn-sm px-3 rounded-pill">Add to Cart</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center theme-text py-5">
                <i class="fa-solid fa-heart-crack fa-4x mb-4 opacity-25"></i>
                <p class="lead">Your wishlist is empty.</p>
                <a href="products.php" class="btn btn-primary mt-3 px-5 py-2 rounded-pill">Explore Products</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
