<?php
 
include_once __DIR__ . '/includes/header.php';

$stmt = $pdo->query("
    SELECT 
        p.*, 
        u.name AS vendor_name 
    FROM products p 
    JOIN users u 
        ON u.id = p.vendor_id 
    WHERE p.status = 'active' 
    ORDER BY p.created_at DESC
");

$products = $stmt->fetchAll();

?>

<section class="shop-section">

    <div class="shop-header">

        <div>
            <h1>Shop Products</h1>

            <p class="muted">
                Discover products uploaded by trusted and approved vendors
            </p>
        </div>

    </div>

    <?php if ($products): ?>

    <div class="product-grid">

        <?php foreach ($products as $product): ?>

        <article class="product-card">

            <div class="product-image-wrap">

                <img 
                    src="<?php echo APP_URL ?>/<?php echo e($product['image_path']) ?>" 
                    alt="<?php echo e($product['name']) ?>"
                >

            </div>

            <div class="product-content">

                <span class="vendor-badge">
                    <?php echo e($product['vendor_name']) ?>
                </span>

                <h3>
                    <?php echo e($product['name']) ?>
                </h3>

                <p class="price">
                    <?php echo money((float)$product['price']) ?>
                </p>

                <a 
                    class="btn small"
                    href="<?php echo APP_URL ?>/products/view.php?id=<?php echo (int)$product['id'] ?>"
                >
                    View Product
                </a>

            </div>

        </article>

        <?php endforeach; ?>

    </div>

    <?php else: ?>

    <div class="empty-state">
        <h3>No Products Yet</h3>

        <p>
            Products uploaded by vendors will appear here.
        </p>
    </div>

    <?php endif; ?>

</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>