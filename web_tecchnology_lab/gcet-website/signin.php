<?php
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/layout.php';
start_session();

// Only this account can sign in. The password is stored as a hash, not as plain text.
const LOGIN_EMAIL = 'abc123@gmail.com';
const LOGIN_HASH  = '$2y$10$Qm7rT2xLk9VdNw4sHc8aPezxscqY.l9X95VA/GRpVSYtQmRZ2f3hW';

$error = '';
$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = post_value('username');
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

    if ($username === LOGIN_EMAIL && password_verify($password, LOGIN_HASH)) {
        session_regenerate_id(true);
        $_SESSION['user'] = $username;
        header('Location: dashboard.php');
        exit;
    }
    $error = 'Wrong username or password.';
}

page_header('Sign In', 'Student Portal', 'signin.php');
?>

<div class="login-box">
  <h2>Student Sign In</h2>
  <?php if ($error): ?>
    <p class="message error" role="alert"><?= e($error) ?></p>
  <?php endif; ?>
  <form action="signin.php" method="post">
    <label for="username">Email</label>
    <input type="email" id="username" name="username" value="<?= e($username) ?>" required>

    <label for="password">Password</label>
    <input type="password" id="password" name="password" required>

    <button type="submit">Sign In</button>
  </form>
</div>

<?php page_footer(); ?>
