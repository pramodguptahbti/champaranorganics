<?php
require_once __DIR__ . '/../includes/header.php';
$products = require __DIR__ . '/../includes/products.php';
?>
<main class="container" style="padding:40px 0;">
  <section class="section-heading">
    <h1>Shop Champaran Organics</h1>
    <p>Explore our organic collection of traditional gur, oils, honey, spices and seeds.</p>
  </section>

  <div class="product-grid">
    <?php foreach ($products as $slug => $product): ?>
      <a class="product-card" href="<?php echo $base; ?>/products/<?php echo htmlspecialchars($slug); ?>.php">
        <?php if (!empty($product['image'])): ?>
          <img src="<?php echo $base; ?>/images/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
        <?php endif; ?>
        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
        <p><?php echo htmlspecialchars($product['short_description']); ?></p>
        <p><strong>Price:</strong> ₹<?php echo number_format($product['price']); ?> / <?php echo htmlspecialchars($product['unit']); ?></p>
      </a>
    <?php endforeach; ?>
  </div>
</main>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>