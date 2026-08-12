<?php

define('DB_SERVER', getenv('DB_SERVER') ?: 'localhost');
define('DB_PORT', getenv('DB_PORT') ?: '4000');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_NAME', getenv('DB_NAME') ?: 'hms');

$con = mysqli_init();

mysqli_ssl_set(
    $con,
    null,
    null,
    null,
    null,
    null
);

if (!mysqli_real_connect(
    $con,
    DB_SERVER,
    DB_USER,
    DB_PASS,
    DB_NAME,
    DB_PORT,
    null,
    MYSQLI_CLIENT_SSL
)) {
    die("Failed to connect to MySQL: " . mysqli_connect_error());
}

?>