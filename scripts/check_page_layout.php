<?php
$root = __DIR__ . '/..';
$lc = require $root . '/public/typo3conf/LocalConfiguration.php';
$db = $lc['DB']['Connections']['Default'];
$dsn = sprintf('mysql:host=%s;port=%d;dbname=%s', $db['host'], $db['port'] ?? 3306, $db['dbname']);
$pdo = new PDO($dsn, $db['user'], $db['password']);
$stmt = $pdo->query('SELECT uid, title, backend_layout, backend_layout_next_level FROM pages WHERE uid = 6');
$r = $stmt->fetch(PDO::FETCH_ASSOC);
echo "Page UID={$r['uid']}: {$r['title']}\n";
echo "Backend Layout: {$r['backend_layout']}\n";
echo "Backend Layout Next Level: {$r['backend_layout_next_level']}\n";
















