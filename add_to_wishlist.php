<?php
session_start();
require_once 'db.php';

header('Content-Type: application/json');

if (!isset($_POST['product_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Product ID is missing']);
    exit;
}

$product_id = (int)$_POST['product_id'];
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

if ($user_id) {
    // Check if it's already in the database
    $stmt = $conn->prepare("SELECT id FROM favorites WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$user_id, $product_id]);
    $favorite = $stmt->fetch();

    if ($favorite) {
        $stmt = $conn->prepare("DELETE FROM favorites WHERE id = ?");
        $stmt->execute([$favorite['id']]);
        echo json_encode(['status' => 'success', 'action' => 'removed']);
    } else {
        $stmt = $conn->prepare("INSERT INTO favorites (user_id, product_id) VALUES (?, ?)");
        $stmt->execute([$user_id, $product_id]);
        echo json_encode(['status' => 'success', 'action' => 'added']);
    }
} else {
    // Session-based wishlist for guests
    if (!isset($_SESSION['wishlist'])) {
        $_SESSION['wishlist'] = [];
    }

    if (in_array($product_id, $_SESSION['wishlist'])) {
        $_SESSION['wishlist'] = array_diff($_SESSION['wishlist'], [$product_id]);
        echo json_encode(['status' => 'success', 'action' => 'removed']);
    } else {
        $_SESSION['wishlist'][] = $product_id;
        echo json_encode(['status' => 'success', 'action' => 'added']);
    }
}
?>
