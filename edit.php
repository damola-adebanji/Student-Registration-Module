<?php
require __DIR__ . '/config/error_handler.php';
require __DIR__ . '/config/database.php';
require __DIR__ . '/src/StudentValidator.php';
require __DIR__ . '/src/StudentRepository.php';

$repository = new StudentRepository(getConnection());
$id = (int) ($_GET['id'] ?? 0);
$student = $repository->find($id);

if (!$student) {
    http_response_code(404);
    exit('Student not found.');
}

$fields = [
    'first_name'    => ['First name', 'text', 100],
    'last_name'     => ['Last name', 'text', 100],
    'date_of_birth' => ['Date of birth', 'date', 10],
    'gender'        => ['Gender (Male or Female)', 'text', 10],
    'class_name'    => ['Class', 'text', 50],
    'email'         => ['Email (optional)', 'email', 150],
    'phone'         => ['Phone (optional)', 'text', 20],
];

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($fields as $name => $field) {
        $student[$name] = trim($_POST[$name] ?? '');
    }

    $errors = (new StudentValidator())->validate($student);

    if (!$errors) {
        $repository->update($id, $student);
        header("Location: student.php?id=$id");
        exit;
    }
}
?>
<!DOCTYPE html>
<meta charset="UTF-8">
<title>Edit Student</title>
<h1>Edit <?= htmlspecialchars($student['admission_number']) ?></h1>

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
    <button type="submit">Save changes</button>
</form>
<p><a href="student.php?id=<?= $id ?>">Cancel</a></p>