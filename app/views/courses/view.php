<?php require_once __DIR__ . '/../../models/Section.php'; ?>

<h2>Available Sections</h2>

<?php if (empty($sections)): ?>
    <p>No sections available.</p>
<?php else: ?>
    <ul>
        <?php foreach ($sections as $section): ?>
           <?php
$current = \Section::enrollmentCount($section['id']);
$remaining = $section['capacity'] - $current;
?>

<li>
    Section <?= htmlspecialchars($section['section_code']) ?>
    — Seats left: <?= $remaining ?>

    <?php if ($remaining > 0): ?>
        <form method="post"
              action="/srs/public/?url=course/enroll"
              style="display:inline">
            <input type="hidden"
                   name="section_id"
                   value="<?= $section['id'] ?>">
            <button type="submit">Enroll</button>
        </form>
    <?php else: ?>
        <strong>FULL</strong>
    <?php endif; ?>
</li>

        <?php endforeach; ?>
    </ul>
<?php endif; ?>
