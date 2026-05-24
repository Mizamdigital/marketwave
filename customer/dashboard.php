<?php
require_once __DIR__ . '/../includes/header.php';
require_role('customer');
?>

<section class="dashboard">
    <?php require __DIR__ .'/sidebar.php'; ?>
    <div>
        <h1> Customer Dashboard </h1>
        <div class="grid">
            <div class="card">
                <h3>Shop Products</h3>
                <p> Browse products upload by vendors. </p>
                <a href="<?php echo APP_URL ?>/shop.php" class="btn small">Shop Now</a>
            </div>

            <div class="card">
                <h3> My Cart</h3>
                <p>View items in my cart</p>
                <a href="<?php echo APP_URL ?>/customer/cart.php" class="btn small">View Cart</a>
            </div>

            <div class="card">
                <h3> My Order</h3>
                <p>Track paid, pending and failed orders</p>
                <a href="<?php echo APP_URL ?>/customer/orders.php" class="btn small">View Orders</a>
            </div>
        </div>
    </div>

</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>