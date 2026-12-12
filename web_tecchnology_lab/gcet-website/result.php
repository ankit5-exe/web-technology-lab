<?php
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/layout.php';
require_login();
page_header('Result', 'Student Portal', 'result.php', true);
?>

<div class="container">

  <h2>My Result</h2>
  <div class="box">
    <table class="center">
      <tr><th>Subject</th><th>Marks</th><th>Grade</th></tr>
      <tr><td>Web Development</td><td>85</td><td>A</td></tr>
      <tr><td>Mathematics</td><td>78</td><td>B+</td></tr>
      <tr><td>OOPs with C++</td><td>82</td><td>A</td></tr>
      <tr><td>Digital System Design</td><td>90</td><td>A+</td></tr>
    </table>
    <h3>Overall CGPA: 8.2</h3>
  </div>

</div>

<?php page_footer(); ?>
