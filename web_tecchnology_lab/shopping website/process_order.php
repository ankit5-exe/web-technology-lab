<?php
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/layout.php';
require __DIR__ . '/includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cart.html');
    exit;
}

$customer = [];
foreach (['customer_name', 'email', 'mobile', 'address'] as $field) {
    $customer[$field] = post_value($field);
}
$errors = validate_customer($customer);

// Rebuild the order using server prices
$cart = json_decode(is_string($_POST['cart'] ?? null) ? $_POST['cart'] : '', true);
$lines = [];
$subtotal = 0;
foreach (is_array($cart) ? $cart : [] as $row) {
    $id  = (int) ($row['id'] ?? 0);
    $qty = (int) ($row['qty'] ?? 0);
    if (isset(PRODUCTS[$id]) && $qty > 0 && $qty <= 100) {
        $lines[] = PRODUCTS[$id]['name'] . ' x ' . $qty;
        $subtotal += PRODUCTS[$id]['price'] * $qty;
    }
}
if (!$lines) {
    $errors[] = 'Your cart is empty.';
}

if (!$errors) {
    $delivery = $subtotal >= 499 ? 0 : 49;
    $discount = post_value('coupon') === 'SAVE10' ? (int) round($subtotal * 0.10) : 0;
    $total = $subtotal + $delivery - $discount;
    $items = implode(', ', $lines);

    // CREATE with a prepared statement
    $conn = db_connect();
    $stmt = $conn->prepare('INSERT INTO orders (customer_name, email, mobile, address, items, total) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('sssssi', $customer['customer_name'], $customer['email'], $customer['mobile'],
        $customer['address'], $items, $total);
    $stmt->execute();

    $_SESSION['order'] = $customer + ['id' => $conn->insert_id, 'items' => $items, 'total' => $total];
    header('Location: order_success.php'); // so refreshing does not order twice
    exit;
}

page_header('Checkout');
echo '<h2 class="section-title">Please correct these errors</h2>';
show_errors($errors);
echo '<a href="cart.html" onclick="history.back(); return false;">Go back</a>';
page_footer();
