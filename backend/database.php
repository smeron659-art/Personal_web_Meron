<?php

require_once __DIR__ . '/connection.php';

$pdo->exec(
    "CREATE DATABASE IF NOT EXISTS `personal`"
);

if (isset($_SERVER["SCRIPT_FILENAME"]) && realpath($_SERVER["SCRIPT_FILENAME"]) === __FILE__) {
    echo "Database personal is ready.";
}

return $pdo;
