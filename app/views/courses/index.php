<h2>Course Catalog</h2>

<form method="get" action="/srs/public/">
    <input type="hidden" name="url" value="course/search">
    <input type="text" name="q"
           placeholder="Search courses"
           value="<?= htmlspecialchars($q ?? '') ?>">
    <button type="submit">Search</button>
</form>

<hr>

<?php if (empty($courses)): ?>
    <p>No courses found.</p>
<?php else: ?>
    <ul>
        <?php foreach ($courses as $course): ?>
           <li>
    <strong><?= htmlspecialchars($course['code']) ?></strong> —
    <?= htmlspecialchars($course['title']) ?>
    <a href="/srs/public/?url=course/view&id=<?= $course['id'] ?>">View Sections</a>
</li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
