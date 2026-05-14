<?php
include('db_connect.php');

if (isset($_POST['add_tile'])) {
    $name = $_POST['tile_name'];
    $size = $_POST['size'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    $sql = "INSERT INTO tiles_master (tile_name, size, price_per_sqft, stock_qty_sqft) 
            VALUES ('$name', '$size', '$price', '$stock')";

    if (mysqli_query($conn, $sql)) {
        header("Location: inventory.php?status=success");
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}
?>