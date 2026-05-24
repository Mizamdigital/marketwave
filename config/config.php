<?php
//step 3: it load env settings and converts them to constants


declare(strict_types=1);

$envpath = __DIR__ . '/env.php';
if (!file_exists($envpath)) {
    die("Missing config/env.php file.");
}

$config = require $envpath;
define('APP_NAME', trim($config['app_name']));
define('APP_URL', trim($config['app_url']));
define('PAYSTACK_PUBLIC_KEY', trim($config['paystack_public_key']));
define('PAYSTACK_SECRET_KEY', trim($config['paystack_secret_key']));
define('DEVELOPER_TOKEN', trim($config['developer_token']));
date_default_timezone_set('Africa/Lagos');
