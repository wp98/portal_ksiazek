<?php
$host = "localhost";
$user = "root";
$pass = "";
$baza = "portal_ksiazek";

$con = mysqli_connect($host, $user, $pass, $baza);
if (!$con) die("Błąd połączenia z bazą: " . mysqli_connect_error());

mysqli_set_charset($con, "utf8mb4");
