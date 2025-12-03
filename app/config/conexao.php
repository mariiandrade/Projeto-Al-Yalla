<?php
$host= "localhost";
$dbname= "fastfood";
$user= "root";
$passaword= "root";
$conn = new mysqli(
    $host,
    $user,
    $passaword,
    $dbname
);

if ($conn->connect_error) {
    die("Falha na conexão" . $conn->connect_error);
}
?>