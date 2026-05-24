<?php
require_once __DIR__ . '/../includes/header.php';

verify_csrf();

if (is_post()) {

    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $phone = trim($_POST['phone'] ?? '');
    $role = $_POST['role'] ?? 'customer';
    $password = $_POST['password'] ?? '';
    $address = trim($_POST['address'] ?? '');

    /* =========================
       VALIDATION
    ========================= */

    if (
        !$name ||
        !$email ||
        !$password ||
        !in_array($role, ['customer', 'vendor'], true)
    ) {

        flash('error', 'Please complete all required fields');
        redirect('auth/register.php');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        flash('error', 'Enter a valid email address');
        redirect('auth/register.php');
    }

    if (strlen($password) < 8) {

        flash('error', 'Password must be at least 8 characters');
        redirect('auth/register.php');
    }

    /* =========================
       CHECK EMAIL
    ========================= */

    $check = $pdo->prepare("
        SELECT id
        FROM users
        WHERE email = ?
        LIMIT 1
    ");

    $check->execute([$email]);

    if ($check->fetch()) {

        flash('error', 'Email already exists');
        redirect('auth/register.php');
    }

    /* =========================
       CREATE ACCOUNT
    ========================= */

    $status = $role === 'vendor'
        ? 'pending'
        : 'active';

    $stmt = $pdo->prepare("
        INSERT INTO users(
            name,
            email,
            phone,
            password,
            role,
            status,
            address
        )
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    $created = $stmt->execute([
        $name,
        $email,
        $phone,
        secure_password($password),
        $role,
        $status,
        $address
    ]);

    if (!$created) {

        flash('error', 'Account creation failed.');
        redirect('auth/register.php');
    }

    /* =========================
       SUCCESS MESSAGE
    ========================= */

    if ($role === 'vendor') {

        flash(
            'success',
            'Vendor account created successfully. Wait for admin approval before selling.'
        );

    } else {

        flash(
            'success',
            'Customer account created successfully. You can now login.'
        );
    }

    redirect('auth/login.php');
}
?>

<div class="auth-page">

    <div class="auth-container">

        <!-- LEFT SIDE -->
        <div class="auth-side">

            <div class="auth-overlay"></div>

            <div class="auth-side-content">

                <h1>
                    Join Marketwave
                </h1>

                <p>
                    Discover products from trusted vendors or start selling
                    your own products on a modern multi-vendor marketplace.
                </p>

                <div class="auth-points">
                    <span>✔ Secure shopping experience</span>
                    <span>✔ Trusted marketplace</span>
                    <span>✔ Fast account setup</span>
                </div>

            </div>

        </div>

        <!-- RIGHT SIDE -->
        <div class="auth-form-area">

            <div class="auth-form-wrap">

                <h2>Create Account</h2>

                <p class="muted">
                    Customers can start shopping immediately
                </p>

                <form action="" method="post">

                    <?php echo csrf_field(); ?>

                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="name" required>
                    </div>

                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" required>
                    </div>

                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="text" name="phone" required>
                    </div>

                    <div class="form-group">
                        <label>Account Type</label>

                        <select name="role" required>
                            <option value="customer">Customer</option>
                            <option value="vendor">Vendor</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Address / Business Location</label>
                        <textarea name="address"></textarea>
                    </div>

                    <div class="form-group">
                        <label>Password</label>

                        <input
                            type="password"
                            name="password"
                            required
                            minlength="8">
                    </div>

                    <button class="auth-submit-btn" type="submit">
                        Create Account
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>