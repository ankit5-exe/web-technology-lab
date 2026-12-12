<?php
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/layout.php';
require __DIR__ . '/includes/db.php';
require_login();
$conn = db_connect();
$id = (int) ($_GET['id'] ?? 0);

$stmt = $conn->prepare('SELECT * FROM orders WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
if (!$order) {
    header('Location: admin.php');
    exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    foreach (['customer_name', 'email', 'mobile', 'address', 'status'] as $field) {
        $order[$field] = post_value($field);
    }
    $errors = validate_customer($order);
    if (!in_array($order['status'], STATUSES, true)) {
        $errors[] = 'Select a status.';
    }
    if (!$errors) {
        // UPDATE
        $stmt = $conn->prepare('UPDATE orders SET customer_name = ?, email = ?, mobile = ?, address = ?, status = ? WHERE id = ?');
        $stmt->bind_param('sssssi', $order['customer_name'], $order['email'], $order['mobile'],
            $order['address'], $order['status'], $id);
        $stmt->execute();
        header('Location: admin.php');
        exit;
    }
}
page_header('Edit Order');
?>
<h2 class="section-title">Edit Order <?= $id ?></h2>
<?php if ($errors) show_errors($errors); ?>
<form class="contact-form narrow" method="post" action="edit_order.php?id=<?= $id ?>">
  <input type="hidden" name="token" value="<?= e(csrf_token()) ?>">
  <label for="customer_name">Full Name</label>
  <input type="text" id="customer_name" name="customer_name" value="<?= e($order['customer_name']) ?>" required>
  <label for="email">Email</label>
  <input type="email" id="email" name="email" value="<?= e($order['email']) ?>" required>
  <label for="mobile">Mobile Number</label>
  <input type="tel" id="mobile" name="mobile" value="<?= e($order['mobile']) ?>" required>
  <label for="address">Address</label>
  <textarea id="address" name="address" rows="4" required><?= e($order['address']) ?></textarea>
  <label for="status">Status</label>
  <select id="status" name="status">
    <?php foreach (STATUSES as $status): ?>
      <option<?= $order['status'] === $status ? ' selected' : '' ?>><?= $status ?></option>
    <?php endforeach; ?>
  </select>
  <button type="submit" class="btn full">Save changes</button>
</form>
<?php page_footer(); ?>
