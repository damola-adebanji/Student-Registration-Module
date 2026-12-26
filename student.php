<?php
require __DIR__ . '/config/error_handler.php';
require __DIR__ . '/config/database.php';
require __DIR__ . '/src/StudentRepository.php';

$student = (new StudentRepository(getConnection()))->find((int) ($_GET['id'] ?? 0));

if (!$student) {
    http_response_code(404);
    exit('Student not found.');
}

$labels = [
    'admission_number' => 'Admission number',
    'first_name'       => 'First name',
    'last_name'        => 'Last name',
    'date_of_birth'    => 'Date of birth',
    'gender'           => 'Gender',
    'class_name'       => 'Class',
    'email'            => 'Email',
    'phone'            => 'Phone',
];
?>
<?php require __DIR__ . '/includes/header.php'; ?>
<h1><?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></h1>
<div class="table"><table>
    <?php foreach ($labels as $field => $label): ?>
        <tr><th><?= $label ?></th><td><?= htmlspecialchars($student[$field] ?? '') ?></td></tr>
    <?php endforeach; ?>
</table></div>
<p><a class="button" href="edit.php?id=<?= (int) $student['id'] ?>">Edit student</a></p>
</main>