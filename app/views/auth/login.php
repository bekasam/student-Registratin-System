<h2>Login</h2>

<form method="post" action="/srs/public/?url=auth/doLogin">
    <label>Email</label><br>
    <input type="email" name="email" required><br><br>

    <label>Password</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Login</button>
<a href="/srs/public/?url=auth/forgot">Forgot password?</a>
</form>
