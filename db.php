<?php
/*
 * File: Establishes a connection to the MySQL database.
 * Programmer Name: 87
 */

$dbhost = "localhost";
$dbuser = "root";
$dbpass = "cs3319";
$dbname = "assign2db";
$connection = mysqli_connect($dbhost, $dbuser,$dbpass,$dbname);
if (mysqli_connect_errno()) {
	die("Database connection failed :" .
	mysqli_connect_error() . " (" . mysqli_connect_errno() . ")" );
	}
?>
