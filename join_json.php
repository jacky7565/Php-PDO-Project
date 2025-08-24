<?php
// join_json.php - Question 3
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/config.php';
header('Content-Type: application/json');

try {
    $sql = "SELECT u.id AS user_id, u.username, u.email, o.id AS order_id, o.product, o.amount, o.order_date
            FROM users u
            INNER JOIN orders o ON o.user_id = u.id
            ORDER BY o.order_date DESC, o.id DESC";
    $stmt = $pdo->query($sql);
    $rows = $stmt->fetchAll();
    echo json_encode(['ok' => true, 'data' => $rows], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
}
?>
