<?php

require_once __DIR__ . '/../includes/header.php';

if (is_post()) {

    verify_csrf();

    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {

        flash('error', 'Please fill in all fields.');

    } else {

        $stmt = $pdo->prepare("
            SELECT *
            FROM users
            WHERE email = ?
            LIMIT 1
        ");

        $stmt->execute([$email]);

        $user = $stmt->fetch();

        if (
            !$user ||
            !verify_password($password, $user['password'])
        ) {

            flash('error', 'Invalid login credentials.');

        } else {

            $_SESSION['user'] = $user;

            flash('success', 'Login successful.');

            redirect(role_dashboard($user['role']));
        }
    }
}

?>

<div class="auth-page">

    <div class="auth-container">

        <!-- LEFT SIDE -->
        <div class="auth-side">

            <div class="auth-overlay"></div>

            <div class="auth-side-content">

                <h1>
                    Welcome Back
                </h1>

                <p>
                    Login to continue shopping, manage your products,
                    and track your orders on Marketwave.
                </p>

                <div class="auth-points">
                    <span>✔ Secure login system</span>
                    <span>✔ Trusted multi-vendor marketplace</span>
                    <span>✔ Fast and seamless shopping</span>
                </div>

            </div>

        </div>

        <!-- RIGHT SIDE -->
        <div class="auth-form-area">

            <div class="auth-form-wrap">

                <h2>Login</h2>

                <p class="muted">
                    Access your Marketwave account
                </p>

                <form method="post">

                    <?php echo csrf_field(); ?>

                    <div class="form-group">

                        <label>Email Address</label>

                        <input
                            type="email"
                            name="email"
                            placeholder="Enter your email"
                            required
                        >

                    </div>

                    <div class="form-group">

                        <label>Password</label>

                        <input
                            type="password"
                            name="password"
                            placeholder="Enter your password"
                            required
                        >

                    </div>

                    <button 
                        type="submit"
                        class="auth-submit-btn"
                    >
                        Login
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>