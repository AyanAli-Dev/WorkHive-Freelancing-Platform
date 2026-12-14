<?php
// Database Connection - WorkHive
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "workhive_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if($conn->connect_error){
  // Local me abhi DB nahi hai, is liye error mat dikhao
  // die("Connection failed");
}
?>
