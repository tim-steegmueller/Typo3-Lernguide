<?php
$root = __DIR__ . '/..';
$lc = require $root . '/public/typo3conf/LocalConfiguration.php';
$db = $lc['DB']['Connections']['Default'];
$dsn = sprintf('mysql:host=%s;port=%d;dbname=%s', $db['host'], $db['port'] ?? 3306, $db['dbname']);
$pdo = new PDO($dsn, $db['user'], $db['password']);
echo "=== Templates on pages 1 and 6 ===\n";
$stmt = $pdo->query('SELECT uid, pid, title, root, clear, config, constants FROM sys_template WHERE pid IN (1, 6) ORDER BY pid, sorting');
while ($r = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "\nUID={$r['uid']} PID={$r['pid']} Title={$r['title']} Root={$r['root']} Clear={$r['clear']}\n";
    if (!empty($r['config'])) {
        echo "Setup (first 200 chars): " . substr($r['config'], 0, 200) . "\n";
    }
}
















