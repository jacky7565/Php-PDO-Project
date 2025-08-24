<?php
require_once __DIR__ . '/session.php';
if (!empty($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>User Registration</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: system-ui, Arial, sans-serif;
            background: #f6f7fb;
            margin: 0;
            padding: 0
        }

        .container {
            max-width: 420px;
            margin: 6rem auto;
            background: #fff;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08)
        }

        h1 {
            margin: 0 0 1rem;
            font-size: 1.5rem
        }

        label {
            display: block;
            margin: .5rem 0 .25rem
        }

        input[type=text],
        input[type=password],
        input[type=email] {
            width: 100%;
            padding: .75rem;
            border: 1px solid #ddd;
            border-radius: 8px
        }

        button {
            margin-top: 1rem;
            padding: .75rem 1rem;
            border: 0;
            border-radius: 10px;
            background: #111;
            color: #fff;
            width: 100%;
            cursor: pointer
        }

        .alert {
            padding: .75rem 1rem;
            border-radius: 8px;
            margin-bottom: 1rem
        }

        .alert.error {
            background: #ffe9e9;
            color: #8a1f1f;
            border: 1px solid #ffc7c7
        }

        .alert.success {
            background: #e8fff0;
            color: #1c6b31;
            border: 1px solid #bdf0cc
        }

        .small {
            color: #555;
            font-size: .9rem;
            margin-top: 1rem
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Register</h1>
        <?php if (!empty($_SESSION['register_msg'])): ?>
            <div class="alert <?php echo $_SESSION['register_status'] ?? 'error'; ?>">
                <?php echo htmlspecialchars($_SESSION['register_msg']); ?>
            </div>
            <?php unset($_SESSION['register_msg'], $_SESSION['register_status']); ?>
        <?php endif; ?>
        <form action="register_process.php" method="post" autocomplete="off">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
            <button type="submit">Register</button>
        </form>
        <p class="small">Already have an account? <a href="login.php">Login</a></p>
    </div>
</body>

</html>