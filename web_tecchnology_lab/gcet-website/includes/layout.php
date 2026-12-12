<?php
// Same header, navigation and footer as the HTML pages
function page_header($title, $subtitle, $active = '', $portal = false)
{
    $links = $portal
        ? ['dashboard.php' => 'Dashboard', 'timetable.php' => 'Time Table', 'result.php' => 'Result',
           'courses.php' => 'Courses', 'admin_admissions.php' => 'Manage Admissions', 'logout.php' => 'Sign Out']
        : ['index.html' => 'Home', 'about.html' => 'About', 'faculty.html' => 'Faculty',
           'students.html' => 'Students', 'gallery.html' => 'Photo Gallery',
           'admission.html' => 'Admission Form', 'signin.php' => 'Sign In'];
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($title) ?> - GCET Jammu</title>
  <link rel="stylesheet" href="style.css">
  <script src="theme.js"></script>
</head>
<body>

<header>
  <a class="brand" href="index.html">
    <img src="images/logo.jpg" alt="GCET Jammu logo">
    <h1>Government College of Engineering &amp; Technology, Jammu</h1>
  </a>
  <p><?= e($subtitle) ?></p>
</header>

<nav>
<?php foreach ($links as $url => $label): ?>
    <a href="<?= $url ?>"<?= $url === $active ? ' class="active"' : '' ?>><?= $label ?></a>
<?php endforeach; ?>
</nav>
<?php
}

function page_footer()
{
    ?>

<footer>
  <p>Government College of Engineering &amp; Technology, Jammu</p>
  <p>Email: college@gmail.com | Phone: 9876543210</p>
</footer>

</body>
</html>
<?php
}
