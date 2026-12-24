
<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "cempe";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Koneksi database gagall: " . mysqli_connect_error());
}

?>
