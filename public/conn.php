<?php

$servername = "localhost";
$username = "maintenancees_mansy13";
$password = "vEV4^9~cXHi8";
$dbname = "maintenancees_mansy13";

$conn = mysqli_connect($servername,$username,$password,$dbname);

if(!$conn) {

die(" PROBLEM WITH CONNECTION : " . mysqli_connect_error());

}
  
?>