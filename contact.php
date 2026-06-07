<?php
require_once __DIR__ . '/includes/header.php';
?>
<main class="container" style="padding:40px 0;">
  <section class="section-heading">
    <h1>Contact Us</h1>
    <p>Have a question or want to place an order? Reach out to Champaran Organics.</p>
  </section>
  <section class="newsletter-card" style="padding:36px;">
    <div>
      <h2>Email</h2>
      <p>info@champaranorganics.com</p>
    </div>
    <div>
      <h2>Phone</h2>
      <p>+91 98765 43210</p>
    </div>
  </section>
  <section class="newsletter-card" style="padding:36px; margin-top:24px;">
    <div>
      <h2>Send a message</h2>
      <p>Fill out the form below and we’ll get back to you as soon as possible.</p>
    </div>
    <form class="newsletter-form" action="#" method="post">
      <input type="text" name="name" placeholder="Your name" aria-label="Your name">
      <input type="email" name="email" placeholder="Your email" aria-label="Your email">
      <textarea name="message" rows="5" placeholder="Your message" aria-label="Your message" style="border:1px solid var(--border);border-radius:18px;padding:16px;font-family:inherit;"></textarea>
      <button class="btn btn-primary" type="submit">Send Message</button>
    </form>
  </section>
</main>
<?php
require_once __DIR__ . '/includes/footer.php';
?>