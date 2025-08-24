<?php
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/config.php';

$username = trim($_POST['username'] ?? '');
$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $email === '' || $password === '') {
    $_SESSION['register_msg'] = 'All fields are required.';
    $_SESSION['register_status'] = 'error';
    header('Location: register.php');
    exit;
}

try {

    $qry = $pdo->prepare('SELECT id FROM users WHERE  email = ?');
    $qry->execute([$email]);
    //   print_r($stmt);
    // print_r($stmt->fetch());
    // die;
    if ($qry->fetch()) {
        $_SESSION['register_msg'] = 'Username or email already exists.';
        $_SESSION['register_status'] = 'error';
        header('Location: register.php');
        exit;
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $qry = $pdo->prepare('INSERT INTO users (username, email, password) VALUES (?, ?, ?)');
    $qry->execute([$username, $email, $hash]);

    $_SESSION['register_msg'] = 'Registration successful! You can now login.';
    $_SESSION['register_status'] = 'success';
    header('Location: register.php');
    exit;
} catch (Throwable $e) {
    $_SESSION['register_msg'] = 'Error: ' . $e->getMessage();
    $_SESSION['register_status'] = 'error';
    header('Location: register.php');
    exit;
}
