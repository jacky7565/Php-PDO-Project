<?php

require_once __DIR__ . '/config.php';

$tables = [];
$q = $pdo->query("SHOW TABLES");
while ($row = $q->fetch(PDO::FETCH_NUM)) {
    $tables[] = $row[0];
}

// print_r($tables);die;

$dump = "-- Simple MySQL Backup\n";
$dump .= "-- Generated: " . date('c') . "\n\n";
$dump .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

foreach ($tables as $table) {
    // DDL
    $create = $pdo->query("SHOW CREATE TABLE `$table`")->fetch(PDO::FETCH_ASSOC);
    $create_sql = $create['Create Table'] ?? $create['Create Table'] ?? null;
    $dump .= "--\n-- Table structure for table `$table`\n--\n\n";
    $dump .= "DROP TABLE IF EXISTS `$table`;\n";
    $dump .= $create_sql . ";\n\n";

    // Data
    $stmt = $pdo->query("SELECT * FROM `$ `");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if ($rows) {
        $dump .= "--\n-- Dumping data for table `$table`\n--\n";
        foreach ($rows as $r) {
            $cols = array_map(fn($c)=>"`$c`", array_keys($r));
            $vals = array_map(function($v) use ($pdo){
                if ($v === null) return "NULL";
                return $pdo->quote($v);
            }, array_values($r));
            $dump .= "INSERT INTO `$table` (" . implode(',', $cols) . ") VALUES (" . implode(',', $vals) . ");\n";
        }
        $dump .= "\n";
    }
}
$dump .= "SET FOREIGN_KEY_CHECKS=1;\n";

$filename = "backup_" . date('Ymd_His') . ".sql";
header('Content-Type: application/sql');
header('Content-Disposition: attachment; filename=' . $filename);
header('Content-Length: ' . strlen($dump));
echo $dump;
?>
