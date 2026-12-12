<?php
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/layout.php';

const LOGIN_EMAIL = 'abc123@gmail.com';
const LOGIN_HASH  = '$2y$10$Qm7rT2xLk9VdNw4sHc8aPezxscqY.l9X95VA/GRpVSYtQmRZ2f3hW';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    if (post_value('email') === LOGIN_EMAIL && password_verify($password, LOGIN_HASH)) {
        session_regenerate_id(true);
        $_SESSION['user'] = LOGIN_EMAIL;
        header('Location: admin.php');
        exit;
    }
    $error = 'Wrong username or password.';
}
page_header('Admin Sign In');
?>
<h2 class="section-title">Admin Sign In</h2>
<form class="contact-form narrow" method="post" action="signin.php">
  <?php if ($error): ?><p class="message bad"><?= e($error) ?></p><?php endif; ?>
  <label for="email">Email</label>
  <input type="email" id="email" name="email" required>
  <label for="password">Password</label>
  <input type="password" id="password" name="password" required>
  <button type="submit" class="btn full">Sign In</button>
</form>
<?php page_footer(); ?>
