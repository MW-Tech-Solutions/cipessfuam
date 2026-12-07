<?php

return [
    'host' => env('MYSQLI_HOST', env('DB_HOST', '127.0.0.1')),
    'port' => (int) env('MYSQLI_PORT', env('DB_PORT', 3306)),
    'database' => env('MYSQLI_DATABASE', env('DB_DATABASE', 'ipess_jostum_db')),
    'username' => env('MYSQLI_USERNAME', env('DB_USERNAME', 'root')),
    'password' => env('MYSQLI_PASSWORD', env('DB_PASSWORD', '')),
    'charset' => env('MYSQLI_CHARSET', env('DB_CHARSET', 'utf8mb4')),
    'connect_timeout' => (int) env('MYSQLI_TIMEOUT', 10),
];
