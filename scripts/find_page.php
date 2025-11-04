<?php
$root = __DIR__ . '/..';
$lc = require $root . '/public/typo3conf/LocalConfiguration.php';
$db = $lc['DB']['Connections']['Default'];
$dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s', $db['host'] ?? '127.0.0.1', $db['port'] ?? 3306, $db['dbname'], $db['charset'] ?? 'utf8mb4');
$pdo = new PDO($dsn, $db['user'], $db['password'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$stmt = $pdo->query('SELECT uid, pid, title, slug FROM pages WHERE slug LIKE "%wie-installiere-ich-typo3%" OR title LIKE "%installiere%"');
while ($r = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "UID={$r['uid']} PID={$r['pid']} Slug={$r['slug']} Title={$r['title']}\n";
}
















