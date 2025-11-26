<?php
$servername = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "iis_db_2024";

$conn = mysqli_connect($servername,$dbusername,$dbpassword,$dbname);

if (!$conn) {
    die("Connection Failed : ".mysqli_connect_error());
}


?>