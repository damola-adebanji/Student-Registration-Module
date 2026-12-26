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
<!DOCTYPE html>
<meta charset="UTF-8">
<title>Student Details</title>
<h1>Student Details</h1>

<?php foreach ($labels as $field => $label): ?>
    <p><strong><?= $label ?>:</strong> <?= htmlspecialchars($student[$field] ?? '') ?></p>
<?php endforeach; ?>

<p><a href="students.php">Back to all students</a></p>
<p><a href="edit.php?id=<?= (int) $student['id'] ?>">Edit student</a></p>