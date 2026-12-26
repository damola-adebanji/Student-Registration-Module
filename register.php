<?php
require __DIR__ . '/config/error_handler.php';
require __DIR__ . '/config/database.php';
require __DIR__ . '/src/StudentValidator.php';
require __DIR__ . '/src/StudentRepository.php';

$fields = [
    'admission_number' => ['Admission number', 'text', 30],
    'first_name'       => ['First name', 'text', 100],
    'last_name'        => ['Last name', 'text', 100],
    'date_of_birth'    => ['Date of birth', 'date', 10],
    'gender'           => ['Gender (Male or Female)', 'text', 10],
    'class_name'       => ['Class', 'text', 50],
    'email'            => ['Email (optional)', 'email', 150],
    'phone'            => ['Phone (optional)', 'text', 20],
];

$student = [];
$errors  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($fields as $name => $field) {
        $student[$name] = trim($_POST[$name] ?? '');
    }

    $errors = (new StudentValidator())->validate($student);

    if (!$errors) {
        try {
            (new StudentRepository(getConnection()))->create($student);
            header('Location: register.php?success=1');
            exit;
        } catch (InvalidArgumentException $e) {
            $errors['admission_number'] = $e->getMessage();
        }
    }
}
?>
<?php require __DIR__ . '/includes/header.php'; ?>
<h1>Register A Student</h1>
<?php if (isset($_GET['success'])): ?>
    <p class="success">Student registered.</p>
<?php endif; ?>
<?php foreach ($errors as $error): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
<?php endforeach; ?>
<form method="post">
    <?php require __DIR__ . '/includes/form_fields.php'; ?>
    <button type="submit">Save student</button>
    <a class="button cancel" href="students.php">Cancel</a>
</form>
</main>