<?php
require_once __DIR__ . '/../includes/header.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare(
    "SELECT p.*, u.name AS vendor_name
    FROM products p
    JOIN users u ON u.id = p.vendor_id
    WHERE p.id = ? AND p.status = 'active' "
);

$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    flash('error', 'product not found');
    redirect('shop.php');
}

if (is_post()) {
    verify_csrf();
    require_login();

    if (current_user()['role'] !== 'customer') {
        flash('error', 'Only customer can add products to the cart');
        redirect("products/view.php?id=$id");
    }
    $quantity = max(1, (int)($_POST['quantity'] ?? 1));

    $stmt = $pdo->prepare(
        "INSERT INTO cart_items(user_id, product_id, quantity) 
         VALUES(?, ?, ?) 
         ON DUPLICATE 
         KEY UPDATE quantity = quantity + 
         VALUES(quantity)"
    );
    $stmt->execute([current_user()['id'], $id, $quantity]);
    flash('success', 'Product added to cart');
    redirect('customer/cart.php');
}

?>


<section class="section">
    <div class="grid" style="grid-template: 1fr 1fr;">
        <img class="hero-img" src="<?php echo APP_URL ?>/<?php echo e($product['image_path']) ?>" alt="<?php echo e($product['name']) ?>">
        <div>
            <h1><?php echo e($product['name']) ?></h1>
            <p class="muted">sold by <?php echo e($product['vendor_name']) ?></p>
        </div>
    </div>
</section>