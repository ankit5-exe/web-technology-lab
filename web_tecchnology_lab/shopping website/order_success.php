<?php
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/layout.php';

if (empty($_SESSION['order'])) {
    header('Location: index.html');
    exit;
}
$order = $_SESSION['order'];
// The order is saved, so empty the browser cart (before script.js counts it)
page_header('Order Placed');
?>
<script>localStorage.removeItem('shopease_cart');</script>
<div class="about-card narrow">
  <h3>Order placed successfully</h3>
  <p>Order number: <?= (int) $order['id'] ?></p>
  <p>Name: <?= e($order['customer_name']) ?></p>
  <p>Email: <?= e($order['email']) ?></p>
  <p>Mobile: <?= e($order['mobile']) ?></p>
  <p>Address: <?= e($order['address']) ?></p>
  <p>Items: <?= e($order['items']) ?></p>
  <p>Total: Rs. <?= number_format($order['total']) ?></p>
  <a href="products.html" class="btn">Continue Shopping</a>
</div>
<?php page_footer(); ?>
