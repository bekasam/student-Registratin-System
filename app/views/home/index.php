<h2>
<?php if (Auth::check()): ?>
    Welcome <?= htmlspecialchars($_SESSION['name']) ?> 👋
<?php else: ?>
    Welcome 👋
<?php endif; ?>
</h2>