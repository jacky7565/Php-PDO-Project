<?php
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/config.php';

$email = trim($_POST['email'] ?? '');
$password = (string)($_POST['password'] ?? '');

if ($email === '' || $password === '') {
    $_SESSION['login_error'] = 'Email and password are required.';
    header('Location: login.php'); exit;
}

$qry = $pdo->prepare('SELECT id,username, email, password FROM users WHERE email = ? LIMIT 1');
$qry->execute([$email]);
$user = $qry->fetch();
// print_r($user);die;
// print_r($username);die;
if ($user && password_verify($password, $user['password'])) {
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    header('Location: dashboard.php'); exit;
} else {
    $_SESSION['login_error'] = 'Invalid credentials.';
    header('Location: login.php'); exit;
}
?>
