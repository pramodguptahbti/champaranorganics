<?php
require_once __DIR__ . '/includes/header.php';
$products = require __DIR__ . '/includes/products.php';
$cart = $_SESSION['cart'] ?? [];
$total = 0;
foreach ($cart as $slug => $qty) {
    if (isset($products[$slug])) {
        $total += $products[$slug]['price'] * $qty;
    }
}
$errors = $_SESSION['checkout_errors'] ?? [];
unset($_SESSION['checkout_errors']);
?>
<main class="container" style="padding:40px 0;">
  <section class="section-heading">
    <h1>Checkout</h1>
    <p>Enter your billing details to place the order.</p>
  </section>
  <?php if (!empty($errors)): ?>
    <div class="notice notice-error">
      <ul>
        <?php foreach ($errors as $error): ?>
          <li><?php echo htmlspecialchars($error); ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>
  <?php if (empty($cart)): ?>
    <div class="empty-cart">
      <p>Your cart is empty. Add items before checking out.</p>
      <a class="btn btn-primary" href="<?php echo $base; ?>/products/">Shop now</a>
    </div>
  <?php else: ?>
    <div class="checkout-grid">
      <section class="checkout-form">
        <h2>Billing Details</h2>
        <form action="<?php echo $base; ?>/place_order.php" method="post">
          <label>Name <input type="text" name="name" required></label>
          <label>Email <input type="email" name="email" required></label>
          <label>Phone <input type="tel" name="phone" required></label>
          <label>Address <input type="text" name="address" required></label>
          <label>City <input type="text" name="city" required></label>
          <label>State <input type="text" name="state" required></label>
          <label>Pincode <input type="text" name="pincode" required></label>
          <label>Payment method
            <select name="payment_method" required>
              <option value="UPI">UPI</option>
              <option value="NetBanking">Net Banking</option>
              <option value="COD">Cash on Delivery</option>
            </select>
          </label>
          <label>Order notes <textarea name="notes" rows="4"></textarea></label>
          <button class="btn btn-primary" type="submit">Place Order</button>
        </form>
      </section>
      <aside class="order-summary">
        <h2>Order Summary</h2>
        <?php foreach ($cart as $slug => $qty):
            if (!isset($products[$slug])) continue;
            $item = $products[$slug];
            $subtotal = $item['price'] * $qty;
        ?>
          <div class="summary-item">
            <div><?php echo htmlspecialchars($item['name']); ?> x <?php echo $qty; ?></div>
            <div>₹<?php echo number_format($subtotal); ?></div>
          </div>
        <?php endforeach; ?>
        <div class="summary-total">
          <span>Total</span>
          <strong>₹<?php echo number_format($total); ?></strong>
        </div>
      </aside>
    </div>
  <?php endif; ?>
</main>
<?php
require_once __DIR__ . '/includes/footer.php';
?>
