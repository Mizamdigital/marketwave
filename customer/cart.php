<?php
require_once __DIR__.'/../includes/header.php';
require_role('customer');

$stmt = $pdo->prepare(
    "SELECT p.*, c.id AS cart_id, c.quantity
     FROM cart_items c
     JOIN products p ON p.id = c.product_id
     WHERE c.user_id = ?"
);

$stmt->execute([current_user()['id']]);
$items = $stmt->fetchAll();

$total = 0;
?>

<section class="dashboard">
    <?php require __DIR__.'/sidebar.php'; ?>

    <div>
        <h1>Your Cart</h1>

        <div class="card">

            <?php if($items): ?>

                <?php foreach($items as $item): ?>

                    <?php
                        $lineTotal = (float)$item['price'] * (int)$item['quantity'];
                        $total += $lineTotal;
                    ?>

                    <div class="cart-item">
                        <img src="<?php echo APP_URL . '/' . e($item['image_path']); ?>" 
                             alt="<?php echo e($item['name']); ?>">

                        <div>
                            <strong><?php echo e($item['name']); ?></strong>

                            <p class="muted">
                                Quantity: <?php echo (int)$item['quantity']; ?> ×
                                <?php money((float)$item['price']); ?>
                            </p>
                        </div>

                        <strong><?php money($lineTotal); ?></strong>
                    </div>

                <?php endforeach; ?>

                <h2>Total: <?php money($total); ?></h2>

                <a class="btn" href="<?php echo APP_URL; ?>/checkout/start.php">
                    Proceed to checkout
                </a>

            <?php else: ?>
                <p>Your cart is empty.</p>
            <?php endif; ?>

        </div>
    </div>
</section>

<?php require_once __DIR__.'/../includes/footer.php'; ?>