<?php
// Prices are checked here because values sent by the browser can be changed.
// Keep this list the same as PRODUCTS in script.js.
const PRODUCTS = [
    1 => ['name' => 'Wireless Headphones', 'price' => 1999],
    2 => ['name' => 'Smart Watch Series X', 'price' => 3499],
    3 => ['name' => 'Bluetooth Speaker', 'price' => 1299],
    4 => ['name' => 'Portable Power Bank', 'price' => 999],
    5 => ['name' => 'Classic Denim Jacket', 'price' => 1799],
    6 => ['name' => 'Running Sneakers', 'price' => 2299],
    7 => ['name' => 'Cotton Casual Shirt', 'price' => 699],
    8 => ['name' => 'Leather Backpack', 'price' => 1499],
    9 => ['name' => 'Ceramic Dinner Set', 'price' => 1899],
    10 => ['name' => 'Memory Foam Pillow', 'price' => 799],
    11 => ['name' => 'LED Table Lamp', 'price' => 599],
    12 => ['name' => 'Aroma Candle Set', 'price' => 499],
    13 => ['name' => 'Vitamin C Face Serum', 'price' => 649],
    14 => ['name' => 'Matte Lipstick Combo', 'price' => 449],
    15 => ['name' => 'Herbal Shampoo', 'price' => 349],
    16 => ['name' => 'Sunscreen SPF 50', 'price' => 399],
];
const STATUSES = ['Pending', 'Shipped', 'Delivered', 'Cancelled'];

session_start();

// Escape output (prevents XSS)
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Trimmed text from $_POST with HTML tags removed
function post_value($key)
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim(strip_tags($value)) : '';
}

function valid_name($name)
{
    return preg_match("/^[A-Za-z][A-Za-z .']{1,59}$/", $name) === 1;
}

function valid_email($email)
{
    return strlen($email) <= 100 && filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Used when placing an order and when the admin edits one
function validate_customer($c)
{
    $errors = [];
    if (!valid_name($c['customer_name'])) {
        $errors[] = 'Enter a valid name (letters and spaces).';
    }
    if (!valid_email($c['email'])) {
        $errors[] = 'Enter a valid email address.';
    }
    if (!preg_match('/^[6-9][0-9]{9}$/', $c['mobile'])) {
        $errors[] = 'Mobile number must be 10 digits and start with 6, 7, 8 or 9.';
    }
    if (strlen($c['address']) < 10 || strlen($c['address']) > 300) {
        $errors[] = 'Address must be 10 to 300 characters.';
    }
    return $errors;
}

function require_login()
{
    if (empty($_SESSION['user'])) {
        header('Location: signin.php');
        exit;
    }
}

function csrf_token()
{
    if (empty($_SESSION['token'])) {
        $_SESSION['token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['token'];
}

function check_csrf()
{
    if (!hash_equals(csrf_token(), post_value('token'))) {
        exit('Invalid request. Go back, refresh and try again.');
    }
}
