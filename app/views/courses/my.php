<h2>My Enrolled Courses</h2>

<?php if (empty($courses)): ?>
    <p>You are not enrolled in any courses.</p>
<?php else: ?>
    <ul>
        <?php foreach ($courses as $c): ?>
            <li>
                <?= htmlspecialchars($c['code']) ?> —
                <?= htmlspecialchars($c['title']) ?>
                (Section <?= htmlspecialchars($c['section_code']) ?>)

                <form method="post"
                      action="/srs/public/?url=course/drop"
                      style="display:inline">
                    <input type="hidden"
                           name="section_id"
                           value="<?= $c['section_id'] ?>">
                    <button type="submit">Drop</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
