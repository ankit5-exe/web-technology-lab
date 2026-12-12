<?php
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/layout.php';

// GET: the coupon code arrives in the URL from the cart page
$coupon = isset($_GET['coupon']) && $_GET['coupon'] === 'SAVE10' ? 'SAVE10' : '';
page_header('Checkout');
?>
<h2 class="section-title">Checkout</h2>
<form class="contact-form narrow" method="post" action="process_order.php">
  <?php if ($coupon): ?><p>Coupon SAVE10 applied: 10% off.</p><?php endif; ?>
  <input type="hidden" name="coupon" value="<?= e($coupon) ?>">
  <input type="hidden" name="cart" id="cartData">

  <label for="customer_name">Full Name</label>
  <input type="text" id="customer_name" name="customer_name" required>

  <label for="email">Email</label>
  <input type="email" id="email" name="email" required>

  <label for="mobile">Mobile Number</label>
  <input type="tel" id="mobile" name="mobile" pattern="[6-9][0-9]{9}" required>

  <label for="address">Delivery Address</label>
  <textarea id="address" name="address" rows="4" minlength="10" maxlength="300" required></textarea>

  <p>Payment: Cash on delivery</p>
  <button type="submit" class="btn full">Place Order</button>
</form>
<script>
  document.getElementById('cartData').value = localStorage.getItem('shopease_cart') || '[]';
</script>
<?php page_footer(); ?>
