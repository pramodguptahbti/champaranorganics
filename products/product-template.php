<?php
require_once __DIR__ . '/../includes/header.php';
$products = require __DIR__ . '/../includes/products.php';

if (empty($productSlug) || !isset($products[$productSlug])) {
    header("Location: {$base}/products/");
    exit;
}

$product = $products[$productSlug];
?>
<main class="container" style="padding:40px 0;">
  <article class="product-hero">
    <?php if (!empty($product['image'])): ?>
      <div class="product-hero-image">
        <img src="<?php echo $base; ?>/images/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
      </div>
    <?php endif; ?>
    <h1><?php echo htmlspecialchars($product['name']); ?></h1>
    <p><strong><?php echo htmlspecialchars($product['short_description']); ?></strong></p>
    <section class="meta">
      <p><strong>Price:</strong> ₹<?php echo number_format($product['price']); ?> / <?php echo htmlspecialchars($product['unit']); ?></p>
      <p><strong>Quantity:</strong> 250g / 500g / 1kg available</p>
      <p><strong>Ingredients:</strong> 100% organic product sourced from Champaran.</p>
    </section>
    <section class="product-actions">
      <form method="post" action="<?php echo $base; ?>/cart.php" class="cart-form">
        <input type="hidden" name="action" value="add">
        <input type="hidden" name="slug" value="<?php echo htmlspecialchars($product['slug']); ?>">
        <label>Quantity
          <input type="number" name="quantity" value="1" min="1">
        </label>
        <button class="btn btn-primary" type="submit">Add to Cart</button>
      </form>
    </section>
    <section class="details">
      <h2>About this product</h2>
      <p><?php echo htmlspecialchars($product['description']); ?></p>
    </section>
  </article>
</main>
<?php
require_once __DIR__ . '/../includes/footer.php';
?>
