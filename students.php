<?php
require __DIR__ . '/config/error_handler.php';
require __DIR__ . '/config/database.php';
require __DIR__ . '/src/StudentRepository.php';

$students = (new StudentRepository(getConnection()))->all();
?>
<?php require __DIR__ . '/includes/header.php'; ?>
<h1>Students</h1>
<?php if (!$students): ?>
    <p>No students yet. <a href="register.php">Register the first one</a>.</p>
<?php else: ?>
        <div class="table"><table>
        <tr><th>Admission no.</th><th>Name</th><th>Gender</th><th>Class</th><th>Details</th></tr>
        <?php foreach ($students as $student): ?>
            <tr>
                <td><?= htmlspecialchars($student['admission_number']) ?></td>
                <td><?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></td>
                <td><?= htmlspecialchars($student['gender']) ?></td>
                <td><?= htmlspecialchars($student['class_name']) ?></td>
                <td><a class="button" href="student.php?id=<?= (int) $student['id'] ?>">View</a></td>
            </tr>
        <?php endforeach; ?>
    </table></div>
       <?php endif; ?>
</main>