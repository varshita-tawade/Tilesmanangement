<?php
$servername = "localhost";
$username = "root"; // Default XAMPP username
$password = "";     // Default XAMPP password
$dbname = "tiles_management"; // Jo database aapan banavla hota

// Connection tayaar kara
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Connection check kara
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>