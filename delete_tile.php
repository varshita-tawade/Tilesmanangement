<?php
include('db_connect.php');
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $sql = "DELETE FROM tiles_master WHERE id=$id";
    mysqli_query($conn, $sql);
    header("Location: inventory.php");
}
?>