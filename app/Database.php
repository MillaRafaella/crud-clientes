<?php
// app/Database.php
declare(strict_types=1);

final class Database {
    private static ?\PDO $pdo = null;

    public static function pdo(): \PDO {
        if (self::$pdo === null) {
            $config = require __DIR__ . '/config.php';
            $db = $config['db'];

            if ($db['driver'] === 'sqlite') {
                $dsn = 'sqlite:' + $db['sqlite_path'];
                self::$pdo = new PDO($dsn);
            } else {
                $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=%s',
                    $db['host'],
                    $db['port'],
                    $db['dbname'],
                    $db['charset']
                );
                self::$pdo = new PDO($dsn, $db['user'], $db['pass'], [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
            }
        }
        return self::$pdo;
    }
}
