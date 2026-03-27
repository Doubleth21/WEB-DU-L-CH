<?php
$path = __DIR__ . '/../database/database.sqlite';
if (!file_exists($path)) {
    echo "missing\n";
    exit(1);
}
echo "Using DB file: $path\n";
$pdo = new PDO('sqlite:' . $path);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
try {
    $res = $pdo->query("SELECT name, type, sql FROM sqlite_master WHERE type IN ('table','index') ORDER BY type, name");
    if ($res === false) {
        echo "Query returned false\n";
    } else {
        $rows = $res->fetchAll(PDO::FETCH_ASSOC);
        if (empty($rows)) echo "No sqlite_master rows\n";
        foreach ($rows as $row) {
            echo $row['type'] . " - " . ($row['name'] ?? '<null>') . "\n";
            if (!empty($row['sql'])) echo "  SQL: " . $row['sql'] . "\n";
        }
    }
} catch (Exception $e) {
    echo "Exception: " . $e->getMessage() . "\n";
}
// show file size
echo "File size: " . filesize($path) . " bytes\n";
