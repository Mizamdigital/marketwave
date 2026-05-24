<?php 
// step6:layout files so every pages shares same layout


require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/security.php';

$user = current_user();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?php echo APP_URL ?>/assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <a href ="<?php echo APP_URL?>/index.php" class= "brand">
            <img src="<?php echo APP_URL ?>/assets/img/logo.svg" alt="Marketwave logo">
            <span>Marketwave</span>
        </a>
        <button class="menu-btn" id="menuBtn">&#9776;</button>

        <nav id="mainnav">
            <a href="<?php echo APP_URL ?>/shop.php">Shop</a>
            <?php if ($user): ?>
                <a href="<?php echo APP_URL ?>/<?= role_dashboard($user['role'])?>">Dashboard</a>
                <a href="<?php echo APP_URL ?>/auth/logout.php">Logout</a>
            <?php else: ?>
                <a href="<?php echo APP_URL ?>/auth/login.php">Login</a>
                <a href="<?php echo APP_URL ?>/auth/register.php">Get Started</a>
                <?php endif; ?>
        </nav>
    </header>    
    <main>
        <?php if ($msg = flash('success')):?>
            <div class="alert success"><?= e($msg) ?></div>
        <?php endif; ?>

        <?php if ($msg = flash('error')):?>
            <div class="alert error"><?= e($msg) ?></div>
        <?php endif; ?>


       