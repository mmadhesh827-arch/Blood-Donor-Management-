<?php
declare(strict_types=1);

const DB_HOST = 'localhost';
const DB_NAME = 'blood_donor_db';
const DB_USER = 'root';
const DB_PASS = '';

function database(): PDO
{
    static $connection;

    if (!$connection instanceof PDO) {
        $connection = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
    }

    return $connection;
}
