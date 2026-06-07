<?php
require_once __DIR__ . '/includes/header.php';
?>
<main>
  <section class="hero">
    <div class="hero-content container">
      <div>
        <span class="eyebrow">100% certified organic from Champaran</span>
        <h1>Pure, chemical-free foods from Champaran, Bihar</h1>
        <p>Champaran Organics brings traditional gur, mustard oil, raw honey, turmeric and seeds from village farms directly to your kitchen.</p>
        <div class="hero-actions">
          <a class="btn btn-primary" href="<?php echo $base; ?>/products/">Shop Now</a>
          <a class="btn btn-secondary" href="<?php echo $base; ?>/about.php">Our Story</a>
        </div>
      </div>
      <div class="hero-banner">
        <div class="hero-card">
          <span>Featured product</span>
          <h2>Organic Jaggery</h2>
          <p>Soft, unrefined gur with natural minerals and caramel sweetness.</p>
          <a class="btn btn-tertiary" href="<?php echo $base; ?>/products/jaggery.php">Buy Now</a>
        </div>
      </div>
    </div>
  </section>

  <section class="trust-bar container">
    <div>Authentic Champaran sourcing</div>
    <div>Small-batch processing</div>
    <div>Zero chemicals, no preservatives</div>
  </section>

  <section class="collections container">
    <div class="section-heading">
      <h2>Shop by Collection</h2>
      <p>Explore our core categories for healthy pantry essentials.</p>
    </div>
    <div class="category-grid">
      <article class="category-card">
        <h3>Gur & Sugars</h3>
        <p>Organic jaggery, jaggery powder and desi khandsari.</p>
      </article>
      <article class="category-card">
        <h3>Oils</h3>
        <p>Cold-pressed mustard oil for everyday cooking.</p>
      </article>
      <article class="category-card">
        <h3>Honey</h3>
        <p>Raw, unprocessed honey straight from local hives.</p>
      </article>
      <article class="category-card">
        <h3>Spices & Seeds</h3>
        <p>Turmeric and organic seeds sourced with care.</p>
      </article>
    </div>
  </section>

  <section class="product-showcase container">
    <div class="section-heading">
      <h2>Featured Products</h2>
      <p>Our most-loved organic essentials for daily cooking.</p>
    </div>
    <div class="product-grid">
      <a class="product-card" href="<?php echo $base; ?>/products/jaggery.php">
        <h3>Organic Jaggery</h3>
        <p>Rich in minerals and made using traditional slow-cook methods.</p>
      </a>
      <a class="product-card" href="<?php echo $base; ?>/products/mustard-oil.php">
        <h3>Organic Mustard Oil</h3>
        <p>Cold-pressed and aromatic for authentic Indian flavor.</p>
      </a>
      <a class="product-card" href="<?php echo $base; ?>/products/raw-honey.php">
        <h3>Raw Honey</h3>
        <p>Unfiltered honey with natural floral sweetness.</p>
      </a>
    </div>
  </section>

  <section class="about container">
    <div class="section-heading">
      <h2>Why Champaran Organics</h2>
      <p>We preserve traditional farming and transparent sourcing, delivering authentic organic food with every order.</p>
    </div>
    <div class="about-grid">
      <div class="info-card">
        <h3>Pure Ingredients</h3>
        <p>Only organic ingredients, no additives and no synthetic chemicals.</p>
      </div>
      <div class="info-card">
        <h3>Family Farming</h3>
        <p>Partnering with Champaran farmers to support sustainable livelihoods.</p>
      </div>
      <div class="info-card">
        <h3>Traditional Quality</h3>
        <p>Products are prepared using age-old methods for real flavor.</p>
      </div>
    </div>
  </section>

  <section class="newsletter container">
    <div class="newsletter-card">
      <div>
        <h2>Stay updated</h2>
        <p>Sign up for new product launches, farmer stories and organic recipes.</p>
      </div>
      <form class="newsletter-form" action="#" method="post">
        <input type="email" placeholder="Enter your email" aria-label="Email address">
        <button class="btn btn-primary" type="submit">Subscribe</button>
      </form>
    </div>
  </section>
</main>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
