<?php
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/layout.php';
require_login();
page_header('Time Table', 'Student Portal', 'timetable.php', true);
?>

<div class="container">

  <h2>Time Table</h2>
  <div class="table-scroll">
    <table class="center">
      <tr>
        <th>Day</th><th>9:00-10:00</th><th>10:00-11:00</th><th>11:00-12:00</th><th>12:00-1:00</th>
        <th>1:00-2:00</th><th>2:00-3:00</th><th>3:00-4:00</th><th>4:00-5:00</th>
      </tr>
      <tr>
        <td><b>Monday</b></td>
        <td>Digital System Design</td>
        <td>Web Technology</td>
        <td>Entrepreneurship<br>DSD</td>
        <td>OOPS</td>
        <td class="break" rowspan="5">BREAK</td>
        <td>Mathematics-III</td>
        <td colspan="2">DSD<br>Career Counselling</td>
      </tr>
      <tr>
        <td><b>Tuesday</b></td>
        <td>Entrepreneurship</td>
        <td>Web Technology</td>
        <td>Digital System Design</td>
        <td>Mathematics-III</td>
        <td colspan="3">OOPS Lab<br>Web Technology Lab</td>
      </tr>
      <tr>
        <td><b>Wednesday</b></td>
        <td>MOOC</td>
        <td>OOPS</td>
        <td>Cyber Ethics</td>
        <td>Digital System Design</td>
        <td colspan="3">OOPS Lab<br>Web Technology Lab</td>
      </tr>
      <tr>
        <td><b>Thursday</b></td>
        <td>Mathematics-III<br>Entrepreneurship</td>
        <td>Cyber Ethics</td>
        <td>Web Technology</td>
        <td>OOPS</td>
        <td>Entrepreneurship</td>
        <td colspan="2">DSD<br>Career Counselling</td>
      </tr>
      <tr>
        <td><b>Friday</b></td>
        <td>OOPS<br>Web Technology</td>
        <td>Mathematics-III</td>
        <td>Entrepreneurship</td>
        <td>Web Technology<br>Mathematics-III</td>
        <td>Digital System Design<br>OOPS</td>
        <td>Departmental Activities</td>
        <td>Library</td>
      </tr>
    </table>
  </div>

</div>

<?php page_footer(); ?>
