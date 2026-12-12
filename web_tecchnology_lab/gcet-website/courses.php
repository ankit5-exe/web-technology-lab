<?php
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/layout.php';
require_login();
page_header('Courses', 'Student Portal', 'courses.php', true);
?>

<div class="container">

  <h2>My Courses</h2>
  <div class="box">
    <h3>Web Development</h3>
    <p>Introduction to programming with HTML, CSS and JavaScript.</p>
  </div>
  <div class="box">
    <h3>Mathematics-III</h3>
    <p>Engineering mathematics and basic mathematical concepts.</p>
  </div>
  <div class="box">
    <h3>OOPs with C++</h3>
    <p>Object oriented programming in C++.</p>
  </div>
  <div class="box">
    <h3>Digital System Design</h3>
    <p>Basics of digital system design.</p>
  </div>

</div>

<?php page_footer(); ?>
