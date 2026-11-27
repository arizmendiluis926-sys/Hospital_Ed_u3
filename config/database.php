<?php
$local = __DIR__ . '/database.local.php';
if (is_file($local)) { return require $local; }
return [
    'host'     => 'localhost',
    'port'     => 3306,
    'user'     => 'Arizmendi',
    'password' => '12345',
    'database' => 'hospital',
];
