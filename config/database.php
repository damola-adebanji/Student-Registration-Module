<?php

function getConnection(): PDO
{
    $host     = 'localhost';
    $database = 'student_registration';
    $username = 'root';
    $password = '';

    return new PDO(
        "mysql:host=$host;dbname=$database;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
}