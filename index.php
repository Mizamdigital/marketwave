<?php require_once __DIR__ . '/includes/header.php'; ?>

<section class="hero">

    <!-- Background Video -->
    <video autoplay muted loop playsinline class="hero-video">
        <source src="<?php echo APP_URL ?>/assets/img/hero.mp4" type="video/mp4">
    </video>

    <!-- Dark Overlay -->
    <div class="hero-overlay"></div>

    <!-- Hero Content -->
    <div class="hero-content">
        <h1>Marketwave Multi-Vendor <br> E-Commerce Platform</h1>

        <p>
            Connect with trusted vendors, discover quality products, and shop seamlessly all in one place.
            Marketwave empowers businesses to grow while giving customers a smooth and secure shopping experience.
        </p>

        <div class="hero-buttons">
            <a class="btn" href="<?php echo APP_URL ?>/shop.php">Start Shopping Now</a>
            <a class="btn secondary" href="<?php echo APP_URL ?>/auth/register.php">Create Account</a>
        </div>
    </div>

</section>

<section>
    <h2>How the site functions</h2>
    <p class="muted">
        Customers buy products, vendors manage products, and admins approve vendors
    </p>
    <div class="grid">
        <div class="card">
            <h3>Customers</h3>
            <p>Create a profile, browse products, and add items to their cart pay securely and track orders</p>
        </div>
        <div class="card">
            <h3>Vendors</h3>
            <p>Register as a vendor, wait for admin approval, then upload and manage products</p>
        </div>

        <div class="card">
            <h3>Admin</h3>
            <p>Approve vendors, monitor users, review orders, and control access to vendors and products</p>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<!-- step 7: page content runs (frontend) 
SIMPLE WAY TO REMEMBER

👉 Always this order:

Database
→ Env
→ Config
→ DB connection
→ Functions
→ Header/Footer
→ Pages

when building any PHP app:

Always ask:
1. What data do I need to store / where dose data come from? (Database)
2. What settings do I need /where are settings stored? (Env)
3. who loads them and how do I access them? (Config)
4. How do I connect to the database / who connects db? (DB connection)
5. who uses them? pages, functions, etc (Functions)
-->