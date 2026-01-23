<?php
return [
    'driver' => 'sqlite',
    'dbname' => __DIR__ . '/../database.sqlite', // Path to sqlite file
    'options' => [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]
];
