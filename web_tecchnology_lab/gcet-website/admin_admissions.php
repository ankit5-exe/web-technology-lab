<?php
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/layout.php';
require __DIR__ . '/includes/db.php';
require_login();
$conn = db_connect();

// READ, with an optional search using the GET method
$search = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';
if ($search !== '') {
    $like = '%' . $search . '%';
    $stmt = $conn->prepare('SELECT * FROM admissions WHERE student_name LIKE ? OR roll_number LIKE ? ORDER BY id DESC');
    $stmt->bind_param('ss', $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query('SELECT * FROM admissions ORDER BY id DESC');
}
$students = $result->fetch_all(MYSQLI_ASSOC);

// One-time message after an update or delete
$message = $_SESSION['message'] ?? '';
unset($_SESSION['message']);

page_header('Manage Admissions', 'Admin', 'admin_admissions.php', true);
?>

<div class="container">
  <h2>Admission Records</h2>
  <?php if ($message): ?><p class="message success"><?= e($message) ?></p><?php endif; ?>

  <form class="search" method="get" action="admin_admissions.php">
    <label for="q">Search by name or roll number</label>
    <input type="text" id="q" name="q" value="<?= e($search) ?>">
    <button type="submit">Search</button>
    <a href="admin_admissions.php">Show all</a>
  </form>

  <?php if (!$students): ?>
    <p>No records found. Submit the <a href="admission.html">admission form</a> to add one.</p>
  <?php else: ?>
    <div class="table-scroll">
      <table>
        <tr><th>ID</th><th>Name</th><th>Roll No.</th><th>Email</th><th>Mobile</th><th>Course</th><th>Gender</th><th>Actions</th></tr>
        <?php foreach ($students as $s): ?>
          <tr>
            <td><?= (int) $s['id'] ?></td>
            <td><?= e($s['student_name']) ?></td>
            <td><?= e($s['roll_number']) ?></td>
            <td><?= e($s['email']) ?></td>
            <td><?= e($s['mobile']) ?></td>
            <td><?= e(COURSES[$s['course']] ?? $s['course']) ?></td>
            <td><?= e(GENDERS[$s['gender']] ?? $s['gender']) ?></td>
            <td class="actions">
              <a href="edit_admission.php?id=<?= (int) $s['id'] ?>">Edit</a>
              <form method="post" action="delete_admission.php" onsubmit="return confirm('Delete this record?');">
                <input type="hidden" name="id" value="<?= (int) $s['id'] ?>">
                <input type="hidden" name="token" value="<?= e(csrf_token()) ?>">
                <button type="submit" class="delete">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>
  <?php endif; ?>
</div>

<?php page_footer(); ?>
