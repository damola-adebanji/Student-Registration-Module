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
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register Student</title>
</head>
<body>
    <h1>Register a Student</h1>

    <?php if (isset($_GET['success'])): ?>
        <p style="color: green;">Student registered successfully.</p>
    <?php endif; ?>

    <?php foreach ($errors as $error): ?>
        <p style="color: red;"><?= htmlspecialchars($error) ?></p>
    <?php endforeach; ?>

    <form method="post">
                <?php foreach ($fields as $name => [$label, $type, $max]): ?>
            <?php if ($name === 'gender'): ?>
                <p>
                    Gender<br>
                    <?php foreach (['Male', 'Female'] as $option): ?>
                        <label>
                            <input type="radio" name="gender" value="<?= $option ?>"
                                <?= ($student['gender'] ?? '') === $option ? 'checked' : '' ?>>
                            <?= $option ?>
                        </label>
                    <?php endforeach; ?>
                </p>
            <?php else: ?>
                <p>
                    <label for="<?= $name ?>"><?= $label ?></label><br>
                    <input type="<?= $type ?>" id="<?= $name ?>" name="<?= $name ?>"
                           maxlength="<?= $max ?>"
                           value="<?= htmlspecialchars($student[$name] ?? '') ?>">
                </p>
            <?php endif; ?>
        <?php endforeach; ?>

        <button type="submit">Register</button>
    </form>
</body>
</html>