<?php

$servername = "localhost";
$username = "mbjauvrv_hex";
$password = "Mohamed1#@1";
$dbname = "mbjauvrv_hex";

$conn = mysqli_connect($servername,$username,$password,$dbname);

if(!$conn) {

die(" PROBLEM WITH CONNECTION : " . mysqli_connect_error());

}
  
?>