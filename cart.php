<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$products = require __DIR__ . '/includes/products.php';
$cart = $_SESSION['cart'] ?? [];
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $slug = $_POST['slug'] ?? '';
    $quantity = (int) ($_POST['quantity'] ?? 1);
    if ($quantity < 1) {
        $quantity = 1;
    }

    if ($action === 'add' && isset($products[$slug])) {
        if (isset($cart[$slug])) {
            $cart[$slug] += $quantity;
        } else {
            $cart[$slug] = $quantity;
        }
        $_SESSION['cart'] = $cart;
        $message = 'Product added to cart.';
    }

    if ($action === 'update' && isset($products[$slug])) {
        if ($quantity > 0) {
            $cart[$slug] = $quantity;
        } else {
            unset($cart[$slug]);
        }
        $_SESSION['cart'] = $cart;
        $message = 'Cart updated.';
    }

    if ($action === 'remove' && isset($cart[$slug])) {
        unset($cart[$slug]);
        $_SESSION['cart'] = $cart;
        $message = 'Item removed from cart.';
    }

    if ($action === 'clear') {
        $cart = [];
        $_SESSION['cart'] = $cart;
        $message = 'Cart cleared.';
    }
}

$_SESSION['cart'] = $cart;

require_once __DIR__ . '/includes/header.php';

$total = 0;
foreach ($cart as $slug => $qty) {
    if (isset($products[$slug])) {
        $total += $products[$slug]['price'] * $qty;
    }
}
?>
<main class="container" style="padding:40px 0;">
  <section class="section-heading">
    <h1>Your Cart</h1>
    <p>Review your selected products and proceed to checkout.</p>
  </section>
  <?php if ($message): ?>
    <div class="notice"><?php echo htmlspecialchars($message); ?></div>
  <?php endif; ?>
  <?php if (empty($cart)): ?>
    <div class="empty-cart">
      <p>Your cart is empty.</p>
      <a class="btn btn-primary" href="<?php echo $base; ?>/products/">Continue shopping</a>
    </div>
  <?php else: ?>
    <div class="cart-table">
      <div class="cart-row cart-header">
        <div>Product</div>
        <div>Price</div>
        <div>Qty</div>
        <div>Subtotal</div>
        <div></div>
      </div>
      <?php foreach ($cart as $slug => $qty):
          if (!isset($products[$slug])) {
              continue;
          }
          $item = $products[$slug];
          $subtotal = $item['price'] * $qty;
      ?>
        <div class="cart-row">
          <div>
            <strong><?php echo htmlspecialchars($item['name']); ?></strong>
            <div class="cart-meta"><?php echo htmlspecialchars($item['unit']); ?></div>
          </div>
          <div>₹<?php echo number_format($item['price']); ?></div>
          <div>
            <form method="post" action="<?php echo $base; ?>/cart.php" class="cart-form-inline">
              <input type="hidden" name="action" value="update">
              <input type="hidden" name="slug" value="<?php echo htmlspecialchars($slug); ?>">
              <input type="number" name="quantity" value="<?php echo $qty; ?>" min="1">
              <button class="btn btn-secondary" type="submit">Update</button>
            </form>
          </div>
          <div>₹<?php echo number_format($subtotal); ?></div>
          <div>
            <form method="post" action="<?php echo $base; ?>/cart.php">
              <input type="hidden" name="action" value="remove">
              <input type="hidden" name="slug" value="<?php echo htmlspecialchars($slug); ?>">
              <button class="btn btn-tertiary" type="submit">Remove</button>
            </form>
          </div>
        </div>
      <?php endforeach; ?>
      <div class="cart-row cart-total">
        <div colspan="3">Total</div>
        <div><strong>₹<?php echo number_format($total); ?></strong></div>
        <div></div>
      </div>
    </div>
    <div class="cart-actions">
      <form method="post" action="<?php echo $base; ?>/cart.php">
        <input type="hidden" name="action" value="clear">
        <button class="btn btn-tertiary" type="submit">Clear Cart</button>
      </form>
      <div>
        <a class="btn btn-secondary" href="<?php echo $base; ?>/products/">Continue shopping</a>
        <a class="btn btn-primary" href="<?php echo $base; ?>/checkout.php">Proceed to Checkout</a>
      </div>
    </div>
  <?php endif; ?>
</main>
<?php
require_once __DIR__ . '/includes/footer.php';
?>
