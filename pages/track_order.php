<?php
require_once '../includes/db.php'; 
include '../includes/header.php'; 

$order = null;
$items = [];
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['order_id'];
    $email = $_POST['email'];
    
    $stmt = $conn->prepare("SELECT * FROM orders WHERE id = ? AND email = ?");
    $stmt->execute([$id, $email]);
    $order = $stmt->fetch();
    
    if ($order) {
        $item_stmt = $conn->prepare("SELECT oi.*, p.name, p.image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
        $item_stmt->execute([$id]);
        $items = $item_stmt->fetchAll();
    } else {
        $error = "Order not found. Please check your order ID and email.";
    }
}
?>

<div class="container pb-5 fade-in-up">
    <div class="d-flex align-items-center mb-5 border-bottom pb-3">
        <h1 class="display-5 fw-bold text-dark m-0"><i class="fa-solid fa-truck me-3 text-primary"></i>Track Order</h1>
    </div>
    
    <?php if ($error): ?>
        <div class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger p-4 rounded-3 text-center">
            <i class="fa-solid fa-circle-exclamation me-2"></i><?php echo $error; ?>
        </div>
    <?php elseif ($order): ?>
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden mb-4">
            <div class="card-body p-4">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5 class="text-muted mb-2">Order ID</h5>
                        <p class="fw-bold text-dark">#<?php echo $order['id']; ?></p>
                    </div>
                    <div class="col-md-6">
                        <h5 class="text-muted mb-2">Order Date</h5>
                        <p class="fw-bold text-dark"><?php echo date('M j, Y', strtotime($order['created_at'])); ?></p>
                    </div>
                </div>
                
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5 class="text-muted mb-2">Status</h5>
                        <span class="badge bg-success fs-6"><?php echo ucfirst($order['status']); ?></span>
                    </div>
                    <div class="col-md-6">
                        <h5 class="text-muted mb-2">Total</h5>
                        <p class="fw-bold text-primary">$<?php echo number_format($order['total'], 2); ?></p>
                    </div>
                </div>
                
                <div class="mb-4">
                    <h5 class="text-muted mb-2">Shipping Address</h5>
                    <p class="text-dark"><?php echo htmlspecialchars($order['address']); ?></p>
                </div>
            </div>
        </div>
        
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="card-body p-4">
                <h5 class="mb-4">Order Items</h5>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $item): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="<?php echo $item['image']; ?>" style="width: 50px; height: 50px; object-fit: cover;" class="rounded me-3">
                                            <span><?php echo htmlspecialchars($item['name']); ?></span>
                                        </div>
                                    </td>
                                    <td>$<?php echo number_format($item['price'], 2); ?></td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="card-body p-5 text-center">
                <i class="fa-solid fa-search fa-4x text-muted mb-4"></i>
                <h4 class="text-dark mb-3">Track Your Order</h4>
                <p class="text-muted mb-4">Enter your order ID and email to track your order status.</p>
                
                <form method="POST" class="max-width-500 mx-auto">
                    <div class="mb-3">
                        <label class="form-label">Order ID</label>
                        <input type="text" name="order_id" class="form-control" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-custom btn-lg w-100">
                        <i class="fa-solid fa-search me-2"></i>Track Order
                    </button>
                </form>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
