<?php
session_start();
include('db_connect.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // Sadhyasathi aapan simple check thevuyat (Nantar database sobat connect karu)
    if ($user == "admin" && $pass == "admin123") {
        $_SESSION['admin_logged_in'] = true;
        header("Location: index.html");
    } else {
        echo "<script>alert('Chukicha Username/Password!'); window.location='login.html';</script>";
    }
}
?>