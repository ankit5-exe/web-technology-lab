<?php
function page_header($title)
{
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ShopEase - <?= e($title) ?></title>
  <link rel="stylesheet" href="style.css">
  <script src="theme.js"></script>
</head>
<body>
  <header class="navbar">
    <a href="index.html" class="logo">Shop<span>Ease</span></a>
    <form class="search-bar" onsubmit="return false;">
      <input type="text" id="searchInput" placeholder="Search for products, brands and more">
      <button type="button" id="searchBtn">Search</button>
    </form>
    <nav class="nav-links">
      <a href="index.html">Home</a>
      <a href="products.html">Products</a>
      <a href="about.html">About</a>
      <a href="contact.html">Contact</a>
      <a href="cart.html" class="cart-link">Cart <span id="cartCount" class="badge">0</span></a>
      <a href="admin.php">Admin</a>
    </nav>
  </header>
  <main class="container">
<?php
}

function page_footer()
{
    ?>
  </main>
  <footer class="footer">
    <p>&copy; 2026 ShopEase. All rights reserved.</p>
  </footer>
  <div id="toast" class="toast"></div>
  <script src="script.js"></script>
</body>
</html>
<?php
}

function show_errors($errors)
{
    echo '<ul class="message bad">';
    foreach ($errors as $error) {
        echo '<li>' . e($error) . '</li>';
    }
    echo '</ul>';
}
