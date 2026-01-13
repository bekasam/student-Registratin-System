<?php require_once __DIR__ . '/../../core/Auth.php';
 Auth::start(); ?>
<?php //session_start(); 
?>

<!DOCTYPE html>
<html>
<head>
    <title>SRS</title>
    <link rel="stylesheet" href="/srs/public/css/app.css">
</head>
<body>

<header>
    <h1>Student Registration System</h1>
<nav>
    <a href="/srs/public/?url=home">Home</a>

    <?php if (Auth::check()): ?>

        <a href="/srs/public/?url=course/index">Courses</a>
        <a href="/srs/public/?url=course/my">My Courses</a>

        <?php if (Auth::role() === 'admin'): ?>
            <a href="/srs/public/?url=admin/index">Manage Courses/Sections</a>
         <a href="/srs/public/?url=admin/students">Manage Students</a>
        <a href="/srs/public/?url=admin/dashboard">Reports</a>
        <?php endif; ?>

        <a href="/srs/public/?url=auth/logout">Logout</a>

    <?php else: ?>

        <a href="/srs/public/?url=auth/login">Login</a>
        <a href="/srs/public/?url=auth/register">Register</a>

    <?php endif; ?>
</nav>




    <hr>
</header>

<?php require_once __DIR__ . '/../../core/Flash.php'; ?>

<?php if ($msg = Flash::get('success')): ?>
    <div class="flash-success">
        <?= $msg ?>
    </div>
<?php endif; ?>

<?php if ($msg = Flash::get('error')): ?>
    <div class="flash-error">
        <?= $msg ?>
    </div>
<?php endif; ?>

<main>
    <?php require $view; ?>
</main>
<footer>
    <p>
        © <?= date('Y') ?> Student Registration System |
        Software Design & Architecture Project
    </p>
</footer>
</body>
</html>
