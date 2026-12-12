<?php
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/layout.php';
require __DIR__ . '/includes/db.php';
require_login();
$conn = db_connect();
// READ
$orders   = $conn->query('SELECT * FROM orders ORDER BY id DESC')->fetch_all(MYSQLI_ASSOC);
$messages = $conn->query('SELECT * FROM messages ORDER BY id DESC')->fetch_all(MYSQLI_ASSOC);
page_header('Admin');
?>
<h2 class="section-title">Orders</h2>
<p><a href="logout.php">Sign Out</a></p>
<?php if (!$orders): ?>
  <p>No orders yet.</p>
<?php else: ?>
  <div class="table-scroll">
    <table>
      <tr><th>ID</th><th>Customer</th><th>Contact</th><th>Address</th><th>Items</th><th>Total</th><th>Status</th><th>Actions</th></tr>
      <?php foreach ($orders as $o): ?>
        <tr>
          <td><?= (int) $o['id'] ?></td>
          <td><?= e($o['customer_name']) ?></td>
          <td><?= e($o['email']) ?><br><?= e($o['mobile']) ?></td>
          <td><?= e($o['address']) ?></td>
          <td><?= e($o['items']) ?></td>
          <td>Rs. <?= number_format($o['total']) ?></td>
          <td><?= e($o['status']) ?></td>
          <td>
            <a href="edit_order.php?id=<?= (int) $o['id'] ?>">Edit</a>
            <form method="post" action="delete_order.php" onsubmit="return confirm('Delete this order?');">
              <input type="hidden" name="id" value="<?= (int) $o['id'] ?>">
              <input type="hidden" name="token" value="<?= e(csrf_token()) ?>">
              <button type="submit" class="remove-btn">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
<?php endif; ?>

<h2 class="section-title">Contact Messages</h2>
<?php if (!$messages): ?><p>No messages yet.</p><?php endif; ?>
<?php foreach ($messages as $m): ?>
  <div class="about-card message-card">
    <h3><?= e($m['name']) ?></h3>
    <p><?= e($m['email']) ?></p>
    <p><?= nl2br(e($m['message'])) ?></p>
  </div>
<?php endforeach; ?>
<?php page_footer(); ?>
