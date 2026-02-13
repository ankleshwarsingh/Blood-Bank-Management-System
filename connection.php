<?php
$username = "root";
$password = "";
$server = "localhost";
$db = 'Blood Bank';
$con = mysqli_connect($server,$username, $password, $db);
if(mysqli_connect_errno()){
    die("Cannot Connect Database".mysqli_connect_errno());
}
?>