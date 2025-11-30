<?php

$host = "localhost";
$user = "u983768004_Sebios";
$pass = "@Kemmy1441!";   
$dbname = "u983768004_epigtrade"; 
$conn = mysqli_connect($host, $user, $pass, $dbname);

if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}
?>