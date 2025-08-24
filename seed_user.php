<?php
// seed_user.php - create a demo user and sample orders/employees
require_once __DIR__ . '/config.php';

try {
    $pdo->beginTransaction();

    // Create default admin if not exists
    $username = 'admin';
    $email = 'admin@example.com';
    $passwordHash = password_hash('secret123', PASSWORD_DEFAULT);

    $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $id = $stmt->fetchColumn();

    if (!$id) {
        $stmt = $pdo->prepare('INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)');
        $stmt->execute([$username, $email, $passwordHash]);
        $userId = (int)$pdo->lastInsertId();
    } else {
        $userId = (int)$id;
    }

    // Some orders
    $orders = [
        ['product' => 'Keyboard', 'amount' => 49.90],
        ['product' => 'Mouse', 'amount' => 24.50],
        ['product' => 'Monitor', 'amount' => 199.99],
    ];
    $stmt = $pdo->prepare('INSERT INTO orders (user_id, product, amount, order_date) VALUES (?, ?, ?, NOW())');
    foreach ($orders as $o) {
        $stmt->execute([$userId, $o['product'], $o['amount']]);
    }

    // Some employees
    $employees = [
        ['Alice Johnson','alice@example.com','HR',55000],
        ['Bob Smith','bob@example.com','Engineering',75000],
        ['Carol Lee','carol@example.com','Sales',62000],
        ['David Kim','david@example.com','Support',48000],
        ['Eva Brown','eva@example.com','Engineering',82000],
        ['Frank Wright','frank@example.com','Finance',69000],
        ['Grace Green','grace@example.com','Marketing',61000],
        ['Hank White','hank@example.com','Engineering',91000],
        ['Ivy Black','ivy@example.com','Sales',64000],
        ['John Doe','john@example.com','Engineering',70000]
    ];
    $stmt = $pdo->prepare('INSERT IGNORE INTO employees (name, email, department, salary) VALUES (?, ?, ?, ?)');
    foreach ($employees as $e) {
        $stmt->execute($e);
    }

    $pdo->commit();
    echo "Seed completed. Demo user: admin / secret123";
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    http_response_code(500);
    echo "Seed failed: " . $e->getMessage();
}
?>
