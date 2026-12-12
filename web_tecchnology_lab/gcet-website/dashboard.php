<?php
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/layout.php';
require_login();
page_header('Dashboard', 'Student Dashboard', 'dashboard.php', true);
?>

<div class="container">

  <h2>Welcome, Student</h2>

  <div class="box">
    <h3>Personal Details</h3>
    <p><b>Name:</b> Ankit Gouria</p>
    <p><b>Roll Number:</b> 2512014</p>
    <p><b>Branch:</b> Computer Science</p>
    <p><b>Semester:</b> 3rd Semester</p>
  </div>

  <div class="box">
    <h3>Course Attendance</h3>
    <table class="center">
      <tr><th>Course</th><th>Attendance</th></tr>
      <tr><td>Web Technology</td><td>85%</td></tr>
      <tr><td>Mathematics</td><td>78%</td></tr>
      <tr><td>OOPs with C++</td><td>82%</td></tr>
      <tr><td>Digital System Design</td><td>90%</td></tr>
    </table>
  </div>

</div>

<?php page_footer(); ?>
