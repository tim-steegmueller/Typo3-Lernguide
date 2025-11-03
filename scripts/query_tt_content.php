<?php
// Quick script to print tt_content rows for current page(s)
// Usage: php scripts/query_tt_content.php [limit]
$root = __DIR__ . '/..';
$lc = require $root . '/public/typo3conf/LocalConfiguration.php';
if (!isset($lc['DB']['Connections']['Default'])) {
    echo "No DB config found\n";
    exit(1);
}
$db = $lc['DB']['Connections']['Default'];
$dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s', $db['host'] ?? '127.0.0.1', $db['port'] ?? 3306, $db['dbname'], $db['charset'] ?? 'utf8mb4');
try {
    $pdo = new PDO($dsn, $db['user'], $db['password'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (Exception $e) {
    echo "DB connect error: " . $e->getMessage() . "\n";
    exit(1);
}
$limit = intval($argv[1] ?? 200);
$stmt = $pdo->query("SELECT uid,pid,CType,colPos,header,bodytext,hidden,deleted,sys_language_uid FROM tt_content ORDER BY pid,sorting LIMIT $limit");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
if (!$rows) {
    echo "No rows\n";
    exit(0);
}
foreach ($rows as $r) {
    echo "UID=".$r['uid']." PID=".$r['pid']." CType=".$r['CType']." colPos=".$r['colPos']." hidden=".$r['hidden']." deleted=".$r['deleted']." lang=".$r['sys_language_uid']." header='".addslashes($r['header'])."' body='".addslashes(substr($r['bodytext'],0,120))."'\n";
}
