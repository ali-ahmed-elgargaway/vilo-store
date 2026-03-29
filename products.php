<?php 
require_once 'db.php'; 
include 'header.php'; 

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

<div class="container pb-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-5 border-bottom pb-3">
        <div class="d-flex flex-column flex-md-row align-items-md-center gap-3">
            <h1 class="display-5 fw-bold theme-text m-0">
                <?php echo isset($_GET['search']) ? "Results for: " . htmlspecialchars($_GET['search']) : "All Products"; ?>
            </h1>
            <a href="crud.php" class="btn btn-warning btn-sm">
                <i class="fa-solid fa-crown me-2"></i>CRUD Admin
            </a>
        </div>
        <div class="d-flex flex-wrap gap-2 mt-3 mt-md-0 pb-2">
            <a href="products.php" class="btn btn-sm <?php echo !isset($_GET['category']) ? 'btn-primary' : 'btn-outline-primary'; ?> rounded-pill px-3">All</a>
            <?php 
            $cat_stmt = $conn->query("SELECT DISTINCT category FROM products");
            while($c = $cat_stmt->fetch()): 
                $active = (isset($_GET['category']) && $_GET['category'] == $c['category']) ? 'btn-primary' : 'btn-outline-primary';
            ?>
                <a href="products.php?category=<?php echo urlencode($c['category']); ?>" class="btn btn-sm <?php echo $active; ?> rounded-pill px-3"><?php echo $c['category']; ?></a>
            <?php endwhile; ?>
        </div>
    </div>

    <div class="row g-4">
        <?php 
        $query = "SELECT * FROM products";
        $params = [];

        if (isset($_GET['search'])) {
            $query .= " WHERE name LIKE ? OR category LIKE ?";
            $params = ["%".$_GET['search']."%", "%".$_GET['search']."%"];
        } elseif (isset($_GET['category'])) {
            $query .= " WHERE category = ?";
            $params = [$_GET['category']];
        }

        $stmt = $conn->prepare($query);
        $stmt->execute($params);
        $products = $stmt->fetchAll();

        if (count($products) > 0) {
            foreach($products as $product) {
                $fav = in_wishlist($conn, $product['id']);
        ?>
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <div class="card product-card h-100 position-relative">
                        <button onclick="toggleWishlist(<?php echo $product['id']; ?>, this)" class="btn btn-link position-absolute top-0 end-0 p-3 wishlist-btn theme-text" title="Wishlist">
                            <i class="<?php echo $fav ? 'fa-solid' : 'fa-regular'; ?> fa-heart fa-lg"></i>
                        </button>
                        <a href="product.php?id=<?php echo $product['id']; ?>" class="text-decoration-none">
                            <img src="<?php echo $product['image']; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        </a>
                        <div class="card-body card-body-custom">
                            <span class="badge bg-primary bg-opacity-10 text-primary mb-2 align-self-start fw-bold text-uppercase"><?php echo htmlspecialchars($product['category']); ?></span>
                            <h5 class="card-title fw-bold mb-3">
                                <a href="product.php?id=<?php echo $product['id']; ?>" class="theme-text text-decoration-none"><?php echo htmlspecialchars($product['name']); ?></a>
                            </h5>
                            
                            <div class="mt-auto d-flex justify-content-between align-items-center border-top border-white border-opacity-10 pt-3">
                                <span class="fw-bold text-primary">$<?php echo $product['price']; ?></span>
                                <form action="add_to_cart.php" method="POST" class="m-0">
                                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                    <input type="hidden" name="return_url" value="products.php">
                                    <button type="submit" class="btn btn-primary btn-sm rounded-circle" style="width: 35px; height: 35px; min-width: 0; padding: 0 !important; display: flex; align-items: center; justify-content: center;"><i class="fa-solid fa-cart-plus small"></i></button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
        <?php 
            }
        } else {
            echo "<div class='col-12 text-center theme-text py-5'><i class='fa-solid fa-box-open fa-4x mb-4 opacity-25'></i><p class='lead'>No products available.</p></div>";
        }
        ?>
    </div>
</div>

<?php include 'footer.php'; ?>
