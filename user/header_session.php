<?php
session_start();
if (empty($_SESSION['userid']) || empty($_SESSION['email'])) {
    header('location:../signin.php');
}

require '../include/db_conn.php';

$id = $_SESSION['userid'];
$email = $_SESSION['email'];

$sql = mysqli_query($conn,"SELECT * FROM users WHERE id='$id' AND email = '$email';");
$row = mysqli_fetch_assoc($sql);

$feedback = mysqli_query($conn,"SELECT * FROM feedback WHERE email = '$email' AND userID = '$id';");
$result = mysqli_fetch_assoc($feedback);

$identity = mysqli_query($conn,"SELECT * FROM applications WHERE user_id='$id';");
$datarow = mysqli_num_rows($identity);


?>