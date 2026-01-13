<?php
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/View.php';
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/Flash.php';

class AuthController {

    public function login() {
        View::render('auth/login');
    }

    public function register() {
        View::render('auth/register');
    }

public function doRegister() {
    $db = Database::getInstance()->pdo;
$name = $_POST['name'];
$student_id = $_POST['student_id'];
$department = $_POST['department'];
//$year = $_POST['year'];
$phone = $_POST['phone'];
$email = trim($_POST['email']);
$password = $_POST['password'];


    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $db->prepare("INSERT INTO users (email, password, name, student_id, department, phone) VALUES (?,?,?,?,?,?)");
    $stmt->execute([$email, $hash,$name,$student_id,$department,$phone]);

    Flash::set('success', 'Registration successful. Please log in.');
    header("Location: /srs/public/?url=auth/login");
    exit;
}

public function doLogin() {
    $db = Database::getInstance()->pdo;

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

if (
    !$user ||
    !password_verify($password, $user['password']) ||
    $user['status'] === 'disabled'
) {
    Flash::set('error', 'Account disabled or invalid credentials.');
    header("Location: /srs/public/?url=auth/login");
    exit;
}


    Auth::start();
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['name'] = $user['name'] ?? $user['email'];
    Flash::set('success', 'Welcome back!');
    header("Location: /srs/public/?url=home");
    exit;
}



public function forgot() {
    View::render('auth/forgot');
}
public function doForgot() {
    $email = trim($_POST['email']);
    $token = bin2hex(random_bytes(16));
    $expires = date('Y-m-d H:i:s', time() + 3600); // +1 hour

    $db = Database::getInstance()->pdo;

    $stmt = $db->prepare(
        "UPDATE users
         SET reset_token = ?, reset_expires = ?
         WHERE email = ?"
    );
    $stmt->execute([$token, $expires, $email]);

    if ($stmt->rowCount() === 0) {
        Flash::set('error', 'Email not found.');
        header("Location: /srs/public/?url=auth/forgot");
        exit;
    }

    Flash::set(
        'success',
        'Password reset link: 
        <a href="/srs/public/?url=auth/reset&token=' . $token . '">
            Click here to reset password
        </a>'
    );

    header("Location: /srs/public/?url=auth/login");
    exit;
}

public function reset() {
    View::render('auth/reset', ['token' => $_GET['token']]);
}
public function doReset() {
    $token = $_POST['token'] ?? null;

    if (!$token) {
        Flash::set('error', 'Invalid reset request.');
        header("Location: /srs/public/?url=auth/login");
        exit;
    }

    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $db = Database::getInstance()->pdo;
    $stmt = $db->prepare(
        "UPDATE users
         SET password = ?, reset_token = NULL, reset_expires = NULL
         WHERE reset_token = ?"
    );
    $stmt->execute([$password, $token]);

    if ($stmt->rowCount() === 0) {
        Flash::set('error', 'Reset link invalid or expired.');
        header("Location: /srs/public/?url=auth/login");
        exit;
    }

    Flash::set('success', 'Password updated. You can now log in.');
    header("Location: /srs/public/?url=auth/login");
    exit;
}


public function logout() {
    Auth::logout();
    Flash::set('success', 'You have been logged out.');
    header("Location: /srs/public/?url=home");
    exit;
}

}
