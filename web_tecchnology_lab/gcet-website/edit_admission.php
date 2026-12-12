<?php
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/layout.php';
require __DIR__ . '/includes/db.php';
require_login();
$conn = db_connect();
$id = (int) ($_GET['id'] ?? 0);

$stmt = $conn->prepare('SELECT * FROM admissions WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
if (!$student) {
    header('Location: admin_admissions.php');
    exit;
}

// UPDATE
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $student = read_student();
    $errors = validate_student($student);
    if (!$errors) {
        try {
            $stmt = $conn->prepare('UPDATE admissions SET student_name = ?, roll_number = ?, email = ?, mobile = ?, course = ?, gender = ? WHERE id = ?');
            $stmt->bind_param('ssssssi', $student['student_name'], $student['roll_number'], $student['email'],
                $student['mobile'], $student['course'], $student['gender'], $id);
            $stmt->execute();
            $_SESSION['message'] = 'Record updated.';
            header('Location: admin_admissions.php');
            exit;
        } catch (mysqli_sql_exception $ex) {
            $errors[] = $ex->getCode() === 1062 ? 'Another student already has this roll number.' : 'Could not update the record.';
        }
    }
}

page_header('Edit Record', 'Admin', 'admin_admissions.php', true);
?>

<div class="container">
  <h2>Edit Student</h2>
  <?php if ($errors): ?>
    <ul class="message error">
      <?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?>
    </ul>
  <?php endif; ?>

  <form method="post" action="edit_admission.php?id=<?= $id ?>">
    <input type="hidden" name="token" value="<?= e(csrf_token()) ?>">

    <label for="student_name">Name</label>
    <input type="text" id="student_name" name="student_name" value="<?= e($student['student_name']) ?>" required>

    <label for="roll_number">Roll Number</label>
    <input type="text" id="roll_number" name="roll_number" value="<?= e($student['roll_number']) ?>" required>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="<?= e($student['email']) ?>" required>

    <label for="mobile">Mobile Number</label>
    <input type="tel" id="mobile" name="mobile" value="<?= e($student['mobile']) ?>" required>

    <label for="course">Course</label>
    <select id="course" name="course" required>
      <?php foreach (COURSES as $code => $label): ?>
        <option value="<?= $code ?>"<?= $student['course'] === $code ? ' selected' : '' ?>><?= e($label) ?></option>
      <?php endforeach; ?>
    </select>

    <label for="gender">Gender</label>
    <select id="gender" name="gender" required>
      <?php foreach (GENDERS as $code => $label): ?>
        <option value="<?= $code ?>"<?= $student['gender'] === $code ? ' selected' : '' ?>><?= $label ?></option>
      <?php endforeach; ?>
    </select>

    <button type="submit">Save changes</button>
    <a href="admin_admissions.php">Cancel</a>
  </form>
</div>

<?php page_footer(); ?>
