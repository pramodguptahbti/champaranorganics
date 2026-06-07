<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$products = require __DIR__ . '/includes/products.php';
$cart = $_SESSION['cart'] ?? [];

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($cart)) {
    header('Location: ' . ($base ?: '/') . 'checkout.php');
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');
$city = trim($_POST['city'] ?? '');
$state = trim($_POST['state'] ?? '');
$pincode = trim($_POST['pincode'] ?? '');
$payment_method = trim($_POST['payment_method'] ?? '');
$notes = trim($_POST['notes'] ?? '');

$errors = [];
if ($name === '') { $errors[] = 'Name is required.'; }
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = 'Valid email is required.'; }
if ($phone === '') { $errors[] = 'Phone is required.'; }
if ($address === '') { $errors[] = 'Address is required.'; }
if ($city === '') { $errors[] = 'City is required.'; }
if ($state === '') { $errors[] = 'State is required.'; }
if ($pincode === '') { $errors[] = 'Pincode is required.'; }
if ($payment_method === '') { $errors[] = 'Payment method is required.'; }

if (!empty($errors)) {
    $_SESSION['checkout_errors'] = $errors;
    header('Location: ' . ($base ?: '/') . 'checkout.php');
    exit;
}

$orderItems = [];
$total = 0;
foreach ($cart as $slug => $qty) {
    if (!isset($products[$slug])) {
        continue;
    }
    $item = $products[$slug];
    $subtotal = $item['price'] * $qty;
    $total += $subtotal;
    $orderItems[] = [
        'name' => $item['name'],
        'qty' => $qty,
        'price' => $item['price'],
        'subtotal' => $subtotal,
    ];
}

$_SESSION['cart'] = [];

require_once __DIR__ . '/includes/header.php';
?>
<main class="container" style="padding:40px 0;">
  <section class="section-heading">
    <h1>Thank you for your order</h1>
    <p>Your order has been received successfully. We will contact you soon to confirm the details.</p>
  </section>
  <section class="order-summary" style="margin-top:24px;">
    <h2>Order details</h2>
    <div class="summary-box">
      <div><strong>Name:</strong> <?php echo htmlspecialchars($name); ?></div>
      <div><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></div>
      <div><strong>Phone:</strong> <?php echo htmlspecialchars($phone); ?></div>
      <div><strong>Address:</strong> <?php echo htmlspecialchars($address . ', ' . $city . ', ' . $state . ' - ' . $pincode); ?></div>
      <div><strong>Payment:</strong> <?php echo htmlspecialchars($payment_method); ?></div>
      <?php if ($notes): ?>
        <div><strong>Notes:</strong> <?php echo htmlspecialchars($notes); ?></div>
      <?php endif; ?>
    </div>
    <div class="summary-box" style="margin-top:20px;">
      <h3>Items</h3>
      <?php foreach ($orderItems as $item): ?>
        <div class="summary-item">
          <span><?php echo htmlspecialchars($item['name']); ?> x <?php echo $item['qty']; ?></span>
          <span>₹<?php echo number_format($item['subtotal']); ?></span>
        </div>
      <?php endforeach; ?>
      <div class="summary-total">
        <strong>Order Total</strong>
        <strong>₹<?php echo number_format($total); ?></strong>
      </div>
    </div>
    <a class="btn btn-primary" href="<?php echo $base; ?>/products/">Continue shopping</a>
  </section>
</main>
<?php
require_once __DIR__ . '/includes/footer.php';
?>
