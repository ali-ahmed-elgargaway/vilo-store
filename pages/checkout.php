<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?error=Dear customer, please login or register to place your order.");
    exit;
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? '';

// Total Calculation
$cart_stmt = $conn->query("SELECT cart.quantity, products.price FROM cart INNER JOIN products ON cart.product_id = products.id");
$cart_items = $cart_stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($cart_items) == 0) { header("Location: index.php"); exit; }

$total = 0;
foreach($cart_items as $item) { $total += $item['price'] * $item['quantity']; }
$promo = isset($_REQUEST['promo']) ? $_REQUEST['promo'] : '';
if ($promo === 'KING10') { $total *= 0.9; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_stmt = $conn->prepare("INSERT INTO orders (firstname, lastname, email, address, total) VALUES (?, ?, ?, ?, ?)");
    $order_stmt->execute([$_POST['firstname'], $_POST['lastname'], $_POST['email'], $_POST['address'], $total]);
    $conn->query("TRUNCATE TABLE cart");
    header("Location: index.php?msg=Order placed successfully!"); exit;
}

include '../includes/header.php'; 
?>

<style>
    .checkout-card-img {
        background-color: #1a2238; /* Navy background similar to screenshot */
        border-radius: 20px;
        overflow: hidden;
        border: none;
    }
    .checkout-header-img {
        background-color: #8367c7; /* Purple background from screenshot */
        padding: 25px;
        display: flex;
        align-items: center;
        gap: 15px;
        color: white;
    }
    .checkout-header-img h2 {
        font-size: 1.5rem;
        font-weight: 700;
        margin: 0;
    }
    .checkout-body-img {
        padding: 40px;
    }
    .section-title-img {
        font-size: 1.25rem;
        font-weight: 700;
        color: white;
        margin-bottom: 25px;
        border-bottom: 1px solid rgba(255,255,255,0.2);
        padding-bottom: 10px;
        display: inline-block;
        width: 100%;
    }
    .img-form-label {
        color: white;
        font-weight: 600;
        margin-bottom: 8px;
        display: block;
    }
    .img-input {
        background-color: #111827 !important; /* Darker input bg */
        border: none !important;
        border-radius: 12px !important;
        padding: 15px 20px !important;
        color: white !important;
        margin-bottom: 25px;
    }
    .img-input::placeholder {
        color: rgba(255,255,255,0.3);
    }
    .btn-confirm-img {
        background-color: #1a8a5f !important; /* Green from screenshot */
        color: white !important;
        border-radius: 50px !important;
        padding: 18px !important;
        font-weight: 700 !important;
        width: 100%;
        font-size: 1.1rem;
        text-transform: uppercase;
        margin-top: 20px;
        border: none !important;
        box-shadow: 0 4px 15px rgba(0,0,0,0.3);
    }
    .btn-confirm-img:hover {
        background-color: #156d4b !important;
        transform: translateY(-2px);
    }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <a href="cart.php" class="text-decoration-none theme-muted mb-4 d-inline-block">
                <i class="fa-solid fa-arrow-left me-2"></i>Back to Cart
            </a>

            <div class="checkout-card-img shadow-2xl">
                <!-- Header Purple -->
                <div class="checkout-header-img">
                    <i class="fa-solid fa-shield-halved fa-2x"></i>
                    <h2>Secure Checkout</h2>
                </div>

                <!-- Body Navy -->
                <div class="checkout-body-img">
                    <form action="checkout.php" method="POST">
                        <input type="hidden" name="promo" value="<?php echo htmlspecialchars($promo); ?>">

                        <!-- Customer Information Section -->
                        <div class="section-title-img">Customer Information</div>
                        
                        <label class="img-form-label">First Name</label>
                        <input type="text" name="firstname" class="form-control img-input" required value="<?php echo explode(' ', $user_name)[0]; ?>">

                        <label class="img-form-label">Last Name</label>
                        <input type="text" name="lastname" class="form-control img-input" required value="<?php echo explode(' ', $user_name)[1] ?? ''; ?>">

                        <label class="img-form-label">Email Address</label>
                        <input type="email" name="email" class="form-control img-input" required>

                        <!-- Shipping Details Section -->
                        <div class="section-title-img mt-4">Shipping Details</div>

                        <label class="img-form-label">Delivery Address</label>
                        <textarea name="address" class="form-control img-input" rows="4" required></textarea>

                        <button type="submit" class="btn btn-confirm-img">
                            CONFIRM & PLACE ORDER
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
