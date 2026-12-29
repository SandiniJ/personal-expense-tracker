<?php

function getDB(): PDO
{
    static $pdo = null;

    if ($pdo !== null) {
        return $pdo;
    }

    $connectionUrl = getenv('DATABASE_URL');

    if (!$connectionUrl) {
        $connectionUrl = require __DIR__ . '/local.php';
    }

    $url = parse_url($connectionUrl);

    $host = $url['host'];
    $port = $url['port'] ?? 5432;
    $dbname = ltrim($url['path'], '/');
    $user = rawurldecode($url['user']);
    $password = rawurldecode($url['pass']);

    $endpoint = explode('.', $host)[0];
    $password = "endpoint=$endpoint;$password";

    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname;sslmode=require;connect_timeout=10";

    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    $pdo->setAttribute(
        PDO::ATTR_DEFAULT_FETCH_MODE,
        PDO::FETCH_ASSOC
    );

    return $pdo;
}
