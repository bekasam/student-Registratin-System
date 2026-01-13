<h2>Admin Reports Dashboard</h2>

<h3>System Statistics</h3>
<ul>
    <li>Total Students: <?= $stats['students'] ?></li>
    <li>Active Students: <?= $stats['active_students'] ?></li>
    <li>Disabled Students: <?= $stats['disabled_students'] ?></li>
    <li>Total Courses: <?= $stats['courses'] ?></li>
    <li>Total Sections: <?= $stats['sections'] ?></li>
    <li>Total Enrollments: <?= $stats['enrollments'] ?></li>
</ul>

<hr>

<h3>Recent Activity Logs</h3>

<?php if (empty($logs)): ?>
    <p>No recent activity.</p>
<?php else: ?>
    <ul>
        <?php foreach ($logs as $log): ?>
            <li>
                <strong><?= htmlspecialchars($log['email'] ?? 'System') ?></strong>
                — <?= htmlspecialchars($log['action']) ?>
                <br>
                <small><?= $log['created_at'] ?></small>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
