<?php
require __DIR__ . '/config/error_handler.php';
require __DIR__ . '/config/database.php';
require __DIR__ . '/src/StudentRepository.php';

$students = (new StudentRepository(getConnection()))->all();
?>
<!DOCTYPE html>
<meta charset="UTF-8">
<title>Students</title>
<h1>Students</h1>
<p><a href="register.php">Register a new student</a></p>

<?php if (!$students): ?>
    <p>No students yet.</p>
<?php endif; ?>

<ul>
    <?php foreach ($students as $student): ?>
        <li>
            <a href="student.php?id=<?= $student['id'] ?>">
                <?= htmlspecialchars($student['admission_number'] . ' - ' . $student['first_name'] . ' ' . $student['last_name']) ?>
            </a>
        </li>
    <?php endforeach; ?>
</ul>