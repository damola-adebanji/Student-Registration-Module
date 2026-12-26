<?php
$schoolName = 'Coronation Group International School';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <p class="school"><?= htmlspecialchars($schoolName) ?></p>
    <h1>Welcome, Teacher Dam</h1>
    <p>View your students or register a new one.</p>
    <a class="button" href="students.php">Students</a>
    <a class="button" href="register.php">Register a student</a>
</section>
</main>