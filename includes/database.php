<?php
declare(strict_types=1);


    $hostname = 'localhost';
    $dbName = 'enrollment';
    $username = 'Demo';
    $password = 'demo12345';
    $conn = new mysqli($hostname, $username, $password, $dbName);

function getConnection(): mysqli
{
    global $conn;
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    return $conn;
}

// database functions ต่างๆ
require_once DATABASES_DIR . '/students.php';
require_once DATABASES_DIR . '/courses.php';
require_once DATABASES_DIR . '/registrations.php';