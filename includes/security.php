<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
   session_set_cookie_params([
      'lifetime' => 0,
      'path' => '/',
      'httponly' => true,
      'samesite' => 'Lax',
      'secure' => false,

   ]);
   session_start();
}

function csrf_token(): string
{
   if (empty($_SESSION['csrf_token'])) {
      $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
   }
   return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
   return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') . '">';
}

function verify_csrf(): void
{
   if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $postedToken = $_POST['csrf_token'] ?? '';

      if (!hash_equals($_SESSION['csrf_token'] ?? '', $postedToken)) {
         http_response_code(419);
         die('Invalid token. Refresh the page and try again.');
      }
   }
}

function secure_password(string $password): string
{
   return password_hash($password, PASSWORD_DEFAULT);
}

function verify_password(string $password, string $hash): bool
{
   return password_verify($password, $hash);
}
