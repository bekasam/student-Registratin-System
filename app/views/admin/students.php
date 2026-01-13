<h2>Manage Students</h2>

<ul>
<?php foreach ($students as $s): ?>
    <li>
        <strong><?= htmlspecialchars($s['name'] ?? $s['email']) ?></strong><br>
        ID: <?= $s['student_id'] ?> |
        Dept: <?= $s['department'] ?> |
        Status: <?= $s['status'] ?>

        <br><br>

        <a href="/srs/public/?url=admin/editStudent&id=<?= $s['id'] ?>">
            Edit
        </a>

        <?php if ($s['status'] === 'active'): ?>
            <form method="post"
                  action="/srs/public/?url=admin/disableStudent"
                  style="display:inline">
                <input type="hidden" name="id" value="<?= $s['id'] ?>">
                <button>Disable</button>
            </form>
        <?php else: ?>
            <form method="post"
                  action="/srs/public/?url=admin/enableStudent"
                  style="display:inline">
                <input type="hidden" name="id" value="<?= $s['id'] ?>">
                <button>Enable</button>
            </form>
        <?php endif; ?>
    </li>
<?php endforeach; ?>
</ul>
