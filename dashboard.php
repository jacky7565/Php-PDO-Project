<?php
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/helpers.php';
require_login();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body{font-family:system-ui,Arial,sans-serif;background:#f6f7fb;margin:0}
nav{background:#111;color:#fff;padding:1rem;display:flex;justify-content:space-between;align-items:center}
main{max-width:900px;margin:2rem auto;background:#fff;border-radius:12px;padding:2rem;box-shadow:0 10px 30px rgba(0,0,0,0.08)}
a.button{display:inline-block;background:#111;color:#fff;padding:.5rem .75rem;border-radius:8px;text-decoration:none;margin:.25rem 0}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:1rem;margin-top:1rem}
.card{border:1px solid #eee;border-radius:12px;padding:1rem}
</style>
</head>
<body>
<nav>
  <div>Welcome, <?php echo e($_SESSION['username']); ?></div>
  <div><a class="button" href="logout.php">Logout</a></div>
</nav>
<main>
  <h2>Sample Tasks</h2>
  <div class="grid">
    <div class="card">
      <h3>Bulk Insert Employees</h3>
      <p>POST to <code>bulk_insert.php</code> with JSON array.</p>
      <a class="button" href="bulk_insert.php">Try</a>
    </div>
    <div class="card">
      <h3>Users × Orders JSON</h3>
      <p>GET <code>join_json.php</code> for joined data.</p>
      <a class="button" href="join_json.php" target="_blank">View JSON</a>
    </div>
    <div class="card">
      <h3>Employees Pagination</h3>
      <p>Browse employees by pages.</p>
      <a class="button" href="pagination.php?page=1&pageSize=5">Open</a>
    </div>
    <div class="card">
      <h3>Backup & Restore</h3>
      <p>Download full DB backup or restore from SQL.</p>
      <a class="button" href="backup.php">Backup</a>
      <a class="button" href="restore.php">Restore</a>
    </div>
  </div>
</main>
</body>
</html>
