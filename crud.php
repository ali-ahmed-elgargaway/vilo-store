<?php
session_start();
require_once 'db.php';

// Handle CRUD operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create':
                $name = $_POST['name'];
                $price = $_POST['price'];
                $category = $_POST['category'];
                $description = $_POST['description'];
                $image = $_POST['image'];
                
                $stmt = $conn->prepare("INSERT INTO products (name, price, category, description, image) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$name, $price, $category, $description, $image]);
                $success = "Product created successfully!";
                break;
                
            case 'update':
                $id = $_POST['id'];
                $name = $_POST['name'];
                $price = $_POST['price'];
                $category = $_POST['category'];
                $description = $_POST['description'];
                $image = $_POST['image'];
                
                $stmt = $conn->prepare("UPDATE products SET name=?, price=?, category=?, description=?, image=? WHERE id=?");
                $stmt->execute([$name, $price, $category, $description, $image, $id]);
                $success = "Product updated successfully!";
                break;
                
            case 'delete':
                $id = $_POST['id'];
                $stmt = $conn->prepare("DELETE FROM products WHERE id=?");
                $stmt->execute([$id]);
                $success = "Product deleted successfully!";
                break;
        }
    }
}

// Read all products
$products = $conn->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();

// Get single product for editing
$edit_product = null;
if (isset($_GET['edit'])) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_product = $stmt->fetch();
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
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fa-solid fa-crown me-2" style="color: var(--primary);"></i><span>KING</span>STORE
            </a>
            <div class="d-flex align-items-center gap-3">
                <a href="products.php" class="btn btn-outline-primary btn-sm">
                    <i class="fa-solid fa-store me-2"></i>View Products
                </a>
                <a href="auth.php?logout=1" class="btn btn-danger btn-sm">
                    <i class="fa-solid fa-right-from-bracket me-2"></i>Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="display-5 fw-bold theme-text">
                        <i class="fa-solid fa-crown me-2"></i>Product CRUD
                    </h1>
                    <div class="badge bg-success fs-6">
                        <i class="fa-solid fa-database me-1"></i>
                        <?php echo count($products); ?> Products
                    </div>
                </div>
                
                <?php if (isset($success)): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fa-solid fa-check-circle me-2"></i><?php echo $success; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- CREATE/UPDATE Form -->
                <div class="card mb-5 border-primary">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="fa-solid fa-<?php echo $edit_product ? 'edit' : 'plus-circle'; ?> me-2"></i>
                            <?php echo $edit_product ? 'Update Product' : 'Create New Product'; ?>
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="action" value="<?php echo $edit_product ? 'update' : 'create'; ?>">
                            <?php if ($edit_product): ?>
                                <input type="hidden" name="id" value="<?php echo $edit_product['id']; ?>">
                            <?php endif; ?>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label theme-text">
                                        <i class="fa-solid fa-tag me-1"></i>Product Name
                                    </label>
                                    <input type="text" name="name" class="form-control" required 
                                           value="<?php echo $edit_product['name'] ?? ''; ?>"
                                           placeholder="Enter product name">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label theme-text">
                                        <i class="fa-solid fa-dollar-sign me-1"></i>Price
                                    </label>
                                    <input type="number" name="price" step="0.01" class="form-control" required 
                                           value="<?php echo $edit_product['price'] ?? ''; ?>"
                                           placeholder="0.00">
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label theme-text">
                                        <i class="fa-solid fa-list me-1"></i>Category
                                    </label>
                                    <select name="category" class="form-control" required>
                                        <option value="">Select Category</option>
                                        <option value="Electronics" <?php echo ($edit_product['category'] ?? '') === 'Electronics' ? 'selected' : ''; ?>>Electronics</option>
                                        <option value="Fashion" <?php echo ($edit_product['category'] ?? '') === 'Fashion' ? 'selected' : ''; ?>>Fashion</option>
                                        <option value="Gaming" <?php echo ($edit_product['category'] ?? '') === 'Gaming' ? 'selected' : ''; ?>>Gaming</option>
                                        <option value="Furniture" <?php echo ($edit_product['category'] ?? '') === 'Furniture' ? 'selected' : ''; ?>>Furniture</option>
                                        <option value="Photography" <?php echo ($edit_product['category'] ?? '') === 'Photography' ? 'selected' : ''; ?>>Photography</option>
                                        <option value="Accessories" <?php echo ($edit_product['category'] ?? '') === 'Accessories' ? 'selected' : ''; ?>>Accessories</option>
                                        <option value="Wearables" <?php echo ($edit_product['category'] ?? '') === 'Wearables' ? 'selected' : ''; ?>>Wearables</option>
                                        <option value="Fitness" <?php echo ($edit_product['category'] ?? '') === 'Fitness' ? 'selected' : ''; ?>>Fitness</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label theme-text">
                                        <i class="fa-solid fa-image me-1"></i>Image URL
                                    </label>
                                    <input type="text" name="image" class="form-control" required 
                                           value="<?php echo $edit_product['image'] ?? ''; ?>"
                                           placeholder="https://example.com/image.jpg">
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label theme-text">
                                    <i class="fa-solid fa-align-left me-1"></i>Description
                                </label>
                                <textarea name="description" class="form-control" rows="3" required 
                                          placeholder="Enter product description"><?php echo $edit_product['description'] ?? ''; ?></textarea>
                            </div>
                            
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa-solid fa-<?php echo $edit_product ? 'save' : 'plus'; ?> me-2"></i>
                                    <?php echo $edit_product ? 'Update Product' : 'Create Product'; ?>
                                </button>
                                <?php if ($edit_product): ?>
                                    <a href="crud.php" class="btn btn-secondary">
                                        <i class="fa-solid fa-times me-2"></i>Cancel
                                    </a>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- READ - Products Table -->
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="fa-solid fa-table me-2"></i>All Products (READ)
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if (count($products) > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-dark table-hover">
                                    <thead>
                                        <tr>
                                            <th><i class="fa-solid fa-hashtag me-1"></i>ID</th>
                                            <th><i class="fa-solid fa-image me-1"></i>Image</th>
                                            <th><i class="fa-solid fa-tag me-1"></i>Name</th>
                                            <th><i class="fa-solid fa-list me-1"></i>Category</th>
                                            <th><i class="fa-solid fa-dollar-sign me-1"></i>Price</th>
                                            <th><i class="fa-solid fa-cogs me-1"></i>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($products as $product): ?>
                                            <tr>
                                                <td><span class="badge bg-primary"><?php echo $product['id']; ?></span></td>
                                                <td>
                                                    <img src="<?php echo $product['image']; ?>" 
                                                         alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                                         class="rounded" style="width: 60px; height: 60px; object-fit: cover;">
                                                </td>
                                                <td><?php echo htmlspecialchars($product['name']); ?></td>
                                                <td><span class="badge bg-info"><?php echo htmlspecialchars($product['category']); ?></span></td>
                                                <td><span class="text-success fw-bold">$<?php echo number_format($product['price'], 2); ?></span></td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <!-- UPDATE -->
                                                        <a href="?edit=<?php echo $product['id']; ?>" 
                                                           class="btn btn-sm btn-outline-warning" title="Update">
                                                            <i class="fa-solid fa-edit"></i>
                                                        </a>
                                                        <!-- DELETE -->
                                                        <form method="POST" style="display: inline;" 
                                                              onsubmit="return confirm('Are you sure you want to delete this product?')">
                                                            <input type="hidden" name="action" value="delete">
                                                            <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                                <i class="fa-solid fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center theme-text py-5">
                                <i class="fa-solid fa-inbox fa-4x mb-4 opacity-25"></i>
                                <p class="lead">No products found. Start by creating your first product!</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
