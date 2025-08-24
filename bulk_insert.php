<?php

require_once __DIR__ . '/session.php';
require_once __DIR__ . '/config.php';
header('Content-Type: application/json');


$payload = file_get_contents('employees.json');
$data = json_decode($payload, true);
// print_r($data);die;
if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Invalid JSON body']); exit;
}

try {
    $pdo->beginTransaction();
    $query = $pdo->prepare('INSERT INTO employees (name, email, department, salary) VALUES (?, ?, ?, ?)');

    foreach ($data as $row) {
        if (!isset($row['name'], $row['email'], $row['department'], $row['salary'])) {
            throw new RuntimeException('Missing fields in one of the rows.');
        }
        $query->execute([
            $row['name'],
            $row['email'],
            $row['department'],
            $row['salary']
        ]);
    }

    $pdo->commit();
    echo json_encode(['ok' => true, 'inserted' => count($data)]);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
}
?>
