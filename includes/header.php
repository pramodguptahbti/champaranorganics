<?php
// Load config
$config = require __DIR__ . '/config.php';
$DEV = $config['dev'] ?? false;
$SITE_NAME = $config['site_name'] ?? 'Site';
$base = $config['base'] ?? '';

if ($DEV) {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$cartCount = 0;
if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $quantity) {
        $cartCount += (int) $quantity;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Champaran Organics</title>
  <link rel="stylesheet" href="<?php echo $base; ?>/css/style.css">
</head>
<body>
  <header class="site-header">
    <div class="container">
      <a class="brand" href="<?php echo $base ?: '/'; ?>">
        <img class="brand-logo" src="<?php echo $base; ?>/images/logo.svg" alt="<?php echo htmlspecialchars($SITE_NAME); ?> logo">
        <span><?php echo htmlspecialchars($SITE_NAME); ?></span>
      </a>
      <nav class="nav">
        <a href="<?php echo $base ?: '/'; ?>">Home</a>
        <a href="<?php echo $base; ?>/products/">Shop</a>
        <a href="<?php echo $base; ?>/about.php">About</a>
        <a href="<?php echo $base; ?>/contact.php">Contact</a>
        <a href="<?php echo $base; ?>/cart.php">
          Cart<?php if ($cartCount > 0): ?>
            <span class="cart-badge"><?php echo $cartCount; ?></span>
          <?php endif; ?>
        </a>
      </nav>
    </div>
  </header>
