<?php
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/layout.php';
require __DIR__ . '/includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contact.html');
    exit;
}
$name    = post_value('name');
$email   = post_value('email');
$message = post_value('message');

$errors = [];
if (!valid_name($name)) {
    $errors[] = 'Enter a valid name.';
}
if (!valid_email($email)) {
    $errors[] = 'Enter a valid email address.';
}
if (strlen($message) < 10 || strlen($message) > 1000) {
    $errors[] = 'Message must be 10 to 1000 characters.';
}

if (!$errors) {
    $conn = db_connect();
    $stmt = $conn->prepare('INSERT INTO messages (name, email, message) VALUES (?, ?, ?)');
    $stmt->bind_param('sss', $name, $email, $message);
    $stmt->execute();
}

page_header('Contact');
if ($errors) {
    show_errors($errors);
    echo '<a href="contact.html" onclick="history.back(); return false;">Go back</a>';
} else {
    echo '<p class="message good">Thank you, ' . e($name) . '. Your message has been received.</p>';
}
page_footer();
