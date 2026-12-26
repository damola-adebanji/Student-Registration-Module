<?php foreach ($fields as $name => [$label, $type, $max]): ?>
    <?php if ($name === 'gender'): ?>
        <p><strong>Gender</strong><br>
            <?php foreach (['Male', 'Female'] as $option): ?>
                <label class="radio">
                    <input type="radio" name="gender" value="<?= $option ?>"
                        <?= ($student['gender'] ?? '') === $option ? 'checked' : '' ?>>
                    <?= $option ?>
                </label>
            <?php endforeach; ?>
        </p>
    <?php else: ?>
        <p>
            <label for="<?= $name ?>"><?= $label ?></label>
            <input type="<?= $type ?>" id="<?= $name ?>" name="<?= $name ?>" maxlength="<?= $max ?>"
                   value="<?= htmlspecialchars($student[$name] ?? '') ?>">
        </p>
    <?php endif; ?>
<?php endforeach; ?>