<h2>Reset Password</h2>

<form method="post" action="/srs/public/?url=auth/doReset">
    <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
    <input type="password" name="password" placeholder="New password" required>
    <button>Set New Password</button>
</form>
