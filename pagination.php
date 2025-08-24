<?php

require_once __DIR__ . '/session.php';
require_once __DIR__ . '/config.php';

$pageSize = max(1, (int)($_GET['pageSize'] ?? 10));
$page     = max(1, (int)($_GET['page'] ?? 1));


$total = (int)$pdo->query('SELECT COUNT(*) FROM employees')->fetchColumn();
$totalPages = max(1, (int)ceil($total / $pageSize));
$page = min($page, $totalPages);
$offset = ($page - 1) * $pageSize;


$stmt = $pdo->prepare('SELECT id, name, email, department, salary FROM employees ORDER BY id DESC LIMIT :limit OFFSET :offset');
$stmt->bindValue(':limit', $pageSize, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

function h($s)
{
  return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}
function linkPage($p, $pageSize)
{
  return 'pagination.php?page=' . $p . '&pageSize=' . $pageSize;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Employees - Pagination</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body {
      font-family: system-ui, Arial, sans-serif;
      background: #f6f7fb;
      margin: 0
    }

    .container {
      max-width: 1000px;
      margin: 2rem auto;
      background: #fff;
      border-radius: 12px;
      padding: 1.5rem;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08)
    }

    table {
      width: 100%;
      border-collapse: collapse
    }

    th,
    td {
      padding: .65rem;
      border-bottom: 1px solid #eee;
      text-align: left
    }

    th {
      background: #fafafa
    }

    .pagination {
      display: flex;
      gap: .5rem;
      align-items: center;
      margin-top: 1rem
    }

    .pagination a {
      padding: .45rem .7rem;
      border: 1px solid #ddd;
      border-radius: 8px;
      text-decoration: none;
      color: #111
    }

    .pagination .disabled {
      opacity: .5;
      pointer-events: none
    }

    .summary {
      margin: .5rem 0 1rem;
      color: #444
    }
  </style>
</head>

<body>
  <div class="container">
    <h2>Employees</h2>
    <div class="summary">
      Total: <?php echo $total; ?> • Page <?php echo $page; ?> of <?php echo $totalPages; ?> • Page Size: <?php echo $pageSize; ?>
    </div>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Email</th>
          <th>Department</th>
          <th>Salary</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td><?php echo h($r['id']); ?></td>
            <td><?php echo h($r['name']); ?></td>
            <td><?php echo h($r['email']); ?></td>
            <td><?php echo h($r['department']); ?></td>
            <td><?php echo h($r['salary']); ?></td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$rows): ?>
          <tr>
            <td colspan="5">No data.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
    <div class="pagination">
      <?php $prev = max(1, $page - 1);
      $next = min($totalPages, $page + 1); ?>
      <a class="<?php echo $page <= 1 ? 'disabled' : ''; ?>" href="<?php echo linkPage($prev, $pageSize); ?>">« Prev</a>
      <span>Page <?php echo $page; ?> / <?php echo $totalPages; ?></span>
      <a class="<?php echo $page >= $totalPages ? 'disabled' : ''; ?>" href="<?php echo linkPage($next, $pageSize); ?>">Next »</a>
    </div>
  </div>
</body>

</html>