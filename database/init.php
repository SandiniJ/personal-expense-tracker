<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Forbidden');
}

require_once __DIR__ . '/../config/database.php';

try {
    $pdo = getDB();

    $sql = file_get_contents(__DIR__ . '/schema.sql');

    $pdo->beginTransaction();
    $pdo->exec($sql);
    $pdo->commit();

    echo "SUCCESS: Database schema initialized." . PHP_EOL;

    $tables = $pdo->query("
        SELECT table_name
        FROM information_schema.tables
        WHERE table_schema = 'public'
        ORDER BY table_name
    ")->fetchAll(PDO::FETCH_COLUMN);

    echo "Available tables:" . PHP_EOL;

    foreach ($tables as $table) {
        echo "- " . $table . PHP_EOL;
    }

} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }

    fwrite(STDERR, "ERROR: Database initialization failed." . PHP_EOL);
    exit(1);
}
