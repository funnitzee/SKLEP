<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sklep_internetowy";


$conn = mysqli_connect($servername, $username, $password);

if (!$conn) {
    die("Błąd połączenia: " . mysqli_connect_error());
}

?>