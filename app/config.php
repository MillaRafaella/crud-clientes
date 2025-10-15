<?php
// app/config.php
// Configure aqui seu banco de dados MySQL/MariaDB (XAMPP padrão: user root, senha vazia).
// Você pode trocar por SQLite se quiser (veja README).
declare(strict_types=1);

return [
    'db' => [
        'driver' => 'mysql', // 'mysql' ou 'sqlite'
        'host'   => '127.0.0.1',
        'port'   => '3306',
        'dbname' => 'meu_crud',
        'user'   => 'root',
        'pass'   => '',
        'charset'=> 'utf8mb4',
        // Para SQLite, use:
        // 'driver' => 'sqlite',
        // 'sqlite_path' => __DIR__ . '/../sql/database.sqlite',
    ],
    'app' => [
        'base_url' => '/public', // ajuste se necessário
    ]
];
