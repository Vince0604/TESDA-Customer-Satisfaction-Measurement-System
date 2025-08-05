<?php

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "tesda_feedback";

/*$host = "sql105.infinityfree.com";
$user = "if0_39539833";
$pass = "BTQF0AvAdgIqFD";
$dbname = "if0_39539833_tesda_feedback";*/

/*$host = "sql100.hstn.me";
$user = "mseet_39609863";
$pass = "tesda7po";
$dbname = "mseet_39609863_tesdafeedback";*/

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>
