<?php
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/layout.php';
require __DIR__ . '/includes/db.php';

// Opening this page directly sends the visitor to the form
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: admission.html');
    exit;
}

$student = read_student();
$errors  = validate_student($student);

// Other form fields: validated and displayed, but not part of the database table
$dob     = post_value('dob');
$address = post_value('address');
$hobbies = isset($_POST['hobbies']) && is_array($_POST['hobbies'])
    ? array_intersect($_POST['hobbies'], ['sports', 'music', 'reading', 'coding'])
    : [];

$date = DateTime::createFromFormat('Y-m-d', $dob);
if (!$date || $date->format('Y-m-d') !== $dob || $dob > date('Y-m-d')) {
    $errors[] = 'Enter a valid date of birth.';
}
if ($address === '') {
    $errors[] = 'Address is required.';
}

// CREATE: insert with a prepared statement (prevents SQL injection)
if (!$errors) {
    $conn = db_connect();
    try {
        $stmt = $conn->prepare('INSERT INTO admissions (student_name, roll_number, email, mobile, course, gender) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('ssssss', $student['student_name'], $student['roll_number'], $student['email'],
            $student['mobile'], $student['course'], $student['gender']);
        $stmt->execute();
    } catch (mysqli_sql_exception $ex) {
        $errors[] = $ex->getCode() === 1062
            ? 'This roll number has already been registered.'
            : 'Could not save the form. Please try again.';
    }
}

page_header('Admission', 'Admission', 'admission.html');
?>

<div class="container">
<?php if ($errors): ?>
  <h2>Please correct these errors</h2>
  <ul class="message error">
    <?php foreach ($errors as $error): ?>
      <li><?= e($error) ?></li>
    <?php endforeach; ?>
  </ul>
  <p><a href="admission.html" onclick="history.back(); return false;">Back to the form</a></p>
<?php else: ?>
  <h2>Admission form submitted</h2>
  <p class="message success">Your details have been saved.</p>
  <div class="table-scroll">
    <table>
      <tr><th>Name</th><td><?= e($student['student_name']) ?></td></tr>
      <tr><th>Roll Number</th><td><?= e($student['roll_number']) ?></td></tr>
      <tr><th>Email</th><td><?= e($student['email']) ?></td></tr>
      <tr><th>Mobile</th><td><?= e($student['mobile']) ?></td></tr>
      <tr><th>Course</th><td><?= e(COURSES[$student['course']]) ?></td></tr>
      <tr><th>Gender</th><td><?= e(GENDERS[$student['gender']]) ?></td></tr>
      <tr><th>Date of Birth</th><td><?= e($dob) ?></td></tr>
      <tr><th>Hobbies</th><td><?= e($hobbies ? implode(', ', $hobbies) : 'None') ?></td></tr>
      <tr><th>Address</th><td><?= nl2br(e($address)) ?></td></tr>
    </table>
  </div>
  <p><a href="index.html">Back to Home</a></p>
<?php endif; ?>
</div>

<?php page_footer(); ?>
