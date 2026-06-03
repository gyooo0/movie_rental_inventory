<?php
$host = "localhost";
$dbname = "movieproject";
$user = "postgres";
$password = "91154111";

$connect = pg_connect("host=$host dbname=$dbname user=$user password=$password");

$rawpass = "admin2025";

$hashedpass = password_hash($rawpass, PASSWORD_DEFAULT);

echo $hashedpass
?>